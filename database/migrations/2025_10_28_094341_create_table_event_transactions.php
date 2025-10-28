<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Ramsey\Uuid\Uuid;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('event_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique(Uuid::uuid4()->toString())->unique();
            $table->string('event_name');
            $table->string('event_location');
            $table->string('username');
            $table->string('phone_number');
            $table->string('event_type');
            $table->string('event_date');
            $table->string('event_time');
            $table->string('event_price');
            $table->string('event_status');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('event_transactions');
    }
};
