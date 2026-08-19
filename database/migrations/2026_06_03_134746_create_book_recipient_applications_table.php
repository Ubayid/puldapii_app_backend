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
        Schema::create('book_recipient_applications', function (Blueprint $table) {
            $table->id();

            // Relasi ke tabel books
            $table->foreignId('book_id')
                ->constrained('books')
                ->restrictOnDelete();

            // Data lembaga / penerima
            $table->string('institution_name');
            $table->string('responsible_name');
            $table->string('whatsapp_number', 30);

            // Alamat
            $table->text('address');
            $table->string('city');
            $table->string('province');

            // Jenis lembaga: Masjid, Pesantren, Sekolah, Komunitas, dll
            $table->string('institution_type');

            // Jumlah pengajuan
            $table->unsignedInteger('requested_quantity');
            $table->unsignedInteger('people_count')->nullable();

            // Alasan pengajuan
            $table->text('reason')->nullable();

            // Upload foto lembaga
            $table->string('institution_photo')->nullable();

            // Checkbox: Saya memastikan data yang diisi benar
            $table->boolean('is_confirmed')->default(false);

            // Status pengajuan
            $table->enum('status', [
                'pending',
                'approved',
                'rejected',
                'processed',
                'completed',
            ])->default('pending');

            // Catatan admin jika ditolak / diproses
            $table->text('admin_note')->nullable();

            $table->timestamps();

            $table->index('status');
            $table->index('institution_type');
            $table->index(['city', 'province']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('book_recipient_applications');
    }
};