<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Peminjaman;

class PeminjamanSeeder extends Seeder
{
    public function run(): void
    {
        // create a sample peminjaman linking first pengguna and first peralatan
        Peminjaman::create([
            'pengguna_id' => 1,
            'peralatan_id' => 1,
            'tanggal_pinjam' => now()->toDateString(),
            'tanggal_kembali' => null,
            'jumlah_pinjam' => 1,
        ]);
    }
}
