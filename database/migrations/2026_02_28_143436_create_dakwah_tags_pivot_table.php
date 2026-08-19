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
        Schema::create('dakwah_tags_pivot', function (Blueprint $table) {
            $table->foreignId('dakwah_id')->constrained('dakwah')->cascadeOnDelete();
            $table->foreignId('tag_id')->constrained('dakwah_tags')->cascadeOnDelete();

            $table->primary(['dakwah_id', 'tag_id']);
            $table->index(['tag_id', 'dakwah_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dakwah_tags_pivot');
    }
};
