@extends('layouts.app')

@section('content')
    <div class="container my-4">
        <div class="card page-card mx-auto">
            <div class="card-body">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
                    <div>
                        <h1 class="mb-1">Peminjaman</h1>
                        <p class="text-muted mb-0">Rekap peminjaman peralatan laboratorium.</p>
                    </div>
                    <a href="{{ route('peminjaman.create') }}" class="btn btn-primary mt-3 mt-md-0">Tambah Peminjaman</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-striped table-hover mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Pengguna</th>
                                <th>Peralatan</th>
                                <th>Tanggal Pinjam</th>
                                <th>Status</th>
                                <th>Tanggal Kembali</th>
                                <th>Jumlah</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        @forelse($peminjamans as $p)
                            <tr>
                                <td>{{ $p->id }}</td>
                                <td>{{ $p->pengguna?->nama ?? '-' }}</td>
                                <td>{{ $p->peralatan?->nama_peralatan ?? '-' }}</td>
                                <td>{{ $p->tanggal_pinjam }}</td>
                                <td>{{ $p->status === 'pinjam' ? 'Masih dipinjam' : 'Sudah dikembalikan' }}</td>
                                <td>{{ $p->tanggal_kembali ?? '-' }}</td>
                                <td>{{ $p->jumlah_pinjam }}</td>
                                <td>
                                    <a href="{{ route('peminjaman.show', $p) }}" class="btn btn-sm btn-outline-secondary me-2">Lihat</a>
                                    <a href="{{ route('peminjaman.edit', $p) }}" class="btn btn-sm btn-outline-primary me-2">Edit</a>
                                    <form action="{{ route('peminjaman.destroy', $p) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus?')">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-secondary">Belum ada data peminjaman.</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
