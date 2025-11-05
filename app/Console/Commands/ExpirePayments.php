<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Payment;
use App\Models\PaymentLog;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ExpirePayments extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'payments:expire';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Find pending payments that have passed their expiration time and mark them as expired.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking for expired payments...');

        // Find payments that are pending and have expired.
        $expiredPayments = Payment::where('status', 'PENDING')
                                  ->where('expires_at', '<', Carbon::now())
                                  ->get();

        if ($expiredPayments->isEmpty()) {
            $this->info('No expired payments found.');
            return;
        }

        $this->info("Found {$expiredPayments->count()} expired payments. Updating status...");

        foreach ($expiredPayments as $payment) {
            DB::transaction(function () use ($payment) {
                // 1. Update payment status to 'EXPIRED'
                $payment->status = 'EXPIRED';
                $payment->save();

                // 2. Create a log entry
                PaymentLog::create([
                    'payment_id' => $payment->id,
                    'previous_status' => 'PENDING',
                    'new_status' => 'EXPIRED',
                    'changed_by' => 'SYSTEM',
                    'notes' => 'Pembayaran kedaluwarsa otomatis oleh sistem.',
                ]);
            });
        }

        $this->info('Successfully updated all expired payments.');
    }
}
