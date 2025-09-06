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

        {{-- Container putih --}}
        <div class="w-90">
            <div class="bg-white p-3 rounded shadow-sm" style="padding-left: 10px; padding-right: 10px;">

                {{-- Gantilah route sesuai kebutuhan, misal kategori.update --}}
                <form action="{{ url('/') }}" method="POST">
                    @csrf
                    @method('PUT') {{-- Penting untuk form edit! --}}

                    {{-- ID Kategori --}}
                    <div class="form-group row align-items-center">
                        <label for="id_kategori" class="col-md-3 col-form-label">ID</label>
                        <div class="col-md-9">
                            <input type="text" class="form-control" value="" disabled>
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
                            <textarea class="form-control @error('judul') is-invalid @enderror" id="judul" name="judul" required>{{ old('judul')  }}</textarea>
                            @error('judul')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Tombol Simpan --}}
                    <div class="form-group row">
                        <div class="col-md-9 offset-md-3">
                            <a href="{{ url('/') }}" class="btn btn-secondary">Kembali</a>
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>
</section>
@endsection
