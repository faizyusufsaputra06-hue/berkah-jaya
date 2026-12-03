<?php

namespace Database\Seeders;

use App\Models\Gallery;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    /**
     * Galeri awal memakai gambar yang ada di public/images/galeri.
     * Jika file gambar tidak ada, item dilewati agar tidak muncul gambar rusak.
     */
    public function run(): void
    {
        $items = [
            ['judul' => 'Tampak Depan Toko',   'deskripsi' => 'Tampilan depan Toko Sembako Berkah Jaya.',          'gambar' => 'tampak-depan.jpg'],
            ['judul' => 'Interior Toko',       'deskripsi' => 'Rak-rak berisi aneka kebutuhan pokok dan harian.',   'gambar' => 'interior-toko.jpg'],
            ['judul' => 'Pelayanan Ramah',     'deskripsi' => 'Melayani pelanggan dengan ramah setiap hari.',       'gambar' => 'pelayanan-ramah.jpg'],
        ];

        foreach ($items as $item) {
            if (! is_file(public_path('images/galeri/' . $item['gambar']))) {
                continue;
            }

            Gallery::updateOrCreate(['judul' => $item['judul']], $item);
        }
    }
}
