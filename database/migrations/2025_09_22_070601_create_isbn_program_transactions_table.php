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
            $table->foreignId('isbn_program_id')->constrained('p_isbn_programs')->onDelete('cascade');
            $table->foreignId('member_id')->constrained('p_members')->onDelete('cascade');
            $table->foreignId('pack_id')->constrained('p_pack')->onDelete('cascade');
            $table->bigInteger('payment_method_id')->foreign('payment_methods')->references('id')->on('p_payment_methods')->onDelete('cascade');
            $table->decimal('amount', 10, 2);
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
