<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Produk — KriyaNusantara</title>

    <!-- Bootstrap 5, Icons & DataTables -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #FAF7F2;
            color: #2C2520;
        }
        .navbar-admin {
            background-color: #3E2723;
        }
        .brand-font {
            font-family: 'Playfair Display', serif;
        }
        .btn-craft {
            background-color: #8B4513;
            color: #fff;
            border: none;
            transition: all 0.2s ease;
        }
        .btn-craft:hover {
            background-color: #5C2D0C;
            color: #fff;
        }
        .table-thumb {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border: 1px solid rgba(0, 0, 0, 0.08);
        }
    </style>
</head>
<body>

    <!-- Navbar Admin -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-admin shadow-sm mb-4 py-3">
        <div class="container">
            <a class="navbar-brand brand-font fw-bold" href="{{ route('produk.index') }}">
                <i class="bi bi-flower1 me-1"></i> KriyaNusantara Admin
            </a>
            <div class="ms-auto d-flex align-items-center gap-2">
                <a href="{{ route('home') }}" class="btn btn-outline-light btn-sm">
                    <i class="bi bi-globe me-1"></i> Lihat Halaman Publik
                </a>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm">
                        <i class="bi bi-box-arrow-right me-1"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Konten Utama -->
    <div class="container mb-5">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm" role="alert">
                <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-white py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2 rounded-top-4 border-bottom">
                <h5 class="mb-0 fw-bold">Data Produk Kerajinan Tangan</h5>
                <div class="d-flex gap-2">
                    <a href="{{ route('produk.pdf') }}" class="btn btn-danger btn-sm px-3">
                        <i class="bi bi-file-earmark-pdf me-1"></i> Export PDF
                    </a>
                    <a href="{{ route('produk.create') }}" class="btn btn-craft btn-sm px-3">
                        <i class="bi bi-plus-lg me-1"></i> Tambah Data
                    </a>
                </div>
            </div>

            <div class="card-body p-4">
                <div class="table-responsive">
                    <table id="tabelProduk" class="table table-bordered table-hover align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th width="95">ID Produk</th>
                                <th width="90" class="text-center">Gambar</th>
                                <th>Nama Produk</th>
                                <th>Bahan</th>
                                <th width="145">Harga</th>
                                <th>Pengrajin</th>
                                <th width="195" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($produks as $item)
                                @php
                                    $imgSrc = '';
                                    if ($item->gambar) {
                                        if (str_starts_with($item->gambar, 'data:')) {
                                            $imgSrc = $item->gambar;
                                        } elseif (str_starts_with($item->gambar, 'images/')) {
                                            $imgSrc = asset($item->gambar);
                                        } else {
                                            $imgSrc = asset('storage/' . $item->gambar);
                                        }
                                    }
                                @endphp
                                <tr>
                                    <td>#{{ $item->id_produk }}</td>
                                    <td class="text-center">
                                        @if ($imgSrc)
                                            <img src="{{ $imgSrc }}" class="rounded table-thumb" alt="{{ $item->nama_produk }}">
                                        @else
                                            <span class="text-muted small">-</span>
                                        @endif
                                    </td>
                                    <td class="fw-semibold">{{ $item->nama_produk }}</td>
                                    <td>{{ $item->bahan }}</td>
                                    <td class="fw-medium">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                                    <td>{{ $item->pengrajin }}</td>
                                    <td class="text-center">
                                        <div class="d-inline-flex gap-1">
                                            <a href="{{ route('produk.show', $item->id_produk) }}" class="btn btn-info btn-sm text-white">
                                                Detail
                                            </a>
                                            <a href="{{ route('produk.edit', $item->id_produk) }}" class="btn btn-warning btn-sm">
                                                Edit
                                            </a>
                                            <form action="{{ route('produk.destroy', $item->id_produk) }}" method="POST" class="d-inline m-0" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(document).ready(function () {
            $('#tabelProduk').DataTable({
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ data",
                    info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ produk",
                    infoEmpty: "Tidak ada data tersedia",
                    zeroRecords: "Produk tidak ditemukan",
                    paginate: {
                        first: "Awal",
                        last: "Akhir",
                        next: "Berikutnya",
                        previous: "Sebelumnya"
                    }
                }
            });
        });
    </script>
</body>
</html>