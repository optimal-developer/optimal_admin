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
        Schema::table('isbn_program_transactions', function (Blueprint $table) {
            $table->json('registration_data')->nullable()->after('amount');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('isbn_program_transactions', function (Blueprint $table) {
            $table->dropColumn('registration_data');
        });
    }
};