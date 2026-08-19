<?php

namespace Database\Seeders;

use Carbon\Carbon;
use App\Models\Ustadz;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UstadzSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       Ustadz::factory()->count(10)->create();
    }
}
