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
        if (!Schema::hasTable('p_isbn_transaction_logs')) {
            Schema::create('p_isbn_transaction_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('transaction_id')->constrained('p_isbn_program_transactions')->onDelete('cascade');
                $table->foreignId('previous_status_id')->nullable()->constrained('p_isbn_transaction_statuses');
                $table->foreignId('new_status_id')->constrained('p_isbn_transaction_statuses');
                $table->string('changed_by', 100)->default('SYSTEM');
                $table->text('notes')->nullable();
                $table->timestamp('created_at')->useCurrent();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('p_isbn_transaction_logs');
    }
};
