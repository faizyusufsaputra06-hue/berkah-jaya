<?php

use App\Http\Controllers\Admin\AccountController as AdminAccountController;
use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\CompanyProfileController as AdminCompanyProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\MessageController as AdminMessageController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// Halaman Publik
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/produk', [ProductController::class, 'index'])->name('produk');
Route::get('/produk/{id}', [ProductController::class, 'show'])->name('produk.detail');
Route::get('/berita', [ArticleController::class, 'index'])->name('berita.index');
Route::get('/berita/{slug}', [ArticleController::class, 'show'])->name('berita.show');
Route::get('/galeri', [GalleryController::class, 'index'])->name('galeri');
Route::view('/tentang', 'pages.tentang')->name('tentang');
Route::get('/kontak', [ContactController::class, 'index'])->name('kontak');
Route::post('/kontak', [ContactController::class, 'store'])->name('kontak.store');

// Keranjang & Pembelian User
Route::get('/keranjang', [CartController::class, 'index'])->name('keranjang.index');
Route::post('/keranjang/tambah/{product}', [CartController::class, 'add'])->name('keranjang.add');
Route::patch('/keranjang/ubah/{product}', [CartController::class, 'update'])->name('keranjang.update');
Route::delete('/keranjang/hapus/{product}', [CartController::class, 'remove'])->name('keranjang.remove');
Route::delete('/keranjang/kosongkan', [CartController::class, 'clear'])->name('keranjang.clear');

Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/pesanan/{kode}', [CheckoutController::class, 'show'])->name('pesanan.show');

// Autentikasi Admin (Manual Session + Hash::check)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman Administrator (dilindungi middleware 'admin')
Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
    Route::get('/', fn () => redirect()->route('admin.dashboard'));
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('produk', AdminProductController::class)->except(['show']);
    Route::resource('artikel', AdminArticleController::class)->except(['show']);
    Route::resource('galeri', AdminGalleryController::class)->except(['show']);

    Route::get('/profil', [AdminCompanyProfileController::class, 'show'])->name('profil.show');
    Route::get('/profil/create', [AdminCompanyProfileController::class, 'create'])->name('profil.create');
    Route::post('/profil', [AdminCompanyProfileController::class, 'store'])->name('profil.store');
    Route::get('/profil/edit', [AdminCompanyProfileController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [AdminCompanyProfileController::class, 'update'])->name('profil.update');
    Route::delete('/profil', [AdminCompanyProfileController::class, 'destroy'])->name('profil.destroy');

    Route::resource('pesan', AdminMessageController::class)->only(['index', 'show', 'destroy']);

    Route::get('/pesanan', [AdminOrderController::class, 'index'])->name('pesanan.index');
    Route::get('/pesanan/{pesanan}', [AdminOrderController::class, 'show'])->name('pesanan.show');
    Route::patch('/pesanan/{pesanan}/status', [AdminOrderController::class, 'updateStatus'])->name('pesanan.status');
    Route::delete('/pesanan/{pesanan}', [AdminOrderController::class, 'destroy'])->name('pesanan.destroy');

    Route::get('/laporan/produk', [ReportController::class, 'produk'])->name('laporan.produk');
    Route::get('/laporan/produk/pdf', [ReportController::class, 'produkPdf'])->name('laporan.produk.pdf');

    Route::get('/akun', [AdminAccountController::class, 'edit'])->name('akun.edit');
    Route::put('/akun/profil', [AdminAccountController::class, 'updateProfile'])->name('akun.profile');
    Route::put('/akun/password', [AdminAccountController::class, 'updatePassword'])->name('akun.password');
});
