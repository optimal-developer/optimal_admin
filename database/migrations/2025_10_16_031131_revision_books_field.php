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
        Schema::table('p_books', function (Blueprint $table) {
            $table->removeColumn('author');
            $table->removeColumn('editor');
            $table->removeColumn('publication_date');
            $table->removeColumn('metadata');
            $table->renameColumn('publisher', 'publisher_id');
            $table->renameColumn('category', 'category_id');
            $table->renameColumn('status', 'status_id');
            $table->string('slug')->after('id')->unique(Uuid::uuid4()->toString());
            $table->bigInteger('library_id')->after('slug')->references('id')->on('p_libraries')->onDelete('cascade');
            $table->string('page_length')->nullable()->after('publisher_id');
            $table->string('cover_size')->nullable()->after('page_length');
            $table->string('series')->nullable()->after('cover_size');
            $table->string('edition')->nullable()->after('series');
            $table->boolean('is_kdt')->default(0)->after('edition');
            $table->bigInteger('group_reading_id')->nullable()->after('is_kdt');
            $table->bigInteger('isbn_type_id')->nullable()->after('group_reading_id');
            $table->bigInteger('isbn_media_id')->nullable()->after('isbn_type_id');
            $table->smallInteger('estimation_release_month')->nullable()->after('isbn_media_id');
            $table->smallInteger('estimation_release_year')->nullable()->after('estimation_release_month');
            $table->smallInteger('release_province')->nullable()->after('estimation_release_year');
            $table->smallInteger('release_city')->nullable()->after('release_province');
            $table->boolean('with_illustration')->nullable()->after('release_city');
            $table->text('dummy')->nullable()->after('with_illustration');
            $table->text('attachment')->nullable()->after('dummy');
            $table->text('cover')->nullable()->after('attachment');
            $table->string('public_url')->nullable()->after('cover');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('p_books', function (Blueprint $table) {
            $table->dropColumn('slug');
            $table->dropColumn('library_id');
            $table->dropColumn('page_length');
            $table->dropColumn('cover_size');
            $table->dropColumn('series');
            $table->dropColumn('edition');
            $table->dropColumn('is_kdt');
            $table->dropColumn('group_reading_id');
            $table->dropColumn('isbn_type_id');
            $table->dropColumn('isbn_media_id');
            $table->dropColumn('estimation_release_month');
            $table->dropColumn('estimation_release_year');
            $table->dropColumn('release_province');
            $table->dropColumn('release_city');
            $table->dropColumn('with_illustration');
            $table->dropColumn('dummy');
            $table->dropColumn('attachment');
            $table->dropColumn('cover');
            $table->dropColumn('public_url');
            $table->renameColumn('status_id', 'status');
            $table->renameColumn('category_id', 'category');
            $table->renameColumn('publisher_id', 'publisher');
        });
    }
};
