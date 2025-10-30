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
            $table->bigInteger('event_type_id')->foreign('event_type')->references('id')->on('event_types')->onDelete('cascade');
            $table->bigInteger('member_id')->foreign('members')->references('id')->on('p_members')->onDelete('cascade');
            $table->string('event_name');
            $table->string('event_location');
            $table->string('username');
            $table->string('phone_number');
            $table->string('event_type');
            $table->string('event_date');
            $table->string('event_time');
            $table->string('event_price');
            $table->bigInteger('payment_method_id')->foreign('payment_methods')->references('id')->on('payment_methods')->onDelete('cascade')->nullable();
            $table->string('receipt_proof')->nullable();
            $table->string('event_status_id')->foreign('event_status')->references('id')->on('event_statuses')->onDelete('cascade');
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
