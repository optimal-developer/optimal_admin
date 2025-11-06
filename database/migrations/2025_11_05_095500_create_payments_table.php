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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('registration_id')->constrained('hki_registrations')->unique();
            $table->foreignId('package_id')->constrained('hki_pricing_packages');
            $table->decimal('amount', 10, 2);
            $table->foreignId('status_id')->constrained('hki_statuses')->default(1);
            $table->foreignId('payment_method_id')->constrained('p_payment_methods')->nullable();
            $table->string('transaction_proof_path', 255)->nullable();
            $table->timestamp('expires_at');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
