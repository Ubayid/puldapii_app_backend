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
        Schema::create('poster_templates', function (Blueprint $table) {
            $table->id();

            $table->string('title');
            $table->string('image_url');
            $table->string('thumbnail_url')->nullable();

            // ID kategori dari WordPress API
            $table->unsignedBigInteger('wordpress_category_id')->nullable();

            // Untuk banner carousel
            $table->boolean('is_banner')->default(false);
            $table->unsignedInteger('banner_order')->default(0);

            // Untuk template unggulan/populer
            $table->boolean('is_featured')->default(false);
            $table->unsignedBigInteger('view_count')->default(0);

            // published / draft / hidden
            $table->string('status')->default('published');

            $table->timestamps();

            $table->index('wordpress_category_id');
            $table->index('status');
            $table->index('is_banner');
            $table->index('is_featured');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('poster_templates');
    }
};
