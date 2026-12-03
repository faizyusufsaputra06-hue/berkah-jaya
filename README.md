 # Toko Sembako Berkah Jaya — Company Profile + Backend Admin (Laravel)

Pengembangan project Company Profile menjadi website dengan halaman administrator
(Tugas Project Sebelum UAS – Rekayasa Web).

## Fitur
- **Autentikasi manual** (Session + `Hash::check` + Middleware `admin`) — tanpa Breeze/UI/Jetstream/Fortify.
- **CRUD**: Produk, Artikel/Berita, Galeri, Profil Perusahaan (+ Pesan Masuk dari form kontak).
- **Pembelian User**: Keranjang belanja (Session), Checkout (pengurangan stok otomatis), halaman bukti pesanan + konfirmasi WhatsApp, serta pengelolaan status pesanan di admin (`/admin/pesanan`).
- **Upload gambar** (Produk, Artikel, Galeri) — validasi `image|mimes:jpg,jpeg,png,webp|max:2MB`.
- **Report PDF** data produk (DomPDF) dengan filter kategori.
- **Dashboard admin**: ringkasan jumlah data + menu pengelolaan (termasuk pengaturan **Akun Admin** di `/admin/akun` untuk ubah nama, email, dan password).
- **Validasi form Laravel** di semua form (login, CRUD, kontak), pesan Bahasa Indonesia.

## Akun admin
| Email | Password |
|---|---|
| `admin@berkahjaya.test` | `admin12345` |

Login di `/login`. Ganti password setelah dipakai di hosting publik.

## Instalasi (lokal)
Butuh PHP 8.3+, Composer, Node.js.

```bash
composer install
composer require dompdf/dompdf      # jika folder vendor/dompdf belum ada
npm install
npm run build
php artisan migrate --seed          # database SQLite bawaan (database/database.sqlite)
php artisan serve
```
Buka http://localhost:8000 — admin di http://localhost:8000/login

> Jika file `database/database.sqlite` belum ada: buat file kosong dengan nama itu, lalu jalankan `php artisan migrate --seed`.

### Memakai MySQL (XAMPP / phpMyAdmin)
1. Buat database `berkah_jaya` di phpMyAdmin.
2. Ubah `.env`: `DB_CONNECTION=mysql`, `DB_HOST=127.0.0.1`, `DB_PORT=3306`, `DB_DATABASE=berkah_jaya`, `DB_USERNAME=root`, `DB_PASSWORD=`
3. Pilih salah satu:
   - `php artisan migrate --seed`, **atau**
   - Import file `database/berkah_jaya.sql` lewat phpMyAdmin.

## Struktur penting
| Bagian | Lokasi |
|---|---|
| Route | `routes/web.php` |
| Login/Logout | `app/Http/Controllers/AuthController.php` + `resources/views/auth/login.blade.php` |
| Middleware admin | `app/Http/Middleware/AdminAuth.php` (alias `admin` di `bootstrap/app.php`) |
| Controller admin | `app/Http/Controllers/Admin/` |
| View admin | `resources/views/admin/` |
| Report PDF | `ReportController` + `resources/views/admin/reports/produk-pdf.blade.php` |
| Migration & Seeder | `database/migrations`, `database/seeders` |

Gambar upload disimpan di `public/images/produk/upload`, `public/images/artikel`, `public/images/galeri`.
