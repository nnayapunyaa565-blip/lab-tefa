<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['name' => 'Admin', 'email' => 'admin@gmail.com', 'password' => Hash::make('password')],
            ['name' => 'Siswa One', 'email' => 'siswa1@gmail.com', 'password' => Hash::make('password')],
            ['name' => 'Siswa Two', 'email' => 'siswa2@gmail.com', 'password' => Hash::make('password')],
        ];

        foreach ($users as $u) {
            // buat jika belum ada
            User::updateOrCreate(['email' => $u['email']], $u);
        }
    }
}
