<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Akun admin awal.
     *   Email    : admin@berkahjaya.test
     *   Password : admin12345   (disimpan dalam bentuk HASH/bcrypt)
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@berkahjaya.test'],
            [
                'name'     => 'Admin Berkah Jaya',
                'password' => Hash::make('admin12345'),
            ]
        );
    }
}
