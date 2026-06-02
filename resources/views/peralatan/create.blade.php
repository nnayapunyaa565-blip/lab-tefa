@extends('layouts.app')

@section('content')
    <div class="container my-4">
        <div class="card form-card mx-auto" style="max-width: 680px;">
            <div class="card-body">
                <h1 class="card-title">Tambah Peralatan</h1>
                <p class="text-muted mb-4">Isi detail peralatan baru yang tersedia di laboratorium.</p>
                <form method="POST" action="{{ route('peralatan.store') }}" enctype="multipart/form-data">
                    @csrf
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input name="nama_peralatan" value="{{ old('nama_peralatan') }}" class="form-control @error('nama_peralatan') is-invalid @enderror" required>
                        @error('nama_peralatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <input name="kategori" value="{{ old('kategori') }}" class="form-control @error('kategori') is-invalid @enderror">
                        @error('kategori')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jumlah Stok</label>
                        <input name="jumlah_stok" value="{{ old('jumlah_stok') }}" type="number" class="form-control @error('jumlah_stok') is-invalid @enderror" required>
                        @error('jumlah_stok')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kondisi</label>
                        <select name="kondisi" class="form-control @error('kondisi') is-invalid @enderror" required>
                            <option value="">-- Pilih --</option>
                            <option value="baik" {{ old('kondisi') === 'baik' ? 'selected' : '' }}>Baik</option>
                            <option value="rusak" {{ old('kondisi') === 'rusak' ? 'selected' : '' }}>Rusak</option>
                        </select>
                        @error('kondisi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Foto Peralatan</label>
                        <input type="file" name="foto" class="form-control @error('foto') is-invalid @enderror">
                        @error('foto')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </form>
            </div>
        </div>
    </div>
@endsection
