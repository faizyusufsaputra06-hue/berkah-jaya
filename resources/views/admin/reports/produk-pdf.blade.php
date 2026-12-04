<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Produk - {{ $profil->nama_usaha }}</title>
    <style>
        body {
            font-family: Helvetica, Arial, sans-serif;
            font-size: 11px;
            color: #222222;
            margin: 20px;
        }
        .header-table {
            width: 100%;
            border-bottom: 2px solid #075333;
            padding-bottom: 10px;
            margin-bottom: 16px;
        }
        .header-table td {
            vertical-align: middle;
        }
        .logo {
            width: 56px;
            height: 56px;
        }
        .shop-name {
            font-size: 16px;
            font-weight: bold;
            color: #075333;
            margin: 0 0 2px;
        }
        .shop-meta {
            font-size: 10px;
            color: #555555;
            margin: 0;
        }
        .report-title {
            font-size: 14px;
            font-weight: bold;
            margin: 0 0 4px;
            color: #003d29;
        }
        .report-info {
            font-size: 10px;
            color: #555555;
            margin: 0 0 14px;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }
        .data-table th,
        .data-table td {
            border: 1px solid #cccccc;
            padding: 6px 8px;
        }
        .data-table th {
            background-color: #075333;
            color: #ffffff;
            text-align: left;
            font-size: 10px;
        }
        .data-table tr:nth-child(even) td {
            background-color: #f8faf8;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .total-row td {
            background-color: #edf5e9 !important;
            font-weight: bold;
        }
        .summary-box {
            font-size: 10px;
            color: #444444;
        }
    </style>
</head>
<body>
    <table class="header-table">
        <tr>
            @if ($logo)
                <td style="width: 68px;">
                    <img src="{{ $logo }}" alt="Logo" class="logo">
                </td>
            @endif
            <td>
                <p class="shop-name">{{ $profil->nama_usaha }}</p>
                <p class="shop-meta">{{ $profil->alamat }} | Telp: {{ $profil->telepon }} | Email: {{ $profil->email }}</p>
            </td>
        </tr>
    </table>

    <p class="report-title">LAPORAN DATA PRODUK</p>
    <p class="report-info">
        Kategori: {{ $kategori !== '' ? $kategori : 'Semua Kategori' }} &nbsp;|&nbsp;
        Dicetak: {{ $tanggal }}
    </p>

    <table class="data-table">
        <thead>
            <tr>
                <th class="text-center" style="width: 28px;">No</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th class="text-right">Harga</th>
                <th class="text-right">Stok</th>
                <th>Satuan</th>
                <th class="text-right">Nilai Persediaan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($products as $i => $product)
                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td>{{ $product->nama_produk }}</td>
                    <td>{{ $product->kategori }}</td>
                    <td class="text-right">Rp {{ number_format($product->harga, 0, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($product->stok, 0, ',', '.') }}</td>
                    <td>{{ $product->satuan }}</td>
                    <td class="text-right">Rp {{ number_format($product->harga * $product->stok, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Tidak ada data produk.</td>
                </tr>
            @endforelse
            @if ($products->isNotEmpty())
                <tr class="total-row">
                    <td colspan="4" class="text-right">Total ({{ $totalItem }} produk)</td>
                    <td class="text-right">{{ number_format($totalStok, 0, ',', '.') }}</td>
                    <td></td>
                    <td class="text-right">Rp {{ number_format($totalNilai, 0, ',', '.') }}</td>
                </tr>
            @endif
        </tbody>
    </table>

    <p class="summary-box">
        Ringkasan: {{ $totalItem }} jenis produk, total {{ number_format($totalStok, 0, ',', '.') }} unit stok,
        total estimasi nilai persediaan Rp {{ number_format($totalNilai, 0, ',', '.') }}.
    </p>
</body>
</html>
