@extends('layouts.app')

@section('content')
    <h1>Detail Pengguna</h1>
    <dl class="row">
        <dt class="col-sm-3">Nama</dt><dd class="col-sm-9">{{ $pengguna->nama }}</dd>
        <dt class="col-sm-3">Kelas</dt><dd class="col-sm-9">{{ $pengguna->kelas }}</dd>
        <dt class="col-sm-3">Jurusan</dt><dd class="col-sm-9">{{ $pengguna->jurusan }}</dd>
        <dt class="col-sm-3">No HP</dt><dd class="col-sm-9">{{ $pengguna->no_hp }}</dd>
    </dl>
    <a href="{{ route('pengguna.index') }}" class="btn btn-secondary">Kembali</a>
@endsection
