<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    public function run(): void
    {
        $facilities = [
            'Parkir',
            'Toilet',
            'Mushola',
            'Ruang Ganti',
            'WiFi',
            'Kantin',
            'Tribun',
            'AC',
            'Penerangan',
            'Shower',
            'Loker',
        ];

        foreach ($facilities as $name) {
            Facility::firstOrCreate(['name' => $name]);
        }
    }
}
