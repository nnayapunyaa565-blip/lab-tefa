@extends('layouts.app')

@section('content')
    <div class="container my-4">
        <div class="card page-card mx-auto" style="max-width: 760px;">
            <div class="card-body">
                <h1 class="card-title">Detail Peminjaman</h1>
                <p class="text-muted mb-4">Informasi lengkap peminjaman peralatan.</p>
                <dl class="row">
                    <dt class="col-sm-4">Pengguna</dt><dd class="col-sm-8">{{ $peminjaman->pengguna?->nama }}</dd>
        <dt class="col-sm-3">Peralatan</dt><dd class="col-sm-9">{{ $peminjaman->peralatan?->nama_peralatan }}</dd>
        <dt class="col-sm-3">Tanggal Pinjam</dt><dd class="col-sm-9">{{ $peminjaman->tanggal_pinjam }}</dd>
        <dt class="col-sm-3">Status</dt><dd class="col-sm-9">{{ $peminjaman->status === 'pinjam' ? 'Masih dipinjam' : 'Sudah dikembalikan' }}</dd>
        <dt class="col-sm-3">Tanggal Kembali</dt><dd class="col-sm-9">{{ $peminjaman->tanggal_kembali ?? '-' }}</dd>
        <dt class="col-sm-4">Jumlah</dt><dd class="col-sm-8">{{ $peminjaman->jumlah_pinjam }}</dd>
                </dl>
                <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>
@endsection
