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
        Schema::table('p_isbn_program_transactions', function (Blueprint $table) {
            $table->string('transaction_code')->after('id')->nullable()->unique()->index();
            $table->string('pack_name')->after('transaction_code')->nullable();
            $table->string('full_name')->after('pack_name')->nullable()->index();
            $table->string('phone')->after('full_name')->nullable()->index();
            $table->string('docs_url')->after('phone')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('p_isbn_program_transactions', function (Blueprint $table) {
            $table->dropColumn(['transaction_code', 'pack_name', 'full_name', 'phone', 'docs_url']);
        });
    }
};
