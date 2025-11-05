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
        Schema::create('hki_creators', function (Blueprint $table) {
            $table->id();
            $table->foreignId('registration_id')->constrained('hki_registrations')->onDelete('cascade');
            $table->string('full_name', 255);
            $table->string('email', 255);
            $table->string('phone', 20)->nullable();
            $table->text('address')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hki_creators');
    }
};
