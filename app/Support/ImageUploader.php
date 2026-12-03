<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

/**
 * Menyimpan & menghapus gambar upload di folder public/images/<folder>.
 * Disimpan langsung di folder public agar tidak perlu "storage:link"
 * (lebih aman untuk hosting seperti Wasmer).
 */
class ImageUploader
{
    public static function store(UploadedFile $file, string $folder, string $subfolder = ''): string
    {
        $dir = public_path('images/' . trim($folder . '/' . $subfolder, '/'));

        $name = now()->format('YmdHis') . '_' . Str::random(8) . '.' . strtolower($file->getClientOriginalExtension() ?: $file->extension());
        $file->move($dir, $name);

        return trim($subfolder . '/' . $name, '/');
    }

    /**
     * Hapus file. Jika $onlyPrefix diisi, hanya file dengan awalan itu yang dihapus
     * (dipakai agar gambar bawaan seeder tidak ikut terhapus).
     */
    public static function delete(?string $path, string $folder, ?string $onlyPrefix = null): void
    {
        if (! $path) {
            return;
        }

        if ($onlyPrefix !== null && ! str_starts_with($path, $onlyPrefix)) {
            return;
        }

        $full = public_path('images/' . $folder . '/' . $path);

        if (is_file($full)) {
            @unlink($full);
        }
    }
}
