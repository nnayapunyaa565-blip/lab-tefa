@extends('layouts.app')

@section('content')
    <div class="container my-4">
        <div class="card form-card mx-auto" style="max-width: 720px;">
            <div class="card-body">
                <h1 class="card-title">Tambah Peminjaman</h1>
                <p class="text-muted mb-4">Catat peminjaman peralatan agar data tetap teratur.</p>
                <form method="POST" action="{{ route('peminjaman.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Pengguna</label>
                        <select name="pengguna_id" class="form-control" required>
                            <option value="">-- Pilih --</option>
                            @foreach($penggunas as $u)
                                <option value="{{ $u->id }}">{{ $u->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Peralatan</label>
                        <select name="peralatan_id" class="form-control" required>
                            <option value="">-- Pilih --</option>
                            @foreach($peralatans as $it)
                                <option value="{{ $it->id }}">{{ $it->nama_peralatan }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tanggal Pinjam</label>
                        <input name="tanggal_pinjam" type="date" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-control" required>
                            <option value="pinjam">Masih dipinjam</option>
                            <option value="kembali">Sudah dikembalikan</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tanggal Kembali</label>
                        <input name="tanggal_kembali" type="date" class="form-control">
                        <small class="text-muted">Biarkan kosong jika status masih dipinjam.</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jumlah</label>
                        <input name="jumlah_pinjam" type="number" class="form-control" min="1" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </form>
            </div>
        </div>
    </div>
@endsection
