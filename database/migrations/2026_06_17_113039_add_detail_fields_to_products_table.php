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
        Schema::table('products', function (Blueprint $table) {
            $table->string('badge')->nullable()->after('image');
            // contoh: Baru

            $table->string('category')->nullable()->after('badge');
            // contoh: Buku Islam

            $table->unsignedInteger('stock')->default(0)->after('price');

            $table->enum('stock_status', [
                'tersedia',
                'habis',
                'pre_order',
            ])->default('tersedia')->after('stock');

            $table->string('condition')->nullable()->after('description');
            // contoh: Baru

            $table->string('shipping_area')->nullable()->after('condition');
            // contoh: Seluruh Indonesia

            $table->string('payment_method')->nullable()->after('shipping_area');
            // contoh: Transfer / COD

            $table->json('advantages')->nullable()->after('payment_method');
            // contoh: ["Ringkas", "Mudah", "Cocok hadiah"]

            $table->string('whatsapp')->nullable()->after('advantages');
            $table->string('email')->nullable()->after('whatsapp');
            $table->string('service_hours')->nullable()->after('email');

            $table->boolean('is_active')->default(true)->after('service_hours');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'badge',
                'category',
                'stock',
                'stock_status',
                'condition',
                'shipping_area',
                'payment_method',
                'advantages',
                'whatsapp',
                'email',
                'service_hours',
                'is_active',
            ]);
        });
    }
};