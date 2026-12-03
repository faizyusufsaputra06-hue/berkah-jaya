<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Support\ImageUploader;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    private function rules(bool $imageRequired = false): array
    {
        return [
            'judul'     => ['required', 'string', 'max:200'],
            'ringkasan' => ['nullable', 'string', 'max:300'],
            'isi'       => ['required', 'string', 'min:20'],
            'status'    => ['required', 'in:published,draft'],
            'gambar'    => [$imageRequired ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));

        $articles = Article::query()
            ->when($q !== '', fn ($query) => $query->where('judul', 'like', "%{$q}%"))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.articles.index', compact('articles', 'q'));
    }

    public function create()
    {
        return view('admin.articles.form', ['article' => new Article(['status' => 'published'])]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        $data['slug'] = Article::uniqueSlug($data['judul']);
        $data['published_at'] = $data['status'] === 'published' ? now() : null;

        if ($request->hasFile('gambar')) {
            $data['gambar'] = ImageUploader::store($request->file('gambar'), 'artikel');
        }

        Article::create($data);

        return redirect()->route('admin.artikel.index')
            ->with('success', 'Artikel berhasil ditambahkan.');
    }

    public function edit(Article $artikel)
    {
        return view('admin.articles.form', ['article' => $artikel]);
    }

    public function update(Request $request, Article $artikel)
    {
        $data = $request->validate($this->rules());

        $data['slug'] = Article::uniqueSlug($data['judul'], $artikel->id);

        if ($data['status'] === 'published') {
            $data['published_at'] = $artikel->published_at ?? now();
        } else {
            $data['published_at'] = null;
        }

        if ($request->hasFile('gambar')) {
            ImageUploader::delete($artikel->gambar, 'artikel');
            $data['gambar'] = ImageUploader::store($request->file('gambar'), 'artikel');
        } else {
            unset($data['gambar']);
        }

        $artikel->update($data);

        return redirect()->route('admin.artikel.index')
            ->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Article $artikel)
    {
        ImageUploader::delete($artikel->gambar, 'artikel');
        $artikel->delete();

        return redirect()->route('admin.artikel.index')
            ->with('success', 'Artikel berhasil dihapus.');
    }
}
