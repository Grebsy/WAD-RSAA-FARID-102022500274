<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
     public function run(): void // 
     {
        // Membuat Akun Admin
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'password' => Hash::make('123'),
                'role' => 'admin',
            ]
        );

        // Membuat Akun Petugas / Staff
        User::updateOrCreate(
            ['username' => 'petugas'],
            [
                'password' => Hash::make('123'),
                'role' => 'petugas',
            ]
        );
    }
}