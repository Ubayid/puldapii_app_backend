<?php

namespace Database\Seeders;

use App\Models\DakwahTag;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DakwahTagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tags = [
            'Gratis',
            'Berbayar',
            'Umum',
            'Putri',
            'Putra',
            'Rutin',
            'Online',
            'Offline',
            // tambah lainnya di sini...
        ];

        foreach ($tags as $name) {
            $slug = Str::slug($name); // "Putri" -> "putri", "Berbayar" -> "berbayar"

            DakwahTag::updateOrCreate(
                ['slug' => $slug],
                ['name' => $name]
            );
        }
    }
}
