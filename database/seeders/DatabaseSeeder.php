<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::create([
            'nama' => 'Hanifullah IT',
            'email' => 'admin@example.com',
            'jabatan' => 'Admin',
            'Password' => Hash::make('123456789'),
            'is_tugas' => false,
        ]);
        User::create([
            'nama' => 'Tono',
            'email' => 'tono@example.com',
            'jabatan' => 'Karyawan',
            'Password' => Hash::make('123456789'),
            'is_tugas' => false,
        ]);
        User::create([
            'nama' => 'Tini',
            'email' => 'Tini@example.com',
            'jabatan' => 'karyawan',
            'Password' => Hash::make('123456789'),
            'is_tugas' => false,
        ]);
    }
}
