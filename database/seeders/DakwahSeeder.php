<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DakwahSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        // Ambil code ustadz yang tersedia (contoh: KH-0001, KH-0002)
        // Kamu bisa sesuaikan key-nya kalau code beda.
        $u1 = DB::table('ustadz')->where('code', 'KH-0001')->value('code');
        $u2 = DB::table('ustadz')->where('code', 'KH-0002')->value('code');

        // Kalau ternyata belum ada (misal ustadz seeder belum jalan), fallback ambil 2 ustadz pertama
        if (!$u1) $u1 = DB::table('ustadz')->orderBy('id')->value('code');
        if (!$u2) $u2 = DB::table('ustadz')->orderBy('id')->skip(1)->value('code');

        // Kalau masih kosong, stop biar jelas errornya
        if (!$u1 || !$u2) {
            $this->command?->warn('Seeder Dakwah: data ustadz belum ada / kurang dari 2. Jalankan UstadzSeeder dulu.');
            return;
        }

        DB::table('dakwah')->insert([
    [
        'ustadz_code'   => $u1,
        'title'         => 'Tafsir Surat Al-Mulk (Ayat 1–10)',
        'date'          => '2024-05-20',
        'islamic_date'  => '12 Syawwal 1445 H',
        'time'          => '13.00 - 15.00 WIB',
        'location'      => 'Masjid Al-Hikmah',
        'created_at'    => $now,
        'updated_at'    => $now,
    ],
    [
        'ustadz_code'   => $u2,
        'title'         => 'Tafsir Surat Al-Mulk (Ayat 11–20)',
        'date'          => '2024-05-27',
        'islamic_date'  => '19 Syawwal 1445 H',
        'time'          => '13.00 - 15.00 WIB',
        'location'      => 'Masjid Al-Hikmah',
        'created_at'    => $now,
        'updated_at'    => $now,
    ],
    [
        'ustadz_code'   => $u1,
        'title'         => 'Fiqih Shalat: Rukun & Sunnah',
        'date'          => '2024-05-29',
        'islamic_date'  => '21 Syawwal 1445 H',
        'time'          => '19.30 - 21.00 WIB',
        'location'      => 'Masjid Al-Hikmah',
        'created_at'    => $now,
        'updated_at'    => $now,
    ],
    [
        'ustadz_code'   => $u2,
        'title'         => 'Adab Menuntut Ilmu (Bagian 1)',
        'date'          => '2024-05-31',
        'islamic_date'  => '23 Syawwal 1445 H',
        'time'          => '20.00 - 21.30 WIB',
        'location'      => 'Masjid Al-Hikmah',
        'created_at'    => $now,
        'updated_at'    => $now,
    ],
]);

    }
}
