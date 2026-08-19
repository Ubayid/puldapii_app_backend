<?php

namespace Database\Seeders;

use App\Models\UstadzRole;
use Illuminate\Database\Seeder;

class UstadzRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            ['slug' => 'imam',           	'name' => 'Imam'],
            ['slug' => 'pemateri_kajian', 	'name' => 'Pemateri Kajian'],
            ['slug' => 'khotib',   			'name' => "Khotib"],
        	['slug' => 'muadzin',           'name' => 'Muadzin'],
        	['slug' => 'relawan',           'name' => 'Relawan'],
        ];

        foreach ($roles as $r) {
            UstadzRole::updateOrCreate(
                ['slug' => $r['slug']],
                ['name' => $r['name']]
            );
        }

    }
}
