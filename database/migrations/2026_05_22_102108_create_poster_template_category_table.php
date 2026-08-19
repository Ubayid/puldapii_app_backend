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
        Schema::create('poster_template_category', function (Blueprint $table) {
            $table->id();
            $table->foreignId('poster_template_id')
                ->constrained('poster_templates')
                ->cascadeOnDelete();

            $table->foreignId('poster_category_id')
                ->constrained('poster_categories')
                ->cascadeOnDelete();

            $table->timestamps();

            $table->unique(['poster_template_id', 'poster_category_id'], 'poster_template_category_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('poster_template_category');
    }
};
