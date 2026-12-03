<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Jangan menambah data ganda jika seeder dijalankan lebih dari sekali.
        if (DB::table('products')->exists()) {
            return;
        }

        $now = now();

        $products = [
            [
                'nama_produk' => 'Beras Premium',
                'kategori' => 'Beras',
                'harga' => 120000.00,
                'stok' => 50,
                'satuan' => 'kg',
                'deskripsi' => 'Beras premium berkualitas tinggi, cocok untuk konsumsi sehari-hari.',
                'gambar' => 'beras_premium.jpg',
            ],
            [
                'nama_produk' => 'Minyak Goreng',
                'kategori' => 'Minyak',
                'harga' => 15000.00,
                'stok' => 100,
                'satuan' => 'liter',
                'deskripsi' => 'Minyak goreng berkualitas tinggi, cocok untuk memasak berbagai hidangan.',
                'gambar' => 'minyak_goreng.jpg',
            ],
            [
                'nama_produk' => 'Gula Pasir',
                'kategori' => 'Gula',
                'harga' => 12000.00,
                'stok' => 80,
                'satuan' => 'kg',
                'deskripsi' => 'Gula pasir berkualitas tinggi, cocok untuk kebutuhan rumah tangga.',
                'gambar' => 'gula_pasir.jpg',
            ],
            [
                'nama_produk' => 'Tepung Terigu',
                'kategori' => 'Tepung',
                'harga' => 12000.00,
                'stok' => 40,
                'satuan' => 'kg',
                'deskripsi' => 'Tepung terigu untuk membuat kue dan aneka makanan.',
                'gambar' => 'tepung_terigu.jpg',
            ],
            [
                'nama_produk' => 'Telur Ayam',
                'kategori' => 'Telur',
                'harga' => 30000.00,
                'stok' => 25,
                'satuan' => 'kg',
                'deskripsi' => 'Telur ayam untuk kebutuhan memasak sehari-hari.',
                'gambar' => 'telur_ayam.jpg',
            ],
            [
                'nama_produk' => 'Mi Instan',
                'kategori' => 'Makanan',
                'harga' => 3500.00,
                'stok' => 100,
                'satuan' => 'bungkus',
                'deskripsi' => 'Mi instan praktis untuk makanan sehari-hari.',
                'gambar' => 'mi_instan.jpg',
            ],
            [
                'nama_produk' => 'Kopi Bubuk',
                'kategori' => 'Minuman',
                'harga' => 12000.00,
                'stok' => 30,
                'satuan' => 'bungkus',
                'deskripsi' => 'Kopi bubuk untuk minuman hangat.',
                'gambar' => 'kopi_bubuk.jpg',
            ],
            [
                'nama_produk' => 'Teh Celup',
                'kategori' => 'Minuman',
                'harga' => 8000.00,
                'stok' => 35,
                'satuan' => 'kotak',
                'deskripsi' => 'Teh celup untuk minuman sehari-hari.',
                'gambar' => 'teh_celup.jpg',
            ],
            [
                'nama_produk' => 'Sabun Mandi',
                'kategori' => 'Perawatan',
                'harga' => 5000.00,
                'stok' => 40,
                'satuan' => 'batang',
                'deskripsi' => 'Sabun mandi untuk menjaga kebersihan tubuh.',
                'gambar' => 'sabun_mandi.jpg',
            ],
            [
                'nama_produk' => 'Deterjen',
                'kategori' => 'Kebutuhan Rumah',
                'harga' => 10000.00,
                'stok' => 30,
                'satuan' => 'bungkus',
                'deskripsi' => 'Deterjen untuk mencuci pakaian.',
                'gambar' => 'deterjen.jpg',
            ],
        ];

        DB::table('products')->insert(array_map(
            fn (array $row) => $row + ['created_at' => $now, 'updated_at' => $now],
            $products
        ));
    }
}