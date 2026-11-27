<?php

namespace Database\Seeders;

use App\Models\Sport;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SportSeeder extends Seeder
{
    public function run(): void
    {
        $sports = [
            'Futsal',
            'Mini Soccer',
            'Badminton',
            'Basket',
            'Voli',
            'Tenis',
            'Padel',
            'Tenis Meja',
        ];

        foreach ($sports as $name) {
            Sport::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'is_active' => true],
            );
        }
    }
}
