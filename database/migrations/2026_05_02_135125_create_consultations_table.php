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
        Schema::create('consultations', function (Blueprint $table) {
            $table->id();
        
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('ustadz_id')
                ->constrained('ustadz')
                ->cascadeOnDelete();

            $table->foreignId('expertise_id')
                ->constrained('expertises')
                ->cascadeOnDelete();

            $table->string('title');
            $table->text('question');

            $table->longText('answer')->nullable();
            $table->timestamp('answered_at')->nullable();

            $table->string('status')->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('consultations');
    }
};
