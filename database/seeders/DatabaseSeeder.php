<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Role dan akun petugas (BL-06)
        $this->call([
            RoleSeeder::class,
            UserSeeder::class,
        ]);

        // Data master. Dibuat bertahap per kartu (BL-02, BL-03, BL-04).
        // Urutan penting: kategori dan lokasi harus ada sebelum inventaris.
        // class_exists() membuat file ini aman dipakai sebelum seeder-nya ada,
        // jadi file ini cukup diganti SEKALI dan tidak perlu diedit lagi.
        foreach ([
            CategorySeeder::class,
            LocationSeeder::class,
            InventorySeeder::class,
        ] as $seeder) {
            if (class_exists($seeder)) {
                $this->call($seeder);
            }
        }
    }
}
