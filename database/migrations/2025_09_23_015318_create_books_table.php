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
        Schema::create('p_books', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->bigInteger('author')->references('id')->on('p_book_authors');
            $table->bigInteger('editor')->references('id')->on('p_book_editors')->nullable();
            $table->bigInteger('publisher')->references('id')->on('p_book_publishers');
            $table->string('isbn');
            $table->string('edition');
            $table->date('publication_date');
            $table->string('price');
            $table->string('image');
            $table->bigInteger('category')->references('id')->on('p_book_categories');
            $table->string('metadata')->nullable();
            $table->text('description');
            $table->bigInteger('status')->references('id')->on('p_book_statuses');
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
        Schema::dropIfExists('p_books');
    }
};
