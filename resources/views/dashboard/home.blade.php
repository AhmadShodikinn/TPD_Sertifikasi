@extends('layouts.app')

@section('title', 'Arsip Surat')

@section('content')
    <section class="section">
        <div class="section-header">
        <h1>Arsip Surat</h1>
        </div>

        <div class="section-body">
            <h2 class="section-title">Berikut ini adalah surat-surat yang telah terbit dan diarsipkan</h2>
            <p class="section-lead">Klik "Lihat" pada kolom aksi untuk menampilkan surat</p>

            {{-- Form Pencarian --}}
            <form method="GET" action="{{ url('/arsip') }}" class="mb-4">
                <div class="row align-items-center">
                    <div class="col-md-2">
                        <label class="font-weight-bold">Cari Surat</label>
                    </div>
                    <div class="col-md-6">
                        <input type="text" name="search" class="form-control" placeholder="Masukkan kata kunci..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary btn-block">Cari</button>
                    </div>
                </div>
            </form>

            {{-- Tabel Data Arsip --}}
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nomor Surat</th>
                            <th>Kategori</th>
                            <th>Judul</th>
                            <th>Waktu Unggah</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- Contoh data dummy --}}
                        <tr>
                            <td>1</td>
                            <td>001/IX/2025</td>
                            <td>Undangan</td>
                            <td>Undangan Rapat Bulanan</td>
                            <td>2025-09-06 10:30</td>
                            <td>
                                <a href="#" class="btn btn-danger btn-sm">Hapus</a>
                                <a href="#" class="btn btn-warning btn-sm">Unduh</a>
                                <a href="#" class="btn btn-info btn-sm">Lihat</a>
                            </td>
                        </tr>
                        {{-- Ulangi untuk data berikutnya --}}
                    </tbody>
                </table>
            </div>
        </div>

        <div class="section-footer">
            <a href="{{ url('/unggah') }}" class="btn btn-primary">Arsipkan Surat..</a>
        </div>
    </section>
@endsection