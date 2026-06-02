@extends('layouts.app')

@section('content')
    <div class="container my-4">
        <div class="card page-card mx-auto">
            <div class="card-body">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
                    <div>
                        <h1 class="mb-1">Peralatan</h1>
                        <p class="text-muted mb-0">Daftar peralatan laboratorium dengan status stok.</p>
                    </div>
                    <a href="{{ route('peralatan.create') }}" class="btn btn-primary mt-3 mt-md-0">Tambah Peralatan</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-striped table-hover mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Foto</th>
                                <th>Nama</th>
                                <th>Kategori</th>
                                <th>Kondisi</th>
                                <th>Stok</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach($peralatans as $p)
                            <tr>
                                <td>{{ $p->id }}</td>
                                <td>
                                    @if($p->foto)
                                        <img src="{{ asset('storage/' . $p->foto) }}" alt="{{ $p->nama_peralatan }}" class="image-thumb" style="width:50px!important;height:50px!important;max-width:50px!important;max-height:50px!important;object-fit:cover!important;">
                                    @else
                                        <span class="text-muted small">Tidak ada</span>
                                    @endif
                                </td>
                                <td>{{ $p->nama_peralatan }}</td>
                                <td>{{ $p->kategori }}</td>
                                <td>{{ ucfirst($p->kondisi) }}</td>
                                <td>{{ $p->jumlah_stok }}</td>
                                <td>
                                    <a href="{{ route('peralatan.show', $p) }}" class="btn btn-sm btn-outline-secondary me-2">Lihat</a>
                                    <a href="{{ route('peralatan.edit', $p) }}" class="btn btn-sm btn-outline-primary me-2">Edit</a>
                                    <form action="{{ route('peralatan.destroy', $p) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus?')">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
