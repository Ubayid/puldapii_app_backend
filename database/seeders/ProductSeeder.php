<?php

namespace Database\Seeders;

use Illuminate\Support\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        DB::table('products')->insert([
           [
            'id' => 1,
            'name' => 'Kopi Gayo Premium',
            'description' =>
            'Kopi Gayo terbaik dari Aceh dengan cita rasa khas dan aroma kuat.',
            'price' => 45000,
            'image' =>
            'images/1.png',
        ],
        [
            'id' => 2,
            'name' => 'Teh Hijau Organik',
            'description' =>
            'Teh hijau alami yang menyegarkan dan menyehatkan tubuh.',
            'price' => 30000,
            'image' =>
            'images/2.png',
        ],
        [
            'id' => 3,
            'name' => 'Madu Hutan Asli',
            'description' =>
            'Madu asli dari hutan tropis Indonesia.',
            'price' => 60000,
            'image' =>
            'images/3.png',
        ],
        [
            'id' => 4,
            'name' => 'Keripik Pisang Manis',
            'description' =>
            'Camilan sehat dari pisang pilihan.',
            'price' => 15000,
            'image' => 'images/4.png',
        ],
        ]);

    }
}

