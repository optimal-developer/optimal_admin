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
        Schema::create('p_isbn_program_monograf_books', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique(Uuid::uuid4()->toString());
            $table->bigInteger('isbn_program_id')->foreign('isbn_program')->references('id')->on('p_isbn_program')->onDelete('cascade');
            $table->string('title');
            $table->bigInteger('author_id')->foreign('authors')->references('id')->on('p_authors')->onDelete('cascade');
            $table->string('head_author_name');
            $table->string('head_author_phone_number')->unique();
            $table->bigInteger('institution')->references('id')->on('p_institutions');
            $table->bigInteger('major')->references('id')->on('p_majors');
            $table->string('location');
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
        Schema::dropIfExists('p_isbn_program_monograf_books');
    }
};
