<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        $locations = [
            ['name' => 'Lab Komputer 1', 'description' => 'Ruang praktikum utama'],
            ['name' => 'Lab Komputer 2', 'description' => 'Ruang praktikum kedua'],
            ['name' => 'Lemari Peralatan A', 'description' => 'Penyimpanan alat kecil dan kabel'],
            ['name' => 'Ruang Penyimpanan', 'description' => 'Gudang perangkat cadangan'],
        ];

        foreach ($locations as $location) {
            Location::firstOrCreate(['name' => $location['name']], $location);
        }
    }
}
