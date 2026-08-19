<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ustadz', function (Blueprint $table) {
            $table->id();

            // ID di excel: KH-0001
            $table->string('code', 20)->unique(); // contoh: KH-0001

            $table->string('name');               // Nama Lengkap
            $table->string('title')->nullable();  // Gelar/Title

            $table->enum('gender', ['Laki-laki', 'Perempuan'])->nullable(); // Jenis Kelamin
            $table->string('birth_place')->nullable();                      // Tempat Lahir
            $table->date('birth_date')->nullable();                         // Tgl Lahir

            $table->string('contact_number')->nullable(); // No. HP/WA
            $table->string('email')->unique(); // Email

            $table->text('address')->nullable();          // Alamat
            $table->string('village')->nullable();        // Desa/Kelurahan
            $table->string('district')->nullable();       // Kecamatan
            $table->string('city')->nullable();           // Kab/Kota

            // Bisa disimpan sebagai text "Hadis, Fiqih, Tafsir"
        	$table->text('main_expertise')->nullable();  
            $table->text('main_theme')->nullable();       // Tema Utama
            $table->text('languages')->nullable();        // Bahasa (Indonesia, Arab)

            $table->enum('status', ['Aktif', 'Nonaktif'])->default('Aktif'); // Status
            $table->unsignedTinyInteger('availability')->default(0);         // Ketersediaan (0/1/2... sesuai kebutuhan)

            $table->string('mosque_reference')->nullable(); // Masjid Referensi
            $table->text('admin_note')->nullable();         // Catatan Admin

            $table->string('image')->nullable();            // Foto

            $table->timestamps();

            // Index bantu untuk pencarian cepat
            $table->index(['name']);
            $table->index(['status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ustadz');
    }
};
