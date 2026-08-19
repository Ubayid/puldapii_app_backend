<?php

namespace App\Data;

class UstadzData
{
    public static function all(): array
    {
        return [
            [
                'id' => 1,
                'name' => 'Ust. Ahmad Fulan',
                'contact_number' => '0812-0000-0001',
                'email' => 'fulan@gmail.com',
                'outreach_area' => 'Jakarta Selatan, Depok',
                'main_role' => 'Imam, Muadzin, Khatib, Pemateri Kajian',
                'note' => 'Bisa khutbah Jumat',
                'image' => '',
            ],
            [
                'id' => 2,
                'name' => 'Ust. Muhammad Fulan',
                'contact_number' => '0812-0000-0002',
                'email' => 'Mfulan@gmail.com',
                'outreach_area' => 'Jakarta Selatan, Bekasi',
                'main_role' => 'Imam, Muadzin, Khatib',
                'note' => 'Bisa imam Tarawih',
                'image' => '',
            ],
        ];
    }

    public static function find(int $id): ?array
    {
        return collect(self::all())->firstWhere('id', $id);
    }
}
