<?php

namespace App\Http\Controllers;

use App\Models\CompanyProfile;
use App\Models\Order;
use App\Models\Product;
use App\Support\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function index()
    {
        $resolved = Cart::resolve();

        if ($resolved['items'] === []) {
            return redirect()->route('produk')
                ->with('error', 'Keranjang belanja masih kosong. Pilih produk terlebih dahulu.');
        }

        return view('pages.checkout', [
            'items'          => $resolved['items'],
            'total'          => $resolved['total'],
            'pickupMethods'  => Order::PICKUP_METHODS,
            'paymentMethods' => Order::PAYMENT_METHODS,
        ]);
    }

    public function store(Request $request)
    {
        $raw = Cart::raw();

        if ($raw === []) {
            return redirect()->route('produk')
                ->with('error', 'Keranjang belanja masih kosong.');
        }

        $data = $request->validate([
            'nama_pembeli'       => ['required', 'string', 'max:120'],
            'telepon'            => ['required', 'string', 'max:30', 'regex:/^[0-9+\-\s()]+$/'],
            'metode_pengambilan' => ['required', 'in:ambil_di_toko,antar'],
            'alamat'             => ['required_if:metode_pengambilan,antar', 'nullable', 'string', 'max:500'],
            'metode_pembayaran'  => ['required', 'in:tunai,transfer,qris'],
            'catatan'            => ['nullable', 'string', 'max:500'],
        ]);

        $order = DB::transaction(function () use ($raw, $data) {
            $productIds = array_map('intval', array_keys($raw));
            $products = Product::whereIn('id', $productIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $lineItems = [];
            $total = 0.0;

            foreach ($raw as $productId => $qty) {
                $qty = (int) $qty;
                $product = $products->get((int) $productId);

                if (! $product || $qty <= 0) {
                    throw ValidationException::withMessages([
                        'cart' => 'Sebagian produk di keranjang sudah tidak tersedia.',
                    ]);
                }

                if ($product->stok < $qty) {
                    throw ValidationException::withMessages([
                        'cart' => "Stok {$product->nama_produk} tidak mencukupi (tersisa {$product->stok} {$product->satuan}).",
                    ]);
                }

                $subtotal = (float) $product->harga * $qty;
                $lineItems[] = [
                    'product'     => $product,
                    'product_id'  => $product->id,
                    'nama_produk' => $product->nama_produk,
                    'harga'       => $product->harga,
                    'qty'         => $qty,
                    'satuan'      => $product->satuan,
                    'subtotal'    => $subtotal,
                ];
                $total += $subtotal;
            }

            if ($lineItems === []) {
                throw ValidationException::withMessages([
                    'cart' => 'Keranjang belanja kosong.',
                ]);
            }

            $order = Order::create([
                'kode_pesanan'       => Order::generateCode(),
                'nama_pembeli'       => $data['nama_pembeli'],
                'telepon'            => $data['telepon'],
                'alamat'             => $data['metode_pengambilan'] === 'antar' ? ($data['alamat'] ?? null) : null,
                'metode_pengambilan' => $data['metode_pengambilan'],
                'metode_pembayaran'  => $data['metode_pembayaran'],
                'catatan'            => $data['catatan'] ?? null,
                'total_harga'        => $total,
                'status'             => 'baru',
            ]);

            foreach ($lineItems as $line) {
                $order->items()->create([
                    'product_id'  => $line['product_id'],
                    'nama_produk' => $line['nama_produk'],
                    'harga'       => $line['harga'],
                    'qty'         => $line['qty'],
                    'satuan'      => $line['satuan'],
                    'subtotal'    => $line['subtotal'],
                ]);

                $line['product']->decrement('stok', $line['qty']);
            }

            return $order;
        });

        Cart::clear();

        return redirect()->route('pesanan.show', $order->kode_pesanan)
            ->with('success', 'Pesanan Anda berhasil dibuat!');
    }

    public function show(string $kode)
    {
        $order = Order::with('items')->where('kode_pesanan', $kode)->firstOrFail();

        $rincian = $order->items->map(function ($item) {
            return "- {$item->nama_produk} ({$item->qty} {$item->satuan}) = Rp " . number_format($item->subtotal, 0, ',', '.');
        })->implode("\n");

        $pesanWa = "Halo Berkah Jaya, saya ingin konfirmasi pesanan:\n\n"
            . "Kode Pesanan: {$order->kode_pesanan}\n"
            . "Nama: {$order->nama_pembeli}\n"
            . "Telepon: {$order->telepon}\n"
            . "Pengambilan: {$order->pickupLabel()}\n"
            . ($order->alamat ? "Alamat: {$order->alamat}\n" : '')
            . "Pembayaran: {$order->paymentLabel()}\n"
            . ($order->catatan ? "Catatan: {$order->catatan}\n" : '')
            . "\nDaftar Belanja:\n{$rincian}\n\n"
            . 'Total: Rp ' . number_format($order->total_harga, 0, ',', '.');

        $waUrl = 'https://wa.me/' . CompanyProfile::current()->whatsapp . '?text=' . rawurlencode($pesanWa);

        return view('pages.pesanan', compact('order', 'waUrl'));
    }
}
