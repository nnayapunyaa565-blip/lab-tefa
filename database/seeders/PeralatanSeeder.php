<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Peralatan;

class PeralatanSeeder extends Seeder
{
    public function run(): void
    {
        Peralatan::insert([
            ['nama_peralatan' => 'Laptop A', 'kategori' => 'Elektronik', 'jumlah_stok' => 5, 'kondisi' => 'Baik', 'created_at' => now(), 'updated_at' => now()],
            ['nama_peralatan' => 'Proyektor X', 'kategori' => 'AV', 'jumlah_stok' => 2, 'kondisi' => 'Baik', 'created_at' => now(), 'updated_at' => now()],
            ['nama_peralatan' => 'Kabel HDMI', 'kategori' => 'Aksesoris', 'jumlah_stok' => 10, 'kondisi' => 'Baik', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
