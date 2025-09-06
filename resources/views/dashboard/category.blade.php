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
        
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form method="GET" action="{{ route('categories.index') }}" class="mb-4">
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

        <div class="table-responsive">
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>Id Kategori</th>
                        <th>Nama Kategori</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td>{{ $category->id }}</td>
                            <td>{{ $category->nama_kategori }}</td>
                            <td>{{ $category->judul }}</td>
                            <td>
                                <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-info btn-sm">Edit</a>
                                <button class="btn btn-danger btn-sm"
                                        data-toggle="modal"
                                        data-target="#confirmDeleteModal"
                                        data-url="{{ route('categories.destroy', $category->id) }}"
                                        data-name="{{ $category->nama_kategori }}">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">Tidak ada kategori ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="section-footer">
        <a href="{{ route('categories.create') }}" class="btn btn-primary">Tambah Kategori Baru...</a>
    </div>
</section>
@endsection
