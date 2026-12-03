<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Support\ImageUploader;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    private function rules(bool $imageRequired): array
    {
        return [
            'judul'     => ['required', 'string', 'max:150'],
            'deskripsi' => ['nullable', 'string', 'max:500'],
            'gambar'    => [$imageRequired ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function index()
    {
        $galleries = Gallery::latest()->paginate(12);

        return view('admin.galleries.index', compact('galleries'));
    }

    public function create()
    {
        return view('admin.galleries.form', ['gallery' => new Gallery()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(true));
        $data['gambar'] = ImageUploader::store($request->file('gambar'), 'galeri');

        Gallery::create($data);

        return redirect()->route('admin.galeri.index')
            ->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    public function edit(Gallery $galeri)
    {
        return view('admin.galleries.form', ['gallery' => $galeri]);
    }

    public function update(Request $request, Gallery $galeri)
    {
        $data = $request->validate($this->rules(false));

        if ($request->hasFile('gambar')) {
            ImageUploader::delete($galeri->gambar, 'galeri');
            $data['gambar'] = ImageUploader::store($request->file('gambar'), 'galeri');
        } else {
            unset($data['gambar']);
        }

        $galeri->update($data);

        return redirect()->route('admin.galeri.index')
            ->with('success', 'Foto galeri berhasil diperbarui.');
    }

    public function destroy(Gallery $galeri)
    {
        ImageUploader::delete($galeri->gambar, 'galeri');
        $galeri->delete();

        return redirect()->route('admin.galeri.index')
            ->with('success', 'Foto galeri berhasil dihapus.');
    }
}
