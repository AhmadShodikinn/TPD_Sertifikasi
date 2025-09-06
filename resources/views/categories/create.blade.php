@extends('layouts.app')

@section('title', 'Tambah Kategori')

@section('content')
<section class="section">
    <div class="section-header">
        <h1>Kategori Surat / Tambah</h1>
    </div>

    <div class="section-body">
        <h2 class="section-title">Tambahkan data kategori surat baru.</h2>
        <p class="section-lead">Jika sudah selesai, jangan lupa untuk mengklik tombol "Simpan"</p>

        <div class="w-90">
            <div class="bg-white p-3 rounded shadow-sm">

                <form action="{{ route('categories.store') }}" method="POST">
                    @csrf

                    <div class="form-group row align-items-center">
                        <label class="col-md-3 col-form-label">ID (Auto Increment)</label>
                        <div class="col-md-9">
                            <input type="text" disabled class="form-control" value="(Auto Generated)">
                        </div>
                    </div>

                    <div class="form-group row align-items-center">
                        <label for="nama_kategori" class="col-md-3 col-form-label">Nama Kategori</label>
                        <div class="col-md-9">
                            <input type="text" class="form-control @error('nama_kategori') is-invalid @enderror" name="nama_kategori" value="{{ old('nama_kategori') }}" required>
                            @error('nama_kategori')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row align-items-center">
                        <label for="judul" class="col-md-3 col-form-label">Judul</label>
                        <div class="col-md-9">
                            <textarea class="form-control @error('judul') is-invalid @enderror" name="judul" required>{{ old('judul') }}</textarea>
                            @error('judul')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row">
                        <div class="col-md-9 offset-md-3">
                            <a href="{{ route('categories.index') }}" class="btn btn-secondary">Kembali</a>
                            <button type="submit" class="btn btn-primary">Simpan</button>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>
</section>
@endsection
