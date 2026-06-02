@extends('layouts.app')

@section('content')
    <div class="container my-4">
        <div class="card form-card mx-auto" style="max-width: 760px;">
            <div class="card-body">
                <h1 class="card-title">Edit Peminjaman</h1>
                <p class="text-muted mb-4">Perbarui data peminjaman dan status pengembalian di sini.</p>
                <form method="POST" action="{{ route('peminjaman.update', $peminjaman) }}">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Pengguna</label>
                        <select name="pengguna_id" class="form-control" required>
                <option value="">-- Pilih --</option>
                @foreach($penggunas as $u)
                    <option value="{{ $u->id }}" {{ $peminjaman->pengguna_id == $u->id ? 'selected' : '' }}>{{ $u->nama }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Peralatan</label>
            <select name="peralatan_id" class="form-control" required>
                <option value="">-- Pilih --</option>
                @foreach($peralatans as $it)
                    <option value="{{ $it->id }}" {{ $peminjaman->peralatan_id == $it->id ? 'selected' : '' }}>{{ $it->nama_peralatan }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Tanggal Pinjam</label>
            <input name="tanggal_pinjam" type="date" value="{{ $peminjaman->tanggal_pinjam }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-control" required>
                <option value="pinjam" {{ $peminjaman->status === 'pinjam' ? 'selected' : '' }}>Masih dipinjam</option>
                <option value="kembali" {{ $peminjaman->status === 'kembali' ? 'selected' : '' }}>Sudah dikembalikan</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Tanggal Kembali</label>
            <input name="tanggal_kembali" type="date" value="{{ $peminjaman->tanggal_kembali }}" class="form-control">
            <small class="text-muted">Kosongkan jika status masih dipinjam.</small>
        </div>
        <div class="mb-3">
            <label class="form-label">Jumlah</label>
            <input name="jumlah_pinjam" type="number" value="{{ $peminjaman->jumlah_pinjam }}" class="form-control" min="1" required>
        </div>
        <button class="btn btn-primary">Simpan</button>
    </form>
            </div>
        </div>
    </div>
@endsection

