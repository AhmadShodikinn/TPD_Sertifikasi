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

        <form method="GET" action="{{ route('arsip.index') }}" class="mb-4">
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
                        <th>Nomor Surat</th>
                        <th>Kategori</th>
                        <th>Judul</th>
                        <th>Waktu Unggah</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($arsipSurats as $arsip)
                    <tr>
                        <td>{{ $arsip->nomor_surat }}</td>
                        <td>{{ $arsip->kategori->nama_kategori ?? 'Tidak Ada' }}</td>
                        <td>{{ $arsip->judul }}</td>
                        <td>{{ \Carbon\Carbon::parse($arsip->waktu_unggah)->format('Y-m-d H:i') }}</td>
                        <td>
                            <button class="btn btn-danger btn-sm"
                                        data-toggle="modal"
                                        data-target="#confirmDeleteModal"
                                        data-url="{{ route('arsip.destroy', $arsip->id) }}"
                                        data-name="{{ $arsip->judul }}">
                                    Hapus
                            </button>
                            <a href="{{ asset('storage/' . $arsip->file_path) }}" class="btn btn-warning btn-sm" target="_blank" download>Unduh</a>
                            <a href="{{ route('arsip.show', $arsip) }}" class="btn btn-info btn-sm">Lihat</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center">Data arsip surat tidak ditemukan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-center">
            {{ $arsipSurats->links() }}
        </div>
    </div>

    <div class="section-footer">
        <a href="{{ route('arsip.create') }}" class="btn btn-primary">Arsipkan Surat..</a>
    </div>
</section>
@endsection
