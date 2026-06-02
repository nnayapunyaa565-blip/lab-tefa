<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peralatan;
use App\Models\Peminjaman;
use App\Models\Pengguna;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $penggunaCount = User::count();
        $peralatanCount = Peralatan::count();
        $peminjamanCount = Peminjaman::count();
        $activePeminjamanCount = Peminjaman::where('status', 'pinjam')->count();
        $recentPeminjamans = Peminjaman::with(['pengguna', 'peralatan'])->latest()->take(5)->get();

        return view('dashboard', compact('penggunaCount', 'peralatanCount', 'peminjamanCount', 'activePeminjamanCount', 'recentPeminjamans'));
    }
}
