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
        Schema::create('dakwah', function (Blueprint $table) {
            $table->id();
            // Relasi ke ustadz
            $table->string('ustadz_code', 20);
            $table->foreign('ustadz_code')
                ->references('code')
                ->on('ustadz')
                ->cascadeOnDelete();

            $table->string('title');
            $table->date('date')->nullable();  
            $table->string('islamic_date')->nullable(); 
            $table->string('time', 50)->nullable();
            $table->string('location')->nullable();   

            $table->timestamps();

            // opsional biar query cepat
            $table->index('ustadz_code');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dakwah');
    }
};
