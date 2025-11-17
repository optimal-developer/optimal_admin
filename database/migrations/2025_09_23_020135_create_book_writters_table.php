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
        Schema::create('book_writers', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique(Uuid::uuid4()->toString());
            $table->bigInteger('role_writer_id')->foreign('role_writer')->references('id')->on('role_writer')->onDelete('cascade');
            $table->string('name');
            $table->bigInteger('institution')->references('id')->on('institutions')->onDelete('cascade');
            $table->bigInteger('major')->references('id')->on('majors')->onDelete('cascade');
            $table->string('profession');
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
        Schema::dropIfExists('book_writers');
    }
};
