<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Support\ImageUploader;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    private function rules(bool $imageRequired): array
    {
        return [
            'nama_produk' => ['required', 'string', 'max:150'],
            'kategori'    => ['required', 'string', 'max:100'],
            'harga'       => ['required', 'numeric', 'min:0', 'max:9999999999'],
            'stok'        => ['required', 'integer', 'min:0', 'max:1000000'],
            'satuan'      => ['required', 'string', 'max:50'],
            'deskripsi'   => ['required', 'string', 'max:2000'],
            'gambar'      => [$imageRequired ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));

        $products = Product::query()
            ->when($q !== '', fn ($query) => $query->where(function ($w) use ($q) {
                $w->where('nama_produk', 'like', "%{$q}%")
                  ->orWhere('kategori', 'like', "%{$q}%");
            }))
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.products.index', compact('products', 'q'));
    }

    public function create()
    {
        return view('admin.products.form', [
            'product'   => new Product(),
            'kategoris' => $this->kategoris(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(true));

        $data['gambar'] = ImageUploader::store($request->file('gambar'), 'produk', 'upload');

        Product::create($data);

        return redirect()->route('admin.produk.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $produk)
    {
        return view('admin.products.form', [
            'product'   => $produk,
            'kategoris' => $this->kategoris(),
        ]);
    }

    public function update(Request $request, Product $produk)
    {
        $data = $request->validate($this->rules(false));

        if ($request->hasFile('gambar')) {
            ImageUploader::delete($produk->gambar, 'produk', 'upload/');
            $data['gambar'] = ImageUploader::store($request->file('gambar'), 'produk', 'upload');
        } else {
            unset($data['gambar']);
        }

        $produk->update($data);

        return redirect()->route('admin.produk.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $produk)
    {
        // Hanya gambar hasil upload admin yang dihapus; gambar bawaan seeder dibiarkan.
        ImageUploader::delete($produk->gambar, 'produk', 'upload/');
        $produk->delete();

        return redirect()->route('admin.produk.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    private function kategoris()
    {
        return Product::query()->select('kategori')->distinct()->orderBy('kategori')->pluck('kategori');
    }
}
