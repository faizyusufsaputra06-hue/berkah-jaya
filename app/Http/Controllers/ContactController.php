<?php

namespace App\Http\Controllers;

use App\Models\CompanyProfile;
use App\Models\Message;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        return view('pages.kontak');
    }

    /** Validasi (Laravel) -> simpan ke database -> tawarkan lanjut via WhatsApp. */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama'    => ['required', 'string', 'max:100'],
            'email'   => ['required', 'email', 'max:150'],
            'telepon' => ['required', 'string', 'max:30', 'regex:/^[0-9+\-\s()]+$/'],
            'subjek'  => ['required', 'in:Informasi Produk,Pertanyaan Harga,Ketersediaan Stok,Kritik dan Saran,Lainnya'],
            'pesan'   => ['required', 'string', 'min:10', 'max:2000'],
        ]);

        Message::create($data);

        $isi = "Halo Berkah Jaya, saya ingin menghubungi toko.\n\n"
            . "Nama: {$data['nama']}\n"
            . "Email: {$data['email']}\n"
            . "Nomor telepon: {$data['telepon']}\n"
            . "Subjek: {$data['subjek']}\n"
            . "Pesan: {$data['pesan']}";

        $waUrl = 'https://wa.me/' . CompanyProfile::current()->whatsapp . '?text=' . rawurlencode($isi);

        return redirect()->route('kontak')
            ->with('success', 'Pesan Anda berhasil dikirim. Terima kasih!')
            ->with('wa_url', $waUrl);
    }
}
