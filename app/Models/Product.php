<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'nama_produk',
        'kategori',
        'harga',
        'stok',
        'satuan',
        'deskripsi',
        'gambar',
    ];

    public function getGambarUrlAttribute(): string
    {
        return asset('images/produk/' . $this->gambar);
    }
}
