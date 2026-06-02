<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Pengguna;
use App\Models\Peralatan;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $items = Peminjaman::with(['pengguna','peralatan'])->get();
        if ($request->wantsJson()) {
            return response()->json($items);
        }
        return view('peminjaman.index', ['peminjamans' => $items]); // Pastikan view ini sudah ada dan bisa menampilkan data dengan benar
    }
// Show form buat peminjaman baru
    public function create() // Show form buat peminjaman baru
    {
        $penggunas = Pengguna::all();
        $peralatans = Peralatan::all();
        return view('peminjaman.create', compact('penggunas', 'peralatans'));
    }

    public function show(Request $request, $id) // Show detail peminjaman
    {
        $item = Peminjaman::with(['pengguna','peralatan'])->findOrFail($id);
        if ($request->wantsJson()) {
            return response()->json($item);
        }
        return view('peminjaman.show', ['peminjaman' => $item]);
    }

    public function store(Request $request) // Simpan data peminjaman baru
    {
        $data = $request->validate([
            'pengguna_id' => 'required|integer|exists:penggunas,id',
            'peralatan_id' => 'required|integer|exists:peralatan,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'nullable|date|required_if:status,kembali',
            'status' => 'required|in:pinjam,kembali',
            'jumlah_pinjam' => 'required|integer|min:1',
        ]);

        $peminjaman = Peminjaman::create($data);
        if ($request->wantsJson()) {
            return response()->json($peminjaman, 201);
        }
        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman dibuat.');
    }

    public function edit($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $penggunas = Pengguna::all();
        $peralatans = Peralatan::all();
        return view('peminjaman.edit', compact('peminjaman','penggunas','peralatans'));
    }

    public function update(Request $request, $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $data = $request->validate([
            'pengguna_id' => 'sometimes|required|integer|exists:penggunas,id',
            'peralatan_id' => 'sometimes|required|integer|exists:peralatan,id',
            'tanggal_pinjam' => 'sometimes|required|date',
            'tanggal_kembali' => 'nullable|date|required_if:status,kembali',
            'status' => 'sometimes|required|in:pinjam,kembali',
            'jumlah_pinjam' => 'sometimes|required|integer|min:1',
        ]);

        $peminjaman->update($data);
        if ($request->wantsJson()) {
            return response()->json($peminjaman);
        }
        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman diperbarui.');
    }

    public function destroy(Request $request, $id)
    {
        Peminjaman::findOrFail($id)->delete();
        if ($request->wantsJson()) {
            return response()->noContent();
        }
        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman dihapus.');
    }
}

//