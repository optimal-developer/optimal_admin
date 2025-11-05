<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('p_isbn_program_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('isbn_program_id')->constrained('p_isbn_programs')->onDelete('cascade');
            $table->foreignId('member_id')->constrained('p_members')->onDelete('cascade');
            $table->foreignId('pack_id')->constrained('p_pack')->onDelete('cascade');
            $table->foreignId('payment_method_id')->nullable()->constrained('p_payment_methods')->onDelete('cascade');
            $table->string('transaction_code')->unique();
            $table->string('pack_name');
            $table->string('full_name');
            $table->string('phone');
            $table->decimal('amount', 10, 2);
            $table->text('receipt_url')->nullable();
            $table->timestamps('receipt_date')->nullable();
            $table->morphs('transactionable', 'isbn_program_trans_transactionable_idx');
            $table->foreignId('status_id')->default(1)->constrained('p_isbn_transaction_statuses')->onDelete('cascade');
            $table->boolean('is_active')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('p_isbn_program_transactions');
    }
};
