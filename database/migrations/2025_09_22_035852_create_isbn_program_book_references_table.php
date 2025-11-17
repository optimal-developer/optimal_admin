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
        Schema::create('isbn_program_book_references', function (Blueprint $table) {
            $table->id()->autoIncrement()->primary();
            $table->string('slug')->unique(Uuid::uuid4()->toString());
            $table->bigInteger('isbn_program_id')->foreign('isbn_program')->references('id')->on('isbn_program')->onDelete('cascade');
            $table->string('full_name');
            $table->string('phone_number')->unique();
            $table->bigInteger('major_id')->foreign('majors')->references('id')->on('majors')->onDelete('cascade');
            $table->bigInteger('book_title_id')->foreign('book_title')->references('id')->on('isbn_books')->onDelete('cascade');
            $table->bigInteger('book_topics_id')->foreign('book_topics')->references('id')->on('book_topics')->onDelete('cascade');
            $table->text('address')->nullable();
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
        Schema::dropIfExists('isbn_program_book_references');
    }
};
