<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\IsbnProgramTransaction;
use App\Models\IsbnTransactionLog;
use App\Models\IsbnTransactionStatus;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ExpireIsbnTransactions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'isbn:expire-transactions';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Find pending ISBN program transactions that have passed their expiration time and mark them as expired.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking for expired ISBN program transactions...');

        // It's better to get status IDs from the database
        // to make the code more robust against changes in the status table.
        $pendingStatus = IsbnTransactionStatus::where('status', 'Menunggu Pembayaran')->first();
        $expiredStatus = IsbnTransactionStatus::where('status', 'Kadaluarsa')->first();

        if (!$pendingStatus || !$expiredStatus) {
            $this->error('Could not find PENDING or EXPIRED status in p_isbn_transaction_statuses table. Please check the status names.');
            return;
        }

        // Find transactions that are pending and have expired.
        $expiredTransactions = IsbnProgramTransaction::where('status_id', $pendingStatus->id)
                                  ->where('expires_at', '<=', Carbon::now())
                                  ->get();

        if ($expiredTransactions->isEmpty()) {
            $this->info('No expired ISBN transactions found.');
            return;
        }

        $this->info("Found {$expiredTransactions->count()} expired transactions. Updating status...");

        foreach ($expiredTransactions as $transaction) {
            DB::transaction(function () use ($transaction, $pendingStatus, $expiredStatus) {
                // 1. Update transaction status to 'EXPIRED'
                $transaction->status_id = $expiredStatus->id;
                $transaction->save();

                // 2. Create a log entry
                IsbnTransactionLog::create([
                    'transaction_id' => $transaction->id,
                    'previous_status_id' => $pendingStatus->id,
                    'new_status_id' => $expiredStatus->id,
                    'changed_by' => 'SYSTEM',
                    'notes' => 'Transaksi kedaluwarsa otomatis oleh sistem.',
                ]);
            });
        }

        $this->info('Successfully updated all expired ISBN transactions.');
    }
}
