<?php

namespace Database\Seeders;

use App\Models\Ustadz;
use App\Models\UstadzRole;
use Illuminate\Database\Seeder;

class UstadzRoleAssignSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $imam   = UstadzRole::where('slug', 'imam')->first();
        $kajian = UstadzRole::where('slug', 'pemateri_kajian')->first();
        $jumat  = UstadzRole::where('slug', 'khutbah_jumat')->first();

        // contoh: ambil ustadz berdasarkan code (lebih aman dari id)
        $u1 = Ustadz::where('code', 'KH-0001')->first();
        $u2 = Ustadz::where('code', 'KH-0002')->first();

        if ($u1) {
            $u1->roles()->sync(array_filter([
                $imam?->id,
                $kajian?->id,
                $jumat?->id,
            ]));
        }

        if ($u2) {
            $u2->roles()->sync(array_filter([
                $kajian?->id,
                $jumat?->id,
            ]));
        }
    }
}
