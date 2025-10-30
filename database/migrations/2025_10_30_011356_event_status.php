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
        Schema::create('event_statuses', function (Blueprint $table) {
            $table->id()->unique()->autoIncrement()->primary();
            $table->string('name');
            $table->string('slug')->unique(Uuid::uuid4()->toString())->unique();
            $table->boolean('is_active')->default(1);
            $table->bigInteger('created_by')->foreign('users')->references('id')->on('users')->onDelete('cascade')->default(auth('web')->user());
            $table->bigInteger('updated_by')->foreign('users')->references('id')->on('users')->onDelete('cascade')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('event_statuses');
    }
};
