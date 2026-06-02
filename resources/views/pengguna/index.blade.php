@extends('layouts.app')

@section('content')
    <div class="container my-4">
        <div class="card page-card mx-auto">
            <div class="card-body">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
                    <div>
                        <h1 class="mb-1">Pengguna</h1>
                        <p class="text-muted mb-0">Daftar pengguna laboratorium Tefa PPLG.</p>
                    </div>
                    <a href="{{ route('pengguna.create') }}" class="btn btn-primary mt-3 mt-md-0">Tambah Pengguna</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-striped table-hover mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Nama</th>
                                <th>Kelas</th>
                                <th>Jurusan</th>
                                <th>No HP</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach($penggunas as $p)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td><a href="{{ route('pengguna.show', $p) }}">{{ $p->nama }}</a></td>
                                <td>{{ $p->kelas }}</td>
                                <td>{{ $p->jurusan }}</td>
                                <td>{{ $p->no_hp }}</td>
                                <td>
                                    <a href="{{ route('pengguna.edit', $p) }}" class="btn btn-sm btn-outline-primary me-2">Edit</a>
                                    <form action="{{ route('pengguna.destroy', $p) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus pengguna?')">Hapus</button>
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
