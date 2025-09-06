@extends('layouts.app')

@section('title', 'Edit Surat')

@section('content')
<section class="section">
    <div class="section-header">
        <h1>Arsip Surat / Edit</h1>
    </div>

    <div class="section-body">
        <h2 class="section-title">Edit informasi surat yang telah diarsipkan.</h2>
        <p class="section-lead">Anda dapat mengubah data surat dan mengganti file PDF jika diperlukan.</p>

        {{-- Container putih --}}
        <div class="w-90">
            <div class="bg-white p-3 rounded shadow-sm" style="padding-left: 10px; padding-right: 10px;">

                <form action="{{ url('/arsip/1') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- Nomor Surat --}}
                    <div class="form-group row align-items-center">
                        <label for="nomor_surat" class="col-md-3 col-form-label">Nomor Surat</label>
                        <div class="col-md-9">
                            <input type="text" class="form-control" id="nomor_surat" name="nomor_surat" value="001/IX/2025" required>
                        </div>
                    </div>

                    {{-- Kategori Surat --}}
                    <div class="form-group row align-items-center">
                        <label for="kategori_id" class="col-md-3 col-form-label">Kategori</label>
                        <div class="col-md-9">
                            <select name="kategori_id" id="kategori_id" class="form-control" required>
                                <option value="">-- Pilih Kategori --</option>
                                <option value="1" selected>Undangan</option>
                                <option value="2">Pengumuman</option>
                                <option value="3">Nota Dinas</option>
                                <option value="4">Pemberitahuan</option>
                            </select>
                        </div>
                    </div>

                    {{-- Judul --}}
                    <div class="form-group row align-items-center">
                        <label for="judul" class="col-md-3 col-form-label">Judul</label>
                        <div class="col-md-9">
                            <input type="text" class="form-control" id="judul" name="judul" value="Undangan Rapat Bulanan" required>
                        </div>
                    </div>

                    {{-- File Surat --}}
                    <div class="form-group row align-items-center">
                        <label for="file_input_id" class="col-md-3 col-form-label">Ganti File (PDF)</label>
                        <div class="col-md-9">
                            <input class="form-control" type="file" id="file_input_id" name="file_surat" accept="application/pdf" style="opacity:0; height:0; position:absolute; z-index:-1;">
                            <div class="input-group">
                                <span class="input-group-text" id="text_input_span_id" style="cursor: pointer;">Pilih File</span>
                                <input type="text" id="text_input_id" class="form-control" placeholder="Belum ada file dipilih" style="caret-color: transparent;" autocomplete="off" readonly>
                            </div>
                            <small class="text-muted">Kosongkan jika tidak ingin mengganti file.</small>
                        </div>
                    </div>

                    {{-- Tombol Simpan --}}
                    <div class="form-group row">
                        <div class="col-md-9 offset-md-3">
                            <a href="{{ url('/arsip/1') }}" class="btn btn-secondary">Kembali</a>
                            <button type="submit" class="btn btn-primary">Update</button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>
</section>
@endsection
