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
        Schema::table('members', function (Blueprint $table) {
            $table->index('is_active');
        });

        Schema::table('institutions', function (Blueprint $table) {
            $table->index('is_active');
        });

        Schema::table('majors', function (Blueprint $table) {
            $table->index('is_active');
        });

        Schema::table('isbn_programs', function (Blueprint $table) {
            $table->index('is_active');
            $table->index('program_name');
        });

        Schema::table('pack', function (Blueprint $table) {
            $table->index('name');
            $table->index('price');
        });

        Schema::table('package_types', function (Blueprint $table) {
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
        Schema::table('members', function (Blueprint $table) {
            $table->dropIndex(['is_active']);
        });

        Schema::table('institutions', function (Blueprint $table) {
            $table->dropIndex(['is_active']);
        });

        Schema::table('majors', function (Blueprint $table) {
            $table->dropIndex(['is_active']);
        });

        Schema::table('isbn_programs', function (Blueprint $table) {
            $table->dropIndex(['is_active']);
            $table->dropIndex(['program_name']);
        });

        Schema::table('pack', function (Blueprint $table) {
            $table->dropIndex(['name']);
            $table->dropIndex(['price']);
        });

        Schema::table('package_types', function (Blueprint $table) {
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
