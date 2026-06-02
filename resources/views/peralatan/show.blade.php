@extends('layouts.app')

@section('content')
    <div class="container my-4">
        <div class="card page-card mx-auto" style="max-width: 720px;">
            <div class="card-body">
                <h1 class="mb-3">Detail Peralatan</h1>
                @if($peralatan->foto)
                    <div class="mb-4 text-center">
                        <img src="{{ asset('storage/' . $peralatan->foto) }}" alt="Foto Peralatan" class="image-preview rounded" style="width:50px!important;height:50px!important;max-width:50px!important;max-height:50px!important;object-fit:cover!important;">
                    </div>
                @endif
                <dl class="row">
                    <dt class="col-sm-4">Nama</dt><dd class="col-sm-8">{{ $peralatan->nama_peralatan }}</dd>
                    <dt class="col-sm-4">Kategori</dt><dd class="col-sm-8">{{ $peralatan->kategori }}</dd>
                    <dt class="col-sm-4">Stok</dt><dd class="col-sm-8">{{ $peralatan->jumlah_stok }}</dd>
                    <dt class="col-sm-4">Kondisi</dt><dd class="col-sm-8">{{ $peralatan->kondisi }}</dd>
                </dl>
                <a href="{{ route('peralatan.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>
@endsection
