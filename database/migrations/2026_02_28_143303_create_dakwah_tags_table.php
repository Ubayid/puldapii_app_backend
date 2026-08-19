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
        Schema::create('dakwah_tags', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique(); // gratis, berbayar, online, offline, putri, putra, rutin, dst
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dakwah_tags');
    }
};
