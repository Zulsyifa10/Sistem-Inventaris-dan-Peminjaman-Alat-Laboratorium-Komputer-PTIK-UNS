<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        $locations = [
            ['name' => 'Lab Komputer 1', 'description' => 'Ruang praktikum komputer utama'],
            ['name' => 'Lab Komputer 2', 'description' => 'Ruang praktikum komputer kedua'],
            ['name' => 'Lemari Peralatan A', 'description' => 'Penyimpanan alat berukuran kecil'],
            ['name' => 'Ruang Penyimpanan', 'description' => 'Gudang perlengkapan lab'],
        ];

        foreach ($locations as $location) {
            Location::firstOrCreate(['name' => $location['name']], $location);
        }
    }
}