@extends('layout.app')

@section('title', 'Unggah Gambar Kegiatan')

@section('content')

    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>Unggah Gambar</h2>
            <a href="{{ route('dashboard.galeri.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali ke Daftar Galeri
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Ada kesalahan:</strong>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <form action="{{ route('dashboard.galeri.store') }}" method="post" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror" rows="3">{{ old('deskripsi') }}</textarea>
                @error('deskripsi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="link" class="form-label">Link</label>
                <textarea name="link" class="form-control @error('link') is-invalid @enderror" rows="3">{{ old('link') }}</textarea>
                @error('link')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="gambar" class="form-label">Upload Gambar</label>
                <input type="file" name="gambar" class="form-control @error('gambar') is-invalid @enderror" required>
                @error('gambar')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3" id="previewContainer" style="display: none;">
                <label class="form-label">Preview Gambar:</label><br>
                <img id="previewImage" src="#" alt="Preview" style="max-width: 300px;">
            </div>

            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="{{ route('dashboard.galeri.index') }}" class="btn btn-secondary">Batal</a>
        </form>

    </div>

@endsection
