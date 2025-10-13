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
            $table->id()->autoIncrement()->primary();
            $table->bigInteger('isbn_program_id')->foreign('isbn_program')->references('id')->on('p_isbn_programs')->onDelete('cascade');
            $table->bigInteger('member_id')->foreign('member')->references('id')->on('p_members')->onDelete('cascade');
            $table->bigInteger('pack_id')->foreign('isbn_program_packs')->references('id')->on('p_pack')->onDelete('cascade');
            $table->bigInteger('payment_method_id')->foreign('payment_methods')->references('id')->on('p_payment_methods')->onDelete('cascade')->nullable();
            $table->string('transaction_code')->unique();
            $table->string('pack_name');
            $table->string('full_name');
            $table->string('phone');
            $table->decimal('amount', 10, 2);
            $table->text('receipt_url')->nullable();
            $table->timestamps('receipt_date')->nullable();
            $table->morphs('transactionable', 'isbn_program_trans_transactionable_idx');
            $table->bigInteger('status_id')->foreign('status')->references('id')->on('p_isbn_transaction_statuses')->onDelete('cascade')->default(1);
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
