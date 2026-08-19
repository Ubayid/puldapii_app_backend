<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('institutions', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('slug')->unique();

            $table->string('logo')->nullable();
            $table->string('cover_image')->nullable();

            $table->string('institution_type')->nullable();
            $table->string('sector')->nullable();

            $table->string('province')->nullable();
            $table->string('city')->nullable();
            $table->text('address')->nullable();

            $table->year('joined_year')->nullable();

            $table->longText('description')->nullable();

            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->enum('verification_status', ['verified', 'unverified'])
                ->default('unverified');

            $table->string('whatsapp')->nullable();
            $table->string('email')->nullable();
            $table->string('website')->nullable();
            $table->text('location_url')->nullable();

            $table->boolean('is_active')->default(true);

            $table->timestamps();
            $table->softDeletes();

            $table->index('name');
            $table->index('province');
            $table->index('city');
            $table->index('institution_type');
            $table->index('sector');
            $table->index('status');
            $table->index('verification_status');
            $table->index('joined_year');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('institutions');
    }
};