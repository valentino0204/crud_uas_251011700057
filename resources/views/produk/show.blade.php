<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Produk — KriyaNusantara</title>

    <!-- Bootstrap 5 & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #FAF7F2;
            color: #2C2520;
        }
        .bg-craft {
            background-color: #8B4513;
            color: #fff;
        }
        .detail-img {
            width: 100%;
            max-height: 300px;
            object-fit: cover;
            border: 1px solid rgba(0, 0, 0, 0.08);
        }
    </style>
</head>
<body>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
                    <div class="card-header bg-craft py-3 px-4">
                        <h5 class="mb-0 fw-bold">
                            <i class="bi bi-eye me-1"></i> Detail Produk Kerajinan Tangan
                        </h5>
                    </div>

                    <div class="card-body p-4">
                        @php
                            $imgSrc = '';
                            if ($produk->gambar) {
                                if (str_starts_with($produk->gambar, 'data:')) {
                                    $imgSrc = $produk->gambar;
                                } elseif (str_starts_with($produk->gambar, 'images/')) {
                                    $imgSrc = asset($produk->gambar);
                                } else {
                                    $imgSrc = asset('storage/' . $produk->gambar);
                                }
                            }
                        @endphp

                        @if ($imgSrc)
                            <img src="{{ $imgSrc }}" class="img-fluid rounded-3 mb-3 shadow-sm detail-img" alt="{{ $produk->nama_produk }}">
                        @else
                            <div class="rounded-3 mb-3 bg-light border d-flex flex-column align-items-center justify-content-center text-muted" style="height: 180px;">
                                <i class="bi bi-image fs-1"></i>
                                <small>Belum ada foto produk</small>
                            </div>
                        @endif

                        <table class="table table-bordered align-middle mb-4">
                            <tr>
                                <th width="150" class="bg-light">ID Produk</th>
                                <td>#{{ $produk->id_produk }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Nama Produk</th>
                                <td class="fw-semibold">{{ $produk->nama_produk }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Bahan</th>
                                <td>{{ $produk->bahan }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Harga</th>
                                <td class="fw-bold text-success">Rp {{ number_format($produk->harga, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Pengrajin</th>
                                <td>{{ $produk->pengrajin }}</td>
                            </tr>
                        </table>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('produk.index') }}" class="btn btn-secondary px-4">
                                <i class="bi bi-arrow-left me-1"></i> Kembali
                            </a>
                            <a href="{{ route('produk.edit', $produk->id_produk) }}" class="btn btn-warning fw-semibold px-4">
                                <i class="bi bi-pencil-square me-1"></i> Edit Produk
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>