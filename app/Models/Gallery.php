<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    protected $fillable = [
        'judul',
        'deskripsi',
        'gambar',
    ];

    public function getGambarUrlAttribute(): string
    {
        return asset('images/galeri/' . $this->gambar);
    }
}
