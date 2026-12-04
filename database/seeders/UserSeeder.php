<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Akun admin awal.
     *   Email    : berkahjaya@admin.test
     *   Password : berkahjaya   (disimpan dalam bentuk HASH/bcrypt)
     */
    public function run(): void
    {
        if (User::query()->exists()) {
            return;
        }

        User::updateOrCreate(
            ['email' => 'berkahjaya@admin.test'],
            [
                'name'     => 'Admin Berkah Jaya',
                'password' => Hash::make('berkahjaya'),
            ]
        );
    }
}
