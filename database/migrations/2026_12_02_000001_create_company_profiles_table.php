<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('company_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('nama_usaha');
            $table->string('tagline')->nullable();
            $table->text('deskripsi');
            $table->text('visi');
            $table->text('misi');
            $table->string('alamat');
            $table->string('telepon', 30);
            $table->string('whatsapp', 20);
            $table->string('email');
            $table->string('jam_buka', 100);
            $table->text('maps_url')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('company_profiles');
    }
};
