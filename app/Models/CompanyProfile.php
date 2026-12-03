<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class CompanyProfile extends Model
{
    protected $fillable = [
        'nama_usaha',
        'tagline',
        'deskripsi',
        'visi',
        'misi',
        'alamat',
        'telepon',
        'whatsapp',
        'email',
        'jam_buka',
        'maps_url',
    ];

    /** Data cadangan bila profil belum diisi / sudah dihapus dari admin. */
    public static function defaults(): array
    {
        return [
            'nama_usaha' => 'Toko Sembako Berkah Jaya',
            'tagline'    => 'Kebutuhan Harian Anda, Harga Bersahabat.',
            'deskripsi'  => "Toko Sembako Berkah Jaya menyediakan berbagai kebutuhan pokok sehari-hari, mulai dari beras, minyak goreng, gula, tepung, hingga kebutuhan rumah tangga lainnya.\n\nKami berkomitmen menghadirkan produk yang berkualitas, harga yang terjangkau, dan pelayanan yang ramah untuk membantu memenuhi kebutuhan harian keluarga Anda.",
            'visi'       => 'Menjadi toko sembako yang dipercaya pelanggan dalam memenuhi kebutuhan pokok sehari-hari.',
            'misi'       => 'Menyediakan kebutuhan pokok, memberikan informasi harga yang jelas, serta mengutamakan pelayanan yang ramah.',
            'alamat'     => 'Pekalongan, Jawa Tengah 51153',
            'telepon'    => '0813 3197 5107',
            'whatsapp'   => '6281331975107',
            'email'      => 'berkahjaya12345678@gmail.com',
            'jam_buka'   => '06.00–22.00',
            'maps_url'   => 'https://www.google.com/maps/place/TOKO+BERKAH+JAYA+dan+Konter+Raobecmen/@-6.8548676,109.6297122,15.48z/data=!4m6!3m5!1s0x2e7026398a826513:0x522017c49b9fe2a!8m2!3d-6.8624199!4d109.6298646!16s%2Fg%2F11f0whs7kr',
        ];
    }

    private static ?self $cache = null;

    /**
     * Profil aktif untuk website publik.
     * Jika tabel/baris belum ada, dipakai data cadangan agar website tidak error.
     */
    public static function current(): self
    {
        if (static::$cache) {
            return static::$cache;
        }

        $profile = null;

        try {
            if (Schema::hasTable('company_profiles')) {
                $profile = static::query()->first();
            }
        } catch (\Throwable $e) {
            $profile = null;
        }

        return static::$cache = $profile ?? new static(static::defaults());
    }

    public static function forgetCache(): void
    {
        static::$cache = null;
    }

    /** Pecah deskripsi menjadi paragraf. */
    public function paragraphs(): array
    {
        return array_values(array_filter(
            preg_split('/\R{2,}|\R/', (string) $this->deskripsi),
            fn ($p) => trim($p) !== ''
        ));
    }
}
