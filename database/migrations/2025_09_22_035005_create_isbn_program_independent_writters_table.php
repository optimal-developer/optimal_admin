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
        Schema::create('p_isbn_program_independent_writters', function (Blueprint $table) {
            $table->id()->autoIncrement()->primary();
            $table->string('slug')->unique(Uuid::uuid4()->toString());
            $table->bigInteger('isbn_program_id')->foreign('isbn_program')->references('id')->on('p_isbn_program')->onDelete('cascade');
            $table->bigInteger('pack_id')->foreign('packs')->references('id')->on('p_packs')->onDelete('cascade');
            $table->string('book_title');
            $table->string('book_author');
            $table->string('phone_number')->unique();
            $table->bigInteger('major')->foreign('majors')->references('id')->on('p_majors')->onDelete('cascade');
            $table->text('address');
            $table->string('book_upload');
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
        Schema::dropIfExists('p_isbn_program_independent_writters');
    }
};
