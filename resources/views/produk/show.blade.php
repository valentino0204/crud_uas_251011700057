<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Produk Kerajinan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">Detail Produk Kerajinan Tangan</h5>
                    </div>
                    <div class="card-body">
                        @if ($produk->gambar)
                            <img src="{{ asset('storage/' . $produk->gambar) }}" class="img-fluid rounded mb-3 w-100" style="max-height: 300px; object-fit: cover;" alt="{{ $produk->nama_produk }}">
                        @endif
                        <table class="table table-bordered">
                            <tr>
                                <th width="150">ID Produk</th>
                                <td>{{ $produk->id_produk }}</td>
                            </tr>
                            <tr>
                                <th>Nama Produk</th>
                                <td>{{ $produk->nama_produk }}</td>
                            </tr>
                            <tr>
                                <th>Bahan</th>
                                <td>{{ $produk->bahan }}</td>
                            </tr>
                            <tr>
                                <th>Harga</th>
                                <td>Rp {{ number_format($produk->harga, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <th>Pengrajin</th>
                                <td>{{ $produk->pengrajin }}</td>
                            </tr>
                        </table>
                        <a href="{{ route('produk.index') }}" class="btn btn-secondary">Kembali</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>