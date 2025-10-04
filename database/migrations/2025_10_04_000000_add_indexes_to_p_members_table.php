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
        Schema::table('p_members', function (Blueprint $table) {
            $table->index('institution_id');
            $table->index('major_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('p_members', function (Blueprint $table) {
            $table->dropIndex(['institution']);
            $table->dropIndex(['major']);
        });
    }
};
