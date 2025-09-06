@extends('layouts.app')

@section('title', 'Tambah Kategori')

@section('content')
<section class="section">
    <div class="section-header">
        <h1>Kategori Surat / Tambah</h1>
    </div>

    <div class="section-body">
        <h2 class="section-title">Tambahkan atau edit data kategori.</h2>
        <p class="section-lead"> Jika sudah selesai, jangan lupa untuk mengklik tombol "Simpan"</p>

        {{-- Container putih --}}
        <div class="w-90">
            <div class="bg-white p-3 rounded shadow-sm" style="padding-left: 10px; padding-right: 10px;">

                <form action="{{ url('/') }}" method="POST" enctype="multipart/form-data">
                @csrf

                    {{-- ID Kategori --}}
                    <div class="form-group row align-items-center">
                        <label for="id_kategori" class="col-md-3 col-form-label">ID (Auto Increment)</label>
                        <div class="col-md-9">
                            <input type="text" disabled class="form-control @error('id_kategori') is-invalid @enderror" id="id_kategori" name="id_kategori" value="{{ old('id_kategori') }}" required>
                            @error('id_kategori')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Nama Kategori --}}
                    <div class="form-group row align-items-center">
                        <label for="nama_kategori" class="col-md-3 col-form-label">Nama Kategori</label>
                        <div class="col-md-9">
                            <input type="text" class="form-control @error('nama_kategori') is-invalid @enderror" id="nama_kategori" name="nama_kategori" value="{{ old('nama_kategori') }}" required>
                            @error('nama_kategori')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Judul --}}
                    <div class="form-group row align-items-center">
                        <label for="judul" class="col-md-3 col-form-label">Judul</label>
                        <div class="col-md-9">
                            <textarea class="form-control @error('judul') is-invalid @enderror" id="judul" name="judul" required>{{ old('judul') }}</textarea>
                            @error('judul')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Tombol Simpan --}}
                    <div class="form-group row">
                        <div class="col-md-9 offset-md-3">
                            <a href="{{ url('/arsip') }}" class="btn btn-secondary">Kembali</a>
                            <button type="submit" class="btn btn-primary">Simpan</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
