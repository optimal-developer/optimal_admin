<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $tables = [
            'articles',
            'p_books',
            'events',
            'faqs',
            'group_readings',
            'ibsn_programs',
            'isbn_books',
            'members',
            'packages',
            'testimonies',
            'isbn_program_transactions',
        ];

        foreach ($tables as $tableName) {
            if (Schema::hasTable($tableName)) {
                if (!Schema::hasColumn($tableName, 'program_category')) {
                    Schema::table($tableName, function (Blueprint $table) {
                        $table->enum('program_category', ['ISBN', 'ISSN', 'HKI'])->nullable()->after('id');
                        $table->index('program_category');
                    });
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $tables = [
            'articles',
            'p_books',
            'events',
            'faqs',
            'group_readings',
            'ibsn_programs',
            'isbn_books',
            'members',
            'packages',
            'testimonies',
            'isbn_program_transactions',
        ];

        foreach ($tables as $tableName) {
            if (Schema::hasTable($tableName)) {
                if (Schema::hasColumn($tableName, 'program_category')) {
                    Schema::table($tableName, function (Blueprint $table) {
                        $table->dropIndex(['program_category']);
                        $table->dropColumn('program_category');
                    });
                }
            }
        }
    }
};