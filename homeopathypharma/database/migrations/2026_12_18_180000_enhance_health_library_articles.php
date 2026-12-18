<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('article_categories', function (Blueprint $table) {
            if (! Schema::hasColumn('article_categories', 'icon')) {
                $table->string('icon', 40)->nullable()->after('description');
            }
        });

        Schema::table('articles', function (Blueprint $table) {
            if (! Schema::hasColumn('articles', 'reading_time_minutes')) {
                $table->unsignedTinyInteger('reading_time_minutes')->nullable()->after('excerpt');
            }
            if (! Schema::hasColumn('articles', 'sort_order')) {
                $table->unsignedInteger('sort_order')->default(0)->after('is_featured');
            }
            if (! Schema::hasColumn('articles', 'topic_label')) {
                $table->string('topic_label', 120)->nullable()->after('excerpt');
            }
        });
    }

    public function down(): void
    {
        Schema::table('article_categories', function (Blueprint $table) {
            if (Schema::hasColumn('article_categories', 'icon')) {
                $table->dropColumn('icon');
            }
        });

        Schema::table('articles', function (Blueprint $table) {
            foreach (['reading_time_minutes', 'sort_order', 'topic_label'] as $column) {
                if (Schema::hasColumn('articles', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
