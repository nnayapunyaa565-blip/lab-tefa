<?php

namespace App\Http\Controllers;

use App\Models\Peralatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PeralatanController extends Controller
{
    public function index(Request $request)
    {
        $items = Peralatan::all();
        if ($request->wantsJson()) {
            return response()->json($items);
        }
        return view('peralatan.index', ['peralatans' => $items]);
    }

    public function create()
    {
        return view('peralatan.create');
    }

    public function show(Request $request, $id)
    {
        $item = Peralatan::findOrFail($id);
        if ($request->wantsJson()) {
            return response()->json($item);
        }
        return view('peralatan.show', ['peralatan' => $item]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_peralatan' => 'required|string',
            'kategori' => 'nullable|string',
            'jumlah_stok' => 'required|integer',
            'kondisi' => 'required|in:baik,rusak',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('peralatan', 'public');
        }

        $peralatan = Peralatan::create($data);
        if ($request->wantsJson()) {
            return response()->json($peralatan, 201);
        }
        return redirect()->route('peralatan.index')->with('success', 'Peralatan dibuat.');
    }

    public function edit($id)
    {
        $peralatan = Peralatan::findOrFail($id);
        return view('peralatan.edit', ['peralatan' => $peralatan]);
    }

    public function update(Request $request, $id)
    {
        $peralatan = Peralatan::findOrFail($id);
        $data = $request->validate([
            'nama_peralatan' => 'sometimes|required|string',
            'kategori' => 'nullable|string',
            'jumlah_stok' => 'sometimes|required|integer',
            'kondisi' => 'sometimes|required|in:baik,rusak',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            if ($peralatan->foto) {
                Storage::disk('public')->delete($peralatan->foto);
            }
            $data['foto'] = $request->file('foto')->store('peralatan', 'public');
        }

        $peralatan->update($data);
        if ($request->wantsJson()) {
            return response()->json($peralatan);
        }
        return redirect()->route('peralatan.index')->with('success', 'Peralatan diperbarui.');
    }

    public function destroy(Request $request, $id)
    {
        Peralatan::findOrFail($id)->delete();
        if ($request->wantsJson()) {
            return response()->noContent();
        }
        return redirect()->route('peralatan.index')->with('success', 'Peralatan dihapus.');
    }
}
