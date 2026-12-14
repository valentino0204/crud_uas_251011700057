<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Produk — KriyaNusantara</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #FAF7F2; }
        .navbar-admin { background-color: #3E2723; }
        .brand-font { font-family: 'Playfair Display', serif; }
        .btn-craft { background-color: #8B4513; color: #fff; border: none; }
        .btn-craft:hover { background-color: #5C2D0C; color: #fff; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark navbar-admin shadow-sm mb-4">
        <div class="container">
            <a class="navbar-brand brand-font fw-bold" href="{{ route('produk.index') }}">
                <i class="bi bi-flower1 me-1"></i> KriyaNusantara Admin
            </a>
            <div class="ms-auto d-flex gap-2">
                <a href="{{ route('home') }}" class="btn btn-outline-light btn-sm">Lihat Halaman Publik</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container mb-5">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center rounded-top-4">
                <h5 class="mb-0 fw-bold">Data Produk Kerajinan Tangan</h5>
                <div class="d-flex gap-2">
                    <a href="{{ route('produk.pdf') }}" class="btn btn-danger btn-sm">
                        <i class="bi bi-file-earmark-pdf me-1"></i> Export PDF
                    </a>
                    <a href="{{ route('produk.create') }}" class="btn btn-craft btn-sm">
                        <i class="bi bi-plus-lg me-1"></i> Tambah Data
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="tabelProduk" class="table table-bordered table-hover align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>ID Produk</th>
                                <th>Gambar</th>
                                <th>Nama Produk</th>
                                <th>Bahan</th>
                                <th>Harga</th>
                                <th>Pengrajin</th>
                                <th width="190">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($produks as $item)
                                @php
                                    $imgSrc = '';
                                    if ($item->gambar) {
                                        $imgSrc = str_starts_with($item->gambar, 'images/')
                                            ? asset($item->gambar)
                                            : asset('storage/' . $item->gambar);
                                    }
                                @endphp
                                <tr>
                                    <td>{{ $item->id_produk }}</td>
                                    <td>
                                        @if ($imgSrc)
                                            <img src="{{ $imgSrc }}" width="70" height="70" class="rounded object-fit-cover" alt="{{ $item->nama_produk }}">
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="fw-semibold">{{ $item->nama_produk }}</td>
                                    <td>{{ $item->bahan }}</td>
                                    <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                                    <td>{{ $item->pengrajin }}</td>
                                    <td>
                                        <a href="{{ route('produk.show', $item->id_produk) }}" class="btn btn-info btn-sm text-white">Detail</a>
                                        <a href="{{ route('produk.edit', $item->id_produk) }}" class="btn btn-warning btn-sm">Edit</a>
                                        <form action="{{ route('produk.destroy', $item->id_produk) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(document).ready(function () {
            $('#tabelProduk').DataTable();
        });
    </script>
</body>
</html>