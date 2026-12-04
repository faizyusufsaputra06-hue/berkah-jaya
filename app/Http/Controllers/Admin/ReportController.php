<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanyProfile;
use App\Models\Product;
use Illuminate\Http\Request;

/**
 * Laporan Data Produk: tampil di layar + export PDF (DomPDF).
 */
class ReportController extends Controller
{
    private function data(Request $request): array
    {
        $kategori = trim((string) $request->query('kategori'));

        $products = Product::query()
            ->select(['id', 'nama_produk', 'kategori', 'harga', 'stok', 'satuan'])
            ->when($kategori !== '', fn ($q) => $q->where('kategori', $kategori))
            ->orderBy('kategori')
            ->orderBy('nama_produk')
            ->get();

        return [
            'products'   => $products,
            'kategori'   => $kategori,
            'kategoris'  => Product::query()->select('kategori')->distinct()->orderBy('kategori')->pluck('kategori'),
            'totalItem'  => $products->count(),
            'totalStok'  => (int) $products->sum('stok'),
            'totalNilai' => (float) $products->sum(fn ($p) => $p->harga * $p->stok),
        ];
    }

    public function produk(Request $request)
    {
        return view('admin.reports.produk', $this->data($request));
    }

    public function produkPdf(Request $request)
    {
        if (! class_exists(\Dompdf\Dompdf::class)) {
            return redirect()->route('admin.laporan.produk', $request->query())
                ->with('error', 'Library DomPDF belum terpasang. Jalankan perintah: composer require dompdf/dompdf');
        }

        $html = view('admin.reports.produk-pdf', $this->data($request) + [
            'profil'  => CompanyProfile::current(),
            'tanggal' => now()->translatedFormat('d F Y, H:i'),
            'logo'    => $this->logoPath(),
        ])->render();

        $options = new \Dompdf\Options();
        // Gunakan PDF core font (Helvetica) tanpa font subsetting agar hemat memori di hosting WASM.
        $options->set('defaultFont', 'Helvetica');
        $options->set('isFontSubsettingEnabled', false);
        $options->set('isRemoteEnabled', false);
        $options->set('chroot', base_path());
        $options->set('tempDir', sys_get_temp_dir() ?: storage_path('app'));

        $dompdf = new \Dompdf\Dompdf($options);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $filename = 'laporan-produk-berkah-jaya-' . now()->format('Ymd-His') . '.pdf';

        // Tampilkan di browser (bisa langsung dicetak / diunduh dari viewer PDF).
        return response($dompdf->output(), 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $filename . '"',
        ]);
    }

    /**
     * Logo hanya dipakai di PHP 64-bit dengan GD aktif; pada runtime 32-bit (seperti Wasmer phpix)
     * decoding PNG per-piksel di DomPDF mudah memicu kehabisan memori.
     */
    private function logoPath(): ?string
    {
        if (PHP_INT_SIZE <= 4) {
            return null;
        }

        $path = public_path('images/logo_berkah-jaya.png');

        return (extension_loaded('gd') && is_file($path)) ? $path : null;
    }
}
