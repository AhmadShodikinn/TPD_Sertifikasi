@extends('layouts.app')

@section('title', 'About')

@section('content')
<section class="section">
    <div class="section-header">
        <h1>About</h1>
    </div>

    <div class="section-body">
        <div class="w-90">
            <div class="bg-white p-4 rounded shadow-sm d-flex align-items-center" style="gap: 20px;">

                {{-- Gambar Profil --}}
                <div>
                    <img src="{{ asset('assets/img/avatar/profile.jpg') }}" alt="Foto Profil" class="img-thumbnail" style="width: 300px; height: 300px; object-fit:fill;">
                </div>

                {{-- Informasi Pembuat --}}
                <div>
                    <h5 class="mb-3">Aplikasi ini dibuat oleh:</h5>
                    <p><strong>Nama:</strong> Ahmad Shodikin</p>
                    <p><strong>Prodi:</strong> Sistem Informasi Bisnis</p>
                    <p><strong>NIM:</strong> 2141762132</p>
                    <p><strong>Tanggal:</strong> 6 September 2025</p>
                </div>

            </div>
        </div>
    </div>
</section>
@endsection
