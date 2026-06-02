<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    protected $table = 'peminjaman';
    protected $fillable = ['pengguna_id', 'peralatan_id', 'jumlah_pinjam', 'tanggal_pinjam', 'tanggal_kembali', 'status'];

    // Relasi ke Pengguna
    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class);
    }

    // Relasi ke Peralatan
    public function peralatan()
    {
        return $this->belongsTo(Peralatan::class);
    }
}