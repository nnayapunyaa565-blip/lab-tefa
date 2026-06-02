@extends('layouts.app')

@section('content')
    <h1>Edit Pengguna</h1>
    <form method="POST" action="{{ route('pengguna.update', $pengguna) }}">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input name="nama" type="text" value="{{ $pengguna->nama }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Kelas</label>
            <input name="kelas" type="text" value="{{ $pengguna->kelas }}" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Jurusan</label>
            <input name="jurusan" type="text" value="{{ $pengguna->jurusan }}" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">No HP</label>
            <input name="no_hp" type="text" value="{{ $pengguna->no_hp }}" class="form-control">
        </div>
        <button class="btn btn-primary">Simpan</button>
    </form>
@endsection
