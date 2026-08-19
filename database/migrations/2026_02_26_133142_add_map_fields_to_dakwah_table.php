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
        Schema::table('dakwah', function (Blueprint $table) {
            $table->decimal('location_lat', 10, 7)->nullable()->after('location');
            $table->decimal('location_lng', 10, 7)->nullable()->after('location_lat');
            $table->string('place_id', 255)->nullable()->after('location_lng');

            // opsional: simpan alamat hasil formatted_address dari Google
            $table->string('location_address', 255)->nullable()->after('place_id');

            // index biar pencarian/filter lebih cepat
            $table->index(['date']);
            $table->index(['location_lat', 'location_lng']);
            $table->index('place_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('dakwah', function (Blueprint $table) {
            $table->dropIndex(['dakwah_date_index']);
            $table->dropIndex(['dakwah_location_lat_location_lng_index']);
            $table->dropIndex(['dakwah_place_id_index']);

            $table->dropColumn([
                'location_lat',
                'location_lng',
                'place_id',
                // 'location_address',
            ]);
        });
    }
};
