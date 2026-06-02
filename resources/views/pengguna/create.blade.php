@extends('layouts.app')

@section('content')
    <div class="container my-5">
        <div class="card form-card mx-auto" style="max-width: 720px;">
            <div class="card-body">
                <h1 class="card-title mb-4">Tambah Pengguna</h1>
                <form method="POST" action="{{ route('pengguna.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input name="nama" type="text" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kelas</label>
                        <input name="kelas" type="text" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jurusan</label>
                        <input name="jurusan" type="text" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">No HP</label>
                        <input name="no_hp" type="text" class="form-control">
                    </div>
                    <button class="btn btn-primary">Simpan</button>
                </form>
            </div>
        </div>
    </div>
@endsection
