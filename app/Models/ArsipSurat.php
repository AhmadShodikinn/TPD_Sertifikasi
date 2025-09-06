<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ArsipSurat extends Model
{
    use HasFactory;

    protected $fillable = [
        'nomor_surat',
        'kategori_id',
        'judul',
        'file_path',
        'waktu_unggah',
    ];

    public function kategori()
    {
        return $this->belongsTo(Category::class);
    }
}
