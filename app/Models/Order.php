<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Order extends Model
{
    public const STATUSES = [
        'baru'       => 'Pesanan Baru',
        'diproses'   => 'Sedang Diproses',
        'selesai'    => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ];

    public const PICKUP_METHODS = [
        'ambil_di_toko' => 'Ambil di Toko',
        'antar'         => 'Diantar ke Alamat',
    ];

    public const PAYMENT_METHODS = [
        'tunai'    => 'Tunai (COD / Bayar di Toko)',
        'transfer' => 'Transfer Bank',
        'qris'     => 'QRIS',
    ];

    protected $fillable = [
        'kode_pesanan',
        'nama_pembeli',
        'telepon',
        'alamat',
        'metode_pengambilan',
        'metode_pembayaran',
        'catatan',
        'total_harga',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'total_harga' => 'decimal:2',
        ];
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public static function generateCode(): string
    {
        do {
            $code = 'BJ-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));
        } while (static::where('kode_pesanan', $code)->exists());

        return $code;
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }

    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            'baru'       => 'text-bg-primary',
            'diproses'   => 'text-bg-warning',
            'selesai'    => 'text-bg-success',
            'dibatalkan' => 'text-bg-danger',
            default      => 'text-bg-secondary',
        };
    }

    public function pickupLabel(): string
    {
        return self::PICKUP_METHODS[$this->metode_pengambilan] ?? $this->metode_pengambilan;
    }

    public function paymentLabel(): string
    {
        return self::PAYMENT_METHODS[$this->metode_pembayaran] ?? $this->metode_pembayaran;
    }
}
