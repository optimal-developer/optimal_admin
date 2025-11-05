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
        Schema::create('hki_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('registration_id')->constrained('hki_registrations')->onDelete('cascade');
            $table->string('document_type', 100);
            $table->string('file_path', 255);
            $table->string('original_filename', 255)->nullable();
            $table->timestamp('uploaded_at')->useCurrent();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hki_documents');
    }
};
