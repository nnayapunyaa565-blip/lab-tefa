<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengguna extends Model
{
    // Gunakan nama tabel yang sesuai jika bukan plural otomatis
    protected $table = 'penggunas';

    // contoh, boleh disesuaikan nanti
    protected $guarded = [];
}
