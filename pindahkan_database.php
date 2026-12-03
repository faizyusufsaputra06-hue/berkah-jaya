
<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';

$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

try {

    // Atur koneksi database
    config([
        'database.connections.mysql.database' => 'berkah_jaya',
        'database.connections.sqlite.database' => database_path('database.sqlite'),
    ]);

    DB::purge('mysql');
    DB::purge('sqlite');

    $tables = [
        'products',
        'articles',
        'galleries',
        'company_profiles',
        'messages',
        'orders',
        'order_items',
    ];

    // Pastikan seluruh tabel tujuan kosong
    foreach ($tables as $table) {
        if (DB::connection('mysql')->table($table)->exists()) {
            throw new RuntimeException(
                "Tabel $table tidak kosong. Pemindahan dibatalkan."
            );
        }
    }

    DB::connection('mysql')->transaction(function () use ($tables) {

        // Pindahkan data tabel utama
        foreach ($tables as $table) {

            $rows = DB::connection('sqlite')
                ->table($table)
                ->get()
                ->map(fn ($row) => (array) $row)
                ->all();

            if (!empty($rows)) {
                DB::connection('mysql')
                    ->table($table)
                    ->insert($rows);
            }

            echo "Berhasil memindahkan $table\n";
        }

        // Pindahkan user tanpa menimpa akun yang sudah ada
        $existingEmails = DB::connection('mysql')
            ->table('users')
            ->pluck('email')
            ->all();

        $users = DB::connection('sqlite')
            ->table('users')
            ->whereNotIn('email', $existingEmails)
            ->get()
            ->map(fn ($user) => (array) $user)
            ->all();

        foreach ($users as $user) {

            if (
                DB::connection('mysql')
                    ->table('users')
                    ->where('id', $user['id'])
                    ->exists()
            ) {
                throw new RuntimeException(
                    "ID user {$user['id']} sudah digunakan."
                );
            }
        }

        if (!empty($users)) {
            DB::connection('mysql')
                ->table('users')
                ->insert($users);
        }

        echo "Berhasil memindahkan users\n";
    });

    echo "\nPEMINDAHAN DATA BERHASIL!\n";

} catch (\Throwable $e) {

    echo "\nPEMINDAHAN GAGAL!\n";
    echo $e->getMessage() . "\n";
    exit(1);
}
