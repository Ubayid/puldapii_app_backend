<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('book_categories', function (Blueprint $table) {
            if (!Schema::hasColumn('book_categories', 'wordpress_category_id')) {
                $table->unsignedBigInteger('wordpress_category_id')->nullable()->unique()->after('id');
            }

            if (!Schema::hasColumn('book_categories', 'status')) {
                $table->string('status')->default('published')->after('slug');
            }
        });
    }

    public function down(): void
    {
        Schema::table('book_categories', function (Blueprint $table) {
            if (Schema::hasColumn('book_categories', 'wordpress_category_id')) {
                $table->dropColumn('wordpress_category_id');
            }

            if (Schema::hasColumn('book_categories', 'status')) {
                $table->dropColumn('status');
            }
        });
    }
};