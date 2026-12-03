<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use App\Models\Message;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        $hasOrders = Schema::hasTable('orders');

        $stats = [
            'produk'  => Product::count(),
            'artikel' => Article::count(),
            'galeri'  => Gallery::count(),
            'pesan'   => Message::where('dibaca', false)->count(),
            'profil'  => CompanyProfile::count(),
            'pesanan' => $hasOrders ? Order::where('status', 'baru')->count() : 0,
        ];

        $totalStok  = (int) Product::sum('stok');
        $nilaiStok  = (float) Product::selectRaw('COALESCE(SUM(harga * stok), 0) as total')->value('total');
        $stokMenipis = Product::where('stok', '<=', 30)->orderBy('stok')->take(5)->get();
        $artikelTerbaru = Article::latest()->take(5)->get();
        $pesanTerbaru = Message::latest()->take(5)->get();
        $pesananTerbaru = $hasOrders ? Order::latest()->take(5)->get() : collect();

        return view('admin.dashboard', compact(
            'stats', 'totalStok', 'nilaiStok', 'stokMenipis', 'artikelTerbaru', 'pesanTerbaru', 'pesananTerbaru'
        ));
    }
}
