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
            $table->index('is_active');
        });

        Schema::table('p_institutions', function (Blueprint $table) {
            $table->index('is_active');
        });

        Schema::table('p_majors', function (Blueprint $table) {
            $table->index('is_active');
        });

        Schema::table('p_isbn_programs', function (Blueprint $table) {
            $table->index('is_active');
            $table->index('program_name');
        });

        Schema::table('p_pack', function (Blueprint $table) {
            $table->index('name');
            $table->index('price');
        });

        Schema::table('p_package_types', function (Blueprint $table) {
            $table->index('name');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->index('name');
        });

        Schema::table('password_reset_tokens', function (Blueprint $table) {
            $table->index('token');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('p_members', function (Blueprint $table) {
            $table->dropIndex(['is_active']);
        });

        Schema::table('p_institutions', function (Blueprint $table) {
            $table->dropIndex(['is_active']);
        });

        Schema::table('p_majors', function (Blueprint $table) {
            $table->dropIndex(['is_active']);
        });

        Schema::table('p_isbn_programs', function (Blueprint $table) {
            $table->dropIndex(['is_active']);
            $table->dropIndex(['program_name']);
        });

        Schema::table('p_pack', function (Blueprint $table) {
            $table->dropIndex(['name']);
            $table->dropIndex(['price']);
        });

        Schema::table('p_package_types', function (Blueprint $table) {
            $table->dropIndex(['name']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['name']);
        });

        Schema::table('password_reset_tokens', function (Blueprint $table) {
            $table->dropIndex(['token']);
        });
    }
};