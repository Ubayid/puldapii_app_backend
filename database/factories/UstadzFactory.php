<?php

namespace Database\Factories;

use App\Models\Ustadz;
use Illuminate\Database\Eloquent\Factories\Factory;

class UstadzFactory extends Factory
{
    protected $model = Ustadz::class;

    public function definition(): array
    {
        $names = [
            'Ust. Ahmad Fauzi',
            'Ust. Muhammad Ridwan',
            'Ust. Abdul Hakim',
            'Ust. Firanda',
            'Ust. Kholid Basalamah',
            'Ust. Syafiq Riza',
            'Ust. Erwandi',
            'Ust. Oemar Mita',
            'Ust. Badrusalam',
            'Ust. Aris Munandar',
        ];

        $titles = ['Lc.', 'Lc. M.A.', 'Lc. M.Pd.', 'S.Pd.I.', 'M.H.I.'];
        $expertise = ['Hadis', 'Fiqih', 'Tafsir', 'Akidah', 'Dakwah'];
        $cities = ['Jakarta', 'Bandung', 'Bekasi', 'Bogor', 'Depok', 'Yogyakarta'];

        return [
            'code' => 'KH-' . str_pad((string) fake()->unique()->numberBetween(1, 9999), 4, '0', STR_PAD_LEFT),
            'name' => fake()->randomElement($names),
            'title' => fake()->randomElement($titles),
            'gender' => 'Laki-laki',
            'birth_place' => fake()->randomElement($cities),
            'birth_date' => fake()->date('Y-m-d', '2000-01-01'),
            'contact_number' => '08' . fake()->numerify('##########'),
            'email' => fake()->unique()->safeEmail(),
            'address' => fake()->address(),
            'village' => fake()->optional()->word(),
            'district' => fake()->optional()->word(),
            'city' => fake()->randomElement($cities),
            'main_theme' => fake()->randomElement(['Tafsir', 'Hadits', 'Fiqih']),
            'languages' => 'Indonesia, Arab',
            'status' => fake()->randomElement(['Aktif', 'Nonaktif']),
            'mosque_reference' => fake()->optional()->company(),
            'admin_note' => fake()->optional()->sentence(),
            'image' => fake()->randomElement([
                'images/ust_firanda.png',
                'images/ust_khalid.png',
                'images/default.png',
            ]),
            'related_videos' => json_encode([
    			'https://youtube.com/watch?v=xxx',
    			'https://youtube.com/watch?v=yyy',
			]),
        ];
    }
}