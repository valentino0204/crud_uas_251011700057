<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Produk Kerajinan Tangan</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
            color: #2C2520;
        }
        h2 {
            text-align: center;
            margin-bottom: 4px;
            color: #3E2723;
            letter-spacing: 0.5px;
        }
        .subtitle {
            text-align: center;
            margin-top: 0;
            margin-bottom: 16px;
            color: #555;
            font-size: 11px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #333;
            padding: 8px;
            text-align: left;
            vertical-align: middle;
        }
        th {
            background-color: #EFEBE9;
            color: #3E2723;
            font-weight: bold;
        }
        .text-center {
            text-align: center;
        }
        .product-img {
            width: 55px;
            height: 55px;
            object-fit: cover;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <h2>LAPORAN DATA PRODUK KERAJINAN TANGAN</h2>
    <p class="subtitle">KriyaNusantara — UAS Rekayasa Web (NIM 251011700057)</p>

    <table>
        <thead>
            <tr>
                <th width="70">ID Produk</th>
                <th width="70" class="text-center">Gambar</th>
                <th>Nama Produk</th>
                <th>Bahan</th>
                <th width="115">Harga</th>
                <th>Pengrajin</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($produks as $item)
                @php
                    $isBase64 = $item->gambar && str_starts_with($item->gambar, 'data:');
                    $pdfImgSrc = '';

                    if ($item->gambar) {
                        if ($isBase64) {
                            $pdfImgSrc = $item->gambar;
                        } elseif (str_starts_with($item->gambar, 'images/')) {
                            $localPath = public_path($item->gambar);
                            $pdfImgSrc = file_exists($localPath) ? $localPath : '';
                        } else {
                            $storagePath = public_path('storage/' . $item->gambar);
                            $pdfImgSrc = file_exists($storagePath) ? $storagePath : '';
                        }
                    }
                @endphp
                <tr>
                    <td>#{{ $item->id_produk }}</td>
                    <td class="text-center">
                        @if ($pdfImgSrc)
                            <img src="{{ $pdfImgSrc }}" class="product-img" alt="{{ $item->nama_produk }}">
                        @else
                            -
                        @endif
                    </td>
                    <td><strong>{{ $item->nama_produk }}</strong></td>
                    <td>{{ $item->bahan }}</td>
                    <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                    <td>{{ $item->pengrajin }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Belum ada data produk kerajinan tangan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>