<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('book_taawuns', function (Blueprint $table) {
            $table->id();

            // Buku yang ditaawuni
            $table->foreignId('book_id')
                ->constrained('books')
                ->cascadeOnDelete();

            // User login, boleh null
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Nomor invoice / kode transaksi otomatis
            $table->string('invoice_number')->unique();

            // Nominal taawun
            $table->unsignedBigInteger('amount');

            // Data donatur
            $table->string('donor_name')->nullable();
            $table->string('donor_whatsapp')->nullable();
            $table->string('donor_email')->nullable();
            $table->boolean('is_anonymous')->default(false);

            // Bukti pembayaran diupload ketika edit/admin input
            $table->string('payment_proof')->nullable();
            $table->timestamp('payment_proof_uploaded_at')->nullable();

            // Status taawun:
            // pending   = pertama kali create / belum ada bukti pembayaran
            // approved  = sudah ada bukti pembayaran
            // cancelled = dibatalkan
            $table->enum('status', [
                'pending',
                'approved',
                'cancelled',
            ])->default('pending');

            // Admin yang memproses approved
            $table->foreignId('verified_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('verified_at')->nullable();
            $table->text('admin_note')->nullable();

            $table->timestamps();

            $table->index('book_id');
            $table->index('user_id');
            $table->index('invoice_number');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('book_taawuns');
    }
};