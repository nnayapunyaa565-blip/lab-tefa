<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use Illuminate\Http\Request;

class PenggunaController extends Controller
{
    public function index(Request $request)
    {
        $items = Pengguna::all();
        if ($request->wantsJson()) {
            return response()->json($items);
        }
        return view('pengguna.index', ['penggunas' => $items]);
    }

    public function show(Request $request, $id)
    {
        $item = Pengguna::findOrFail($id);
        if ($request->wantsJson()) {
            return response()->json($item);
        }
        return view('pengguna.show', ['pengguna' => $item]);
    }

    public function create()
    {
        return view('pengguna.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string',
            'kelas' => 'nullable|string',
            'jurusan' => 'nullable|string',
            'no_hp' => 'nullable|string',
        ]);

        $pengguna = Pengguna::create($data);
        if ($request->wantsJson()) {
            return response()->json($pengguna, 201);
        }
        return redirect()->route('pengguna.index')->with('success', 'Pengguna dibuat.');
    }

    public function update(Request $request, $id)
    {
        $pengguna = Pengguna::findOrFail($id);
        $data = $request->validate([
            'nama' => 'sometimes|required|string',
            'kelas' => 'nullable|string',
            'jurusan' => 'nullable|string',
            'no_hp' => 'nullable|string',
        ]);

        $pengguna->update($data);
        if ($request->wantsJson()) {
            return response()->json($pengguna);
        }
        return redirect()->route('pengguna.index')->with('success', 'Pengguna diperbarui.');
    }

    public function destroy($id)
    {
        $p = Pengguna::findOrFail($id);
        $p->delete();
        if (request()->wantsJson()) {
            return response()->noContent();
        }
        return redirect()->route('pengguna.index')->with('success', 'Pengguna dihapus.');
    }
}
