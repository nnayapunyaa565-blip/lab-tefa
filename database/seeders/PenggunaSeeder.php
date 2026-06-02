<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pengguna;

class PenggunaSeeder extends Seeder
{
    public function run(): void
    {
        Pengguna::insert([
            ['nama' => 'Alice', 'kelas' => 'X', 'jurusan' => 'RPL', 'no_hp' => '0811000001', 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Bob', 'kelas' => 'XI', 'jurusan' => 'TKJ', 'no_hp' => '0811000002', 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Charlie', 'kelas' => 'XII', 'jurusan' => 'RPL', 'no_hp' => '0811000003', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
