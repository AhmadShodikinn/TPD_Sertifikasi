<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['nama_kategori', 'judul'];

    public function arsipSurats()
    {
        return $this->hasMany(ArsipSurat::class);
    }
}
