@extends('layouts.app')

@section('title', 'Lihat Surat')

@section('content')
<section class="section">
    <div class="section-header">
        <h1>Arsip Surat / Lihat</h1>
    </div>

    <div class="section-body">
        <div class="w-90">
            <div class="bg-white p-4 rounded shadow-sm" style="padding-left: 10px; padding-right: 10px;">

                <div class="mb-3">
                    <h6><strong>Nomor:</strong> {{ $arsip->nomor_surat }}</h6>
                    <h6><strong>Kategori:</strong> {{ $arsip->kategori->nama_kategori ?? '-' }}</h6>
                    <h6><strong>Judul:</strong> {{ $arsip->judul }}</h6>
                    <h6><strong>Waktu Unggah:</strong> {{ $arsip->created_at->format('Y-m-d H:i') }}</h6>
                </div>

                <div class="mb-4">
                    @if ($arsip->file_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($arsip->file_path))
                        <iframe src="{{ asset('storage/' . $arsip->file_path) }}" width="100%" height="500px" style="border:1px solid #ddd;"></iframe>
                    @else
                        <p class="text-danger">File tidak ditemukan.</p>
                    @endif
                </div>

                <div class="text-left">
                    <a href="{{ route('arsip.index') }}" class="btn btn-secondary">Kembali</a>
                    @if ($arsip->file_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($arsip->file_path))
                        <a href="{{ asset('storage/' . $arsip->file_path) }}" class="btn btn-success" download>Unduh</a>
                    @endif
                    <a href="{{ route('arsip.edit', $arsip->id) }}" class="btn btn-primary">Edit / Ganti File</a>
                </div>

            </div>
        </div>
    </div>
</section>
@endsection
