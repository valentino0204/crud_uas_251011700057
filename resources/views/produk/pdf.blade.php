<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Produk Kerajinan Tangan</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        h2 { text-align: center; margin-bottom: 4px; }
        p { text-align: center; margin-top: 0; color: #555; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        img { width: 50px; height: 50px; object-fit: cover; }
    </style>
</head>
<body>
    <h2>LAPORAN DATA PRODUK KERAJINAN TANGAN</h2>
    <p>UAS Rekayasa Web - NIM 251011700057</p>

    <table>
        <thead>
            <tr>
                <th>ID Produk</th>
                <th>Gambar</th>
                <th>Nama Produk</th>
                <th>Bahan</th>
                <th>Harga</th>
                <th>Pengrajin</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($produks as $item)
                <tr>
                    <td>{{ $item->id_produk }}</td>
                    <td>
                        @if ($item->gambar && file_exists(public_path('storage/' . $item->gambar)))
                            <img src="{{ public_path('storage/' . $item->gambar) }}" alt="Gambar">
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ $item->nama_produk }}</td>
                    <td>{{ $item->bahan }}</td>
                    <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                    <td>{{ $item->pengrajin }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>