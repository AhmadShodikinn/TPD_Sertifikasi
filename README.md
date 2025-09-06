# Aplikasi Arsip Surat - Proyek Uji Kompetensi BNSP

Merupakan proyek aplikasi web yang dibangun untuk memenuhi skenario tugas praktik demonstrasi pada Sertifikasi Kompetensi BNSP skema **"Pemrograman Software Komputer"**. Proyek ini dikembangkan menggunakan **Laravel 10** dengan database **MySQL**, dan antarmuka pengguna berbasis **Stisla (Bootstrap 4)**.

---

## 🎯 Tujuan

Membuat aplikasi berbasis web untuk membantu perangkat desa atau kelurahan dalam mengelola arsip surat resmi. Aplikasi ini memungkinkan pengguna untuk **mengunggah**, **mencari**, **melihat**, **mengunduh**, dan **menghapus** surat dalam format PDF.

---

## ✨ Fitur Aplikasi

### Manajemen Arsip Surat:
- Upload surat baru dalam format PDF.
- Menampilkan daftar surat yang telah diarsipkan.
- Pencarian surat berdasarkan **judul**, **nomor**, atau **kategori**.
- Preview surat langsung (via iframe).
- Unduh surat arsip.
- Edit dan hapus surat.

### Manajemen Kategori Surat:
- CRUD kategori surat (tambah, ubah, hapus).
- Validasi input kategori.
- Pencarian kategori.
- Digunakan sebagai label/tag untuk surat.

### Antarmuka Pengguna:
- UI responsif dengan template **Stisla** (Bootstrap 4).
- Modal konfirmasi hapus.
- Alert notifikasi.
- Pagination.

---

## ⚙️ Langkah-langkah Instalasi

### 1. Clone Proyek

```bash
git clone https://github.com/username/arsip-surat-app.git
cd arsip-surat-app
```

### 2. Install Dependency Backend & Frontend
```bash
composer install
npm install && npm run dev
```

### 3. Konfigurasi .env
Salin file .env dari .env.example:

cp .env.example .env


### 4.Kemudian ubah konfigurasi berikut sesuai koneksi database lokal Anda:
```bash
DB_DATABASE=nama_database_anda
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Generate Key dan Migrasi Database
```bash
php artisan key:generate
php artisan migrate
```

Jika sudah ada file .sql, import via phpMyAdmin atau terminal:

File: database/arsip_surat.sql

### 6. Jalankan Aplikasi
```bash
php artisan serve
```

Akses melalui: http://localhost:8000


---

## 📸Screenshot
![gambar 1 arsip surat](https://github.com/user-attachments/assets/a3795831-2e6b-4945-9eb4-f05d965c06f8)
![gambar 2 upload surat](https://github.com/user-attachments/assets/b32eb5d8-0513-49e3-8b8f-a5f55b9588fb)
![gambar 3 hapus surat](https://github.com/user-attachments/assets/da21c206-49ae-49d0-b67a-48de44f55371)
![gambar 4 lihat surat](https://github.com/user-attachments/assets/c8152968-0122-4ff2-ad6f-7b561ad35caa)
![gambar 5 kategori surat](https://github.com/user-attachments/assets/b9cdc808-4062-4223-9803-280efc98d34d)
![gambar 6 tambah surat](https://github.com/user-attachments/assets/4b3eff24-961a-4cc4-978b-15e24b0cded3)
![gambar 7 tentang ](https://github.com/user-attachments/assets/cbac6e6a-5af4-482d-a0b8-8f8f42557681)

## 🙋‍♂️Tentang Saya

Aplikasi Arsip Surat Digital ini disusun dan dikembangkan oleh:

**Nama:** Ahmad Shodikin  
**NIM:** 2141762132  
**Program Studi:** Sistem Informasi Bisnis  
**Politeknik Negeri Malang**  
**Tahun:** 2025

Aplikasi ini dibuat untuk memenuhi kebutuhan Uji Kompetensi Sertifikasi pada skema **Pemrograman Software Komputer**.

