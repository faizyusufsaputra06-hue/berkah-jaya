<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $kategori = trim((string) $request->query('kategori'));

        $products = Product::query()
            ->when($kategori !== '', fn ($query) => $query->where('kategori', $kategori))
            ->when($q !== '', fn ($query) => $query->where(function ($w) use ($q) {
                $w->where('nama_produk', 'like', "%{$q}%")
                  ->orWhere('kategori', 'like', "%{$q}%");
            }))
            ->orderBy('id', 'asc')
            ->paginate(8)
            ->withQueryString();

        $kategoris = Product::query()
            ->select('kategori')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        return view('pages.produk', compact('products', 'kategoris', 'q', 'kategori'));
    }

    public function show($id)
    {
        $product = Product::findOrFail($id);

        return view('pages.detail-produk', compact('product'));
    }
}
