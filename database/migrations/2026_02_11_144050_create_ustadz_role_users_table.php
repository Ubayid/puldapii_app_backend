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
        Schema::create('ustadz_role_users', function (Blueprint $table) {
            $table->id();

            // relasi ke ustadz
            $table->foreignId('ustadz_id')
                ->constrained('ustadz')
                ->cascadeOnDelete();

            // relasi ke ustadz_roles
            $table->foreignId('ustadz_role_id')
                ->constrained('ustadz_roles')
                ->cascadeOnDelete();

            $table->timestamps();

            // cegah duplikat role untuk ustadz yang sama
            $table->unique(['ustadz_id', 'ustadz_role_id']);
            $table->index(['ustadz_role_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ustadz_role_users');
    }
};
