<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Support\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $resolved = Cart::resolve();

        return view('pages.keranjang', [
            'items'    => $resolved['items'],
            'total'    => $resolved['total'],
            'adjusted' => $resolved['adjusted'],
        ]);
    }

    public function add(Request $request, Product $product)
    {
        $data = $request->validate([
            'qty' => ['nullable', 'integer', 'min:1'],
        ]);

        if ($product->stok <= 0) {
            return back()->with('error', "Stok {$product->nama_produk} sedang habis.");
        }

        $qty = (int) ($data['qty'] ?? 1);
        $currentQty = (int) (Cart::raw()[$product->id] ?? 0);
        $newQty = $currentQty + $qty;

        if ($newQty > $product->stok) {
            return back()->with('error', "Jumlah melebihi stok tersedia ({$product->stok} {$product->satuan}).");
        }

        Cart::put($product->id, $newQty);

        if ($request->boolean('buy_now')) {
            return redirect()->route('checkout.index')
                ->with('success', "{$product->nama_produk} ditambahkan ke keranjang. Silakan lengkapi data pembelian.");
        }

        return back()->with('success', "{$product->nama_produk} ({$qty} {$product->satuan}) ditambahkan ke keranjang.");
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'qty' => ['required', 'integer', 'min:0'],
        ]);

        $qty = (int) $data['qty'];

        if ($qty === 0) {
            Cart::remove($product->id);

            return redirect()->route('keranjang.index')
                ->with('success', "{$product->nama_produk} dihapus dari keranjang.");
        }

        if ($qty > $product->stok) {
            return redirect()->route('keranjang.index')
                ->with('error', "Stok {$product->nama_produk} hanya tersisa {$product->stok} {$product->satuan}.");
        }

        Cart::put($product->id, $qty);

        return redirect()->route('keranjang.index')
            ->with('success', "Jumlah {$product->nama_produk} diperbarui.");
    }

    public function remove(Product $product)
    {
        Cart::remove($product->id);

        return redirect()->route('keranjang.index')
            ->with('success', "{$product->nama_produk} dihapus dari keranjang.");
    }

    public function clear()
    {
        Cart::clear();

        return redirect()->route('keranjang.index')
            ->with('success', 'Keranjang belanja dikosongkan.');
    }
}
