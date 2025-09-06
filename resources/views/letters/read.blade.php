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

                {{-- Detail Surat --}}
                <div class="mb-3">
                    <h6><strong>Nomor:</strong> 001/IX/2025</h6>
                    <h6><strong>Kategori:</strong> Undangan</h6>
                    <h6><strong>Judul:</strong> Undangan Rapat Bulanan</h6>
                    <h6><strong>Waktu Unggah:</strong> 2025-09-06 10:30</h6>
                </div>

                {{-- Preview PDF --}}
                <div class="mb-4">
                    <iframe src="{{ asset('storage/surat/example.pdf') }}" width="100%" height="500px" style="border:1px solid #ddd;"></iframe>
                </div>

                {{-- Tombol Aksi --}}
                <div class="text-left">
                    <a href="{{ url('/arsip') }}" class="btn btn-secondary">Kembali</a>
                    <a href="{{ asset('storage/surat/example.pdf') }}" class="btn btn-success" download>Unduh</a>
                    <a href="{{ url('/arsip/1/edit') }}" class="btn btn-primary">Edit / Ganti File</a>
                </div>

            </div>
        </div>
    </div>
</section>
@endsection
