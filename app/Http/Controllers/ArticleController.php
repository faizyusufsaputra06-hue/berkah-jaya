<?php

namespace App\Http\Controllers;

use App\Models\Article;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::published()->orderByDesc('published_at')->paginate(6);

        return view('pages.berita', compact('articles'));
    }

    public function show(string $slug)
    {
        $article = Article::published()->where('slug', $slug)->firstOrFail();
        $others = Article::published()->where('id', '!=', $article->id)
            ->orderByDesc('published_at')->take(3)->get();

        return view('pages.detail-berita', compact('article', 'others'));
    }
}
