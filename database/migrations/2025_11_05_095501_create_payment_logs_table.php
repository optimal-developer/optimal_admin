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
        Schema::create('payment_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payment_id')->constrained('payments')->onDelete('cascade');
            $table->enum('previous_status', ['PENDING', 'PAID', 'CONFIRMED', 'EXPIRED', 'FAILED'])->nullable();
            $table->enum('new_status', ['PENDING', 'PAID', 'CONFIRMED', 'EXPIRED', 'FAILED']);
            $table->string('changed_by', 100)->default('SYSTEM');
            $table->text('notes')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_logs');
    }
};
