<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * Aman dijalankan berulang: seeder memakai updateOrCreate / pengecekan data.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            ProductSeeder::class,
            CompanyProfileSeeder::class,
            ArticleSeeder::class,
            GallerySeeder::class,
        ]);
    }
}
