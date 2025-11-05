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
        Schema::create('hki_registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('p_members')->onDelete('cascade');
            $table->string('code_transaction', 50)->unique();
            $table->string('jenis_karya', 255);
            $table->foreignId('status_id')->constrained('hki_statuses')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hki_registrations');
    }
};
