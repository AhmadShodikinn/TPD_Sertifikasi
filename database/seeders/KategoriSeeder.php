<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('categories')->insert([
            [
                'nama_kategori' => 'Pengumuman',
                'judul' => 'Surat Pengumuman'
            ],
            [
                'nama_kategori' => 'Undangan',
                'judul' => 'Surat Undangan'
            ],
            [
                'nama_kategori' => 'Pemberitahuan',
                'judul' => 'Surat Pemberitahuan'
            ],
        ]);
    }
}
