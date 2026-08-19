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
        Schema::create('expertise_ustadz', function (Blueprint $table) {
            $table->id();
			$table->foreignId('ustadz_id')
                ->constrained('ustadz')
                ->cascadeOnDelete();

            $table->foreignId('expertise_id')
                ->constrained('expertises')
                ->cascadeOnDelete();

            $table->unique(['ustadz_id', 'expertise_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expertise_ustadz');
    }
};
