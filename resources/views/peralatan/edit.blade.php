@extends('layouts.app')

@section('content')
    <div class="container my-4">
        <div class="card form-card mx-auto" style="max-width: 680px;">
            <div class="card-body">
                <h1 class="card-title">Edit Peralatan</h1>
                <form method="POST" action="{{ route('peralatan.update', $peralatan) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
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
                        <input name="nama_peralatan" value="{{ old('nama_peralatan', $peralatan->nama_peralatan) }}" class="form-control @error('nama_peralatan') is-invalid @enderror" required>
                        @error('nama_peralatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <input name="kategori" value="{{ old('kategori', $peralatan->kategori) }}" class="form-control @error('kategori') is-invalid @enderror">
                        @error('kategori')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jumlah Stok</label>
                        <input name="jumlah_stok" value="{{ old('jumlah_stok', $peralatan->jumlah_stok) }}" type="number" class="form-control @error('jumlah_stok') is-invalid @enderror" required>
                        @error('jumlah_stok')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kondisi</label>
                        <select name="kondisi" class="form-control @error('kondisi') is-invalid @enderror" required>
                            <option value="">-- Pilih --</option>
                            <option value="baik" {{ old('kondisi', $peralatan->kondisi) === 'baik' ? 'selected' : '' }}>Baik</option>
                            <option value="rusak" {{ old('kondisi', $peralatan->kondisi) === 'rusak' ? 'selected' : '' }}>Rusak</option>
                        </select>
                        @error('kondisi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    @if($peralatan->foto)
                        <div class="mb-3">
                            <label class="form-label">Foto Saat Ini</label>
                            <div>
                                <img src="{{ asset('storage/' . $peralatan->foto) }}" alt="Foto Peralatan" class="image-thumb">
                            </div>
                        </div>
                    @endif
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
