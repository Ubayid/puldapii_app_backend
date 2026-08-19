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
        Schema::create('ustadz_roles', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 50)->unique(); // imam, pemateri_kajian, khutbah_jumat
            $table->string('name');              // Imam, Pemateri Kajian, Khutbah Jum'at
            $table->timestamps();

            $table->index('name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ustadz_roles');
    }
};
