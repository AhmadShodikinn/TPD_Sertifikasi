@extends('layouts.app')

@section('title', 'Unggah Surat')

@section('content')
<section class="section">
    <div class="section-header">
        <h1>Arsip Surat / Unggah</h1>
    </div>

    <div class="section-body">
        <h2 class="section-title">Unggah surat yang telah terbit pada form ini untuk diarsipkan.</h2>
        <p class="section-lead">Catatan: Gunakan file berformat PDF</p>

        <div class="w-90">
            <div class="bg-white p-3 rounded shadow-sm" style="padding-left: 10px; padding-right: 10px;">

                <form action="{{ route('arsip.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    {{-- Nomor Surat --}}
                    <div class="form-group row align-items-center">
                        <label for="nomor_surat" class="col-md-3 col-form-label">Nomor Surat</label>
                        <div class="col-md-9">
                            <input type="text" 
                                   class="form-control @error('nomor_surat') is-invalid @enderror" 
                                   id="nomor_surat" 
                                   name="nomor_surat" 
                                   value="{{ old('nomor_surat') }}" 
                                   required>
                            @error('nomor_surat')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Kategori Surat --}}
                    <div class="form-group row align-items-center">
                        <label for="kategori_id" class="col-md-3 col-form-label">Kategori</label>
                        <div class="col-md-9">
                            <select name="kategori_id" 
                                    id="kategori_id" 
                                    class="form-control @error('kategori_id') is-invalid @enderror" 
                                    required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" 
                                        {{ old('kategori_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->nama_kategori }}
                                    </option>
                                @endforeach
                            </select>
                            @error('kategori_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Judul --}}
                    <div class="form-group row align-items-center">
                        <label for="judul" class="col-md-3 col-form-label">Judul</label>
                        <div class="col-md-9">
                            <input type="text" 
                                   class="form-control @error('judul') is-invalid @enderror" 
                                   id="judul" 
                                   name="judul" 
                                   value="{{ old('judul') }}" 
                                   required>
                            @error('judul')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- File Surat --}}
                    <div class="form-group row align-items-center">
                        <label for="file_input_id" class="col-md-3 col-form-label">File Surat (PDF)</label>
                        <div class="col-md-9">
                            <input class="form-control" 
                                   type="file" 
                                   id="file_input_id" 
                                   name="file_path" 
                                   accept="application/pdf" 
                                   required 
                                   style="opacity:0; height:0; position:absolute; z-index:-1;">
                            <div class="input-group">
                                <span class="input-group-text" 
                                      id="text_input_span_id" 
                                      style="cursor: pointer;">Pilih File</span>
                                <input type="text" 
                                       id="text_input_id" 
                                       class="form-control" 
                                       placeholder="Belum ada file dipilih" 
                                       style="caret-color: transparent;" 
                                       autocomplete="off" 
                                       readonly>
                            </div>
                            @error('file_path')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Tombol Simpan --}}
                    <div class="form-group row">
                        <div class="col-md-9 offset-md-3">
                            <a href="{{ route('arsip.index') }}" class="btn btn-secondary">Kembali</a>
                            <button type="submit" class="btn btn-primary">Simpan</button>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>
</section>

@endsection
