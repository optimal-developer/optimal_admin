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
            $table->foreignId('author_id')->constrained('p_book_authors');
            $table->foreignId('editor_id')->nullable()->constrained('p_book_editors');
            $table->foreignId('publisher_id')->constrained('p_book_publishers');
            $table->string('isbn');
            $table->string('edition');
            $table->date('publication_date');
            $table->string('price');
            $table->string('image');
            $table->string('metadata')->nullable();
            $table->text('description');
            $table->foreignId('status_id')->constrained('p_book_statuses');
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onDelete('cascade');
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
