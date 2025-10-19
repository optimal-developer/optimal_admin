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
            // $table->renameColumn('publisher', 'publisher_id');
            // $table->renameColumn('category', 'category_id');
            // $table->renameColumn('status', 'status_id');
            // $table->string('slug')->after('id')->unique(Uuid::uuid4()->toString());
            // $table->bigInteger('library_id')->after('slug')->references('id')->on('p_libraries')->onDelete('cascade');
            // $table->string('page_length')->nullable()->after('publisher_id');
            // $table->string('cover_size')->nullable()->after('page_length');
            // $table->string('series')->nullable()->after('cover_size');
            // $table->string('edition')->nullable()->after('series');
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
            $table->dropIfExists('slug');
            $table->dropIfExists('library_id');
            $table->dropIfExists('page_length');
            $table->dropIfExists('cover_size');
            $table->dropIfExists('series');
            $table->dropIfExists('edition');
            $table->dropIfExists('is_kdt');
            $table->dropIfExists('group_reading_id');
            $table->dropIfExists('isbn_type_id');
            $table->dropIfExists('isbn_media_id');
            $table->dropIfExists('estimation_release_month');
            $table->dropIfExists('estimation_release_year');
            $table->dropIfExists('release_province');
            $table->dropIfExists('release_city');
            $table->dropIfExists('with_illustration');
            $table->dropIfExists('dummy');
            $table->dropIfExists('attachment');
            $table->dropIfExists('cover');
            $table->dropIfExists('public_url');
            $table->renameColumn('status_id', 'status');
            $table->renameColumn('category_id', 'category');
            $table->renameColumn('publisher_id', 'publisher');
        });
    }
};
