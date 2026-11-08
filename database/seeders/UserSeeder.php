<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;


class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        
    $admin = User::firstOrCreate(
        ['email' => 'admin@lab.test'],
        ['name' => 'Admin Lab', 'password' => Hash::make('password')]
    );
    $admin->syncRoles('admin');

    $aslab = User::firstOrCreate(
        ['email' => 'aslab@lab.test'],
        ['name' => 'Aslab Lab', 'password' => Hash::make('password')]
    );
    $aslab->syncRoles('aslab');
    }
}
