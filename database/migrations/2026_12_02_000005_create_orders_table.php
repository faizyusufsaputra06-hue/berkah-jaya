<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pesanan', 30)->unique();
            $table->string('nama_pembeli', 120);
            $table->string('telepon', 30);
            $table->text('alamat')->nullable();
            $table->string('metode_pengambilan', 30); // ambil_di_toko | antar
            $table->string('metode_pembayaran', 30);  // tunai | transfer | qris
            $table->text('catatan')->nullable();
            $table->decimal('total_harga', 14, 2);
            $table->string('status', 30)->default('baru'); // baru | diproses | selesai | dibatalkan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
