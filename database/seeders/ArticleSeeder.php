<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        if (Article::query()->exists()) {
            return;
        }

        $items = [
            [
                'judul'     => 'Selamat Datang di Website Toko Sembako Berkah Jaya',
                'ringkasan' => 'Kini kebutuhan harian keluarga Anda bisa dilihat lebih mudah lewat website resmi Berkah Jaya.',
                'isi'       => "Toko Sembako Berkah Jaya dengan bangga menghadirkan website resmi untuk memudahkan pelanggan mengenal toko kami.\n\nDi sini Anda dapat melihat daftar produk beserta harga dan ketersediaan stok, membaca kabar terbaru dari toko, serta menghubungi kami dengan mudah melalui WhatsApp maupun formulir kontak.\n\nTerima kasih telah menjadi bagian dari keluarga besar Berkah Jaya.",
            ],
            [
                'judul'     => 'Tips Menyimpan Beras agar Tetap Awet dan Bebas Kutu',
                'ringkasan' => 'Beberapa cara sederhana menjaga kualitas beras di rumah selama berbulan-bulan.',
                'isi'       => "Beras yang disimpan dengan benar dapat bertahan lama tanpa berkutu. Simpan beras di wadah tertutup rapat yang bersih dan kering, jauhkan dari tempat lembap, serta hindari menumpuk beras lama dengan beras baru.\n\nAnda juga dapat menaruh beberapa siung bawang putih kering atau daun salam di dalam wadah untuk membantu mengurangi kutu. Periksa kondisi beras secara berkala agar kualitasnya tetap terjaga.",
            ],
            [
                'judul'     => 'Jam Buka dan Layanan Pemesanan via WhatsApp',
                'ringkasan' => 'Berkah Jaya buka setiap hari dan siap melayani pertanyaan Anda lewat WhatsApp.',
                'isi'       => "Toko Sembako Berkah Jaya buka setiap hari, pukul 06.00–22.00. Anda dapat langsung berkunjung ke toko atau menghubungi kami melalui WhatsApp untuk menanyakan harga dan ketersediaan barang.\n\nKami berusaha melayani setiap pelanggan dengan ramah dan memberikan informasi harga yang jelas.",
            ],
        ];

        foreach ($items as $i => $item) {
            Article::updateOrCreate(
                ['slug' => Article::uniqueSlug($item['judul'])],
                $item + ['status' => 'published', 'published_at' => now()->subDays(count($items) - $i)]
            );
        }
    }
}
