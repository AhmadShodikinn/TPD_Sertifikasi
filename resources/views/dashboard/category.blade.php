@extends('layouts.app')

@section('title', 'Kategori Surat')

@section('content')
    <section class="section">
        <div class="section-header">
        <h1>Kategori Surat</h1>
        </div>

        <div class="section-body">
            <h2 class="section-title">Berikut ini adalah kategori yang bisa digunakan untuk melabeli surat</h2>
            <p class="section-lead">Klik "Tambah" pada kolom aksi untuk menambahkan kategori baru</p>

            {{-- Form Pencarian --}}
            <form method="GET" action="{{ url('/arsip') }}" class="mb-4">
                <div class="row align-items-center">
                    <div class="col-md-2">
                        <label class="font-weight-bold">Cari Kategori</label>
                    </div>
                    <div class="col-md-6">
                        <input type="text" name="search" class="form-control" placeholder="Masukkan kata kunci..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary btn-block">Cari</button>
                    </div>
                </div>
            </form>

            {{-- Tabel Data Kategori --}}
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>Id kategori</th>
                            <th>Nama Kategori</th>
                            <th>Keterangan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>Undangan</td>
                            <td>Undangan Rapat Bulanan</td>
                            <td>
                                <a href="#" class="btn btn-danger btn-sm">Hapus</a>
                                <a href="#" class="btn btn-info btn-sm">Edit</a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="section-footer">
            <a href="{{ url('/') }}" class="btn btn-primary">Tambah Kategori Baru...</a>
        </div>
    </section>
@endsection