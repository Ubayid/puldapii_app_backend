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
        Schema::create('books', function (Blueprint $table) {
            $table->id();

            $table->foreignId('book_category_id')
                ->nullable()
                ->constrained('book_categories')
                ->nullOnDelete();

            $table->string('title');
            $table->string('slug')->unique();

            $table->string('author')->nullable();

            // Cover buku utama
            $table->string('cover_image')->nullable();

            // Jumlah halaman buku
            $table->unsignedInteger('total_pages')->default(0);

            // Biaya cetak per buku
            $table->unsignedInteger('print_cost')->default(0);

            // Target dan progress
            $table->unsignedInteger('target_quantity')->default(0);
            $table->unsignedInteger('collected_quantity')->default(0);

            // Deskripsi buku
            $table->text('description')->nullable();

            // Manfaat & sasaran, disimpan sebagai JSON array
            // Contoh: ["Membantu pembinaan ibadah", "Cocok untuk masjid"]
            $table->json('benefits')->nullable();

            // Status buku
            $table->enum('status', ['draft', 'active', 'inactive'])->default('active');

            $table->boolean('is_featured')->default(false);
            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
