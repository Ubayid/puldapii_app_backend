<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Expertise;

class ExpertiseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            'Hadits',
            'Fiqih',
            'Tafsir',
            'Aqidah',
            'Akhlak',
            'Muamalah',
        ];

        foreach ($items as $item) {
            Expertise::firstOrCreate(['name' => $item]);
        }
    }
}
