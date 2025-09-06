@extends('layouts.app')

@section('title', 'Ubah Kategori')

@section('content')
<section class="section">
    <div class="section-header">
        <h1>Kategori Surat / Ubah</h1>
    </div>

    <div class="section-body">
        <h2 class="section-title">Ubah data kategori surat.</h2>
        <p class="section-lead">Perbarui informasi di bawah, lalu klik "Simpan" untuk menyimpan perubahan.</p>

        <div class="w-90">
            <div class="bg-white p-3 rounded shadow-sm">

                <form action="{{ route('categories.update', $category->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-group row align-items-center">
                        <label class="col-md-3 col-form-label">ID</label>
                        <div class="col-md-9">
                            <input type="text" class="form-control" value="{{ $category->id }}" disabled>
                        </div>
                    </div>

                    <div class="form-group row align-items-center">
                        <label for="nama_kategori" class="col-md-3 col-form-label">Nama Kategori</label>
                        <div class="col-md-9">
                            <input type="text" name="nama_kategori" class="form-control @error('nama_kategori') is-invalid @enderror" value="{{ old('nama_kategori', $category->nama_kategori) }}" required>
                            @error('nama_kategori')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row align-items-center">
                        <label for="judul" class="col-md-3 col-form-label">Judul</label>
                        <div class="col-md-9">
                            <textarea name="judul" class="form-control @error('judul') is-invalid @enderror" required>{{ old('judul', $category->judul) }}</textarea>
                            @error('judul')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row">
                        <div class="col-md-9 offset-md-3">
                            <a href="{{ route('categories.index') }}" class="btn btn-secondary">Kembali</a>
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>
</section>
@endsection
