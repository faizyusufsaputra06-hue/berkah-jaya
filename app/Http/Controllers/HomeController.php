<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('id', 'asc')
            ->take(4)
            ->get();

        $articles = Article::published()
            ->orderByDesc('published_at')
            ->take(3)
            ->get();

        return view('pages.home', compact('products', 'articles'));
    }
}
