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
        Schema::create('p_isbn_transaction_statuses', function (Blueprint $table) {
            $table->id();
            $table->string('status');
            $table->string('description');
            $table->bigInteger('created_by')->foreign('users')->references('id')->on('users')->onDelete('cascade');
            $table->bigInteger('updated_by')->foreign('users')->references('id')->on('users')->onDelete('cascade')->nullable();
            $table->timestamps();
            $table->boolean('is_active')->default(1);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('p_isbn_transaction_statuses');
    }
};
