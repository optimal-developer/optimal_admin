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
        Schema::create('p_members', function (Blueprint $table) {
            $table->id()->autoIncrement()->primary();
            $table->string('slug')->unique(Uuid::uuid4()->toString());
            $table->string('full_name');
            $table->string('phone_number')->unique();
            $table->string('password');
            $table->bigInteger('institution')->foreign('institutions')->references('id')->on('p_institutions')->onDelete('cascade');
            $table->bigInteger('major')->foreign('majors')->references('id')->on('p_majors')->onDelete('cascade');
            $table->string('posititon');
            $table->boolean('is_active')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('p_members');
    }
};
