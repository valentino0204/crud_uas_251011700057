<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KriyaNusantara — Katalog Produk Kerajinan Tangan</title>
    
    <!-- Bootstrap 5 & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    
    <!-- Google Fonts: Playfair Display (Elegan) & Plus Jakarta Sans (Modern) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-craft: #8B4513;      /* Cokelat Kayu Hangat */
            --primary-dark: #5C2D0C;
            --accent-gold: #D4A373;        /* Krem Emas Rotan */
            --bg-cream: #FAF7F2;           /* Latar Belakang Lembut */
            --text-dark: #2C2520;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-cream);
            color: var(--text-dark);
        }

        h1, h2, h3, .brand-font {
            font-family: 'Playfair Display', serif;
        }

        /* Navbar Glassmorphism */
        .navbar-craft {
            background-color: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(139, 69, 19, 0.12);
        }

        .navbar-brand {
            color: var(--primary-craft) !important;
            font-size: 1.5rem;
        }

        .btn-craft {
            background-color: var(--primary-craft);
            color: #fff;
            border: none;
            transition: all 0.25s ease;
        }

        .btn-craft:hover {
            background-color: var(--primary-dark);
            color: #fff;
            transform: translateY(-1px);
        }

        .btn-outline-craft {
            border: 1.5px solid var(--primary-craft);
            color: var(--primary-craft);
            font-weight: 600;
            transition: all 0.25s ease;
        }

        .btn-outline-craft:hover, .btn-outline-craft.active {
            background-color: var(--primary-craft);
            color: #fff;
        }

        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, #3E2723 0%, #6D4C41 55%, #8D6E63 100%);
            color: #fff;
            padding: 5rem 0 6rem;
            position: relative;
            overflow: hidden;
        }

        .hero-badge {
            background-color: rgba(212, 163, 115, 0.25);
            border: 1px solid rgba(212, 163, 115, 0.5);
            color: #FDEBD0;
            padding: 0.4rem 1rem;
            border-radius: 50px;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
        }

        /* Search Bar Floating */
        .search-wrapper {
            margin-top: -2.2rem;
            position: relative;
            z-index: 10;
        }

        .search-box {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 12px 30px rgba(44, 37, 32, 0.08);
            padding: 1.25rem;
            border: 1px solid rgba(139, 69, 19, 0.08);
        }

        /* Product Card */
        .craft-card {
            border: none;
            border-radius: 16px;
            overflow: hidden;
            background: #fff;
            box-shadow: 0 4px 18px rgba(44, 37, 32, 0.05);
            transition: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1);
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .craft-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 16px 32px rgba(139, 69, 19, 0.14);
        }

        .img-container {
            position: relative;
            height: 240px;
            overflow: hidden;
            background-color: #EFEBE9;
        }

        .img-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .craft-card:hover .img-container img {
            transform: scale(1.07);
        }

        .badge-bahan {
            position: absolute;
            top: 14px;
            left: 14px;
            background: rgba(255, 255, 255, 0.92);
            color: var(--primary-craft);
            font-weight: 600;
            font-size: 0.78rem;
            padding: 0.35rem 0.85rem;
            border-radius: 50px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        .price-tag {
            color: var(--primary-craft);
            font-weight: 700;
            font-size: 1.2rem;
        }

        .artisan-info {
            font-size: 0.88rem;
            color: #6C635D;
        }

        /* Footer */
        footer {
            background-color: #2C2520;
            color: #D7CCC8;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-craft sticky-top py-3">
        <div class="container">
            <a class="navbar-brand brand-font fw-bold d-flex align-items-center gap-2" href="{{ route('home') }}">
                <i class="bi bi-flower1"></i> KriyaNusantara
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-3">
                    <li class="nav-item">
                        <a class="nav-link fw-medium text-dark" href="#katalog">Katalog Produk</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-medium text-dark" href="#keunggulan">Keunggulan</a>
                    </li>
                    <li class="nav-item">
                        @auth
                            <a href="{{ route('produk.index') }}" class="btn btn-craft rounded-pill px-4">
                                <i class="bi bi-speedometer2 me-1"></i> Dashboard Admin
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-craft rounded-pill px-4">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Login Admin
                            </a>
                        @endauth
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section text-center">
        <div class="container">
            <span class="hero-badge d-inline-block mb-3">
                <i class="bi bi-stars me-1"></i> 100% Karya Pengrajin Lokal Indonesia
            </span>
            <h1 class="display-4 fw-bold mb-3">Keindahan Karya Tangan Autentik</h1>
            <p class="lead mx-auto mb-4 text-light opacity-75" style="max-width: 650px;">
                Temukan koleksi produk kerajinan tangan pilihan yang dibuat dengan ketelitian tinggi, bahan alami berkelanjutan, dan sentuhan seni khas Nusantara.
            </p>
            <div class="d-flex justify-content-center gap-3">
                <a href="#katalog" class="btn btn-light text-dark fw-semibold rounded-pill px-4 py-2">
                    Jelajahi Koleksi <i class="bi bi-arrow-down-short"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- Search & Filter Bar -->
    <div class="container search-wrapper">
        <div class="search-box">
            <div class="row g-3 align-items-center">
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-end-0 text-muted">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" id="searchInput" class="form-control border-start-0 ps-0" placeholder="Cari nama produk atau nama pengrajin...">
                    </div>
                </div>
                <div class="col-md-4">
                    <select id="filterBahan" class="form-select">
                        <option value="">Semua Jenis Bahan</option>
                        @foreach ($produks->pluck('bahan')->unique() as $bahan)
                            <option value="{{ strtolower($bahan) }}">{{ $bahan }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 text-md-end">
                    <span class="badge bg-light text-dark border py-2 px-3 w-100">
                        Total: <strong id="totalCount">{{ $produks->count() }}</strong> Produk
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Katalog Produk -->
    <section id="katalog" class="container py-5 mt-3">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <p class="text-uppercase fw-semibold small mb-1" style="color: var(--primary-craft); letter-spacing: 1px;">Koleksi Terbaru</p>
                <h2 class="fw-bold mb-0">Produk Kerajinan Tangan</h2>
            </div>
        </div>

        <div class="row g-4" id="productGrid">
            @forelse ($produks as $item)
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
                <div class="col-lg-4 col-md-6 product-item" 
                     data-name="{{ strtolower($item->nama_produk) }}" 
                     data-artisan="{{ strtolower($item->pengrajin) }}"
                     data-material="{{ strtolower($item->bahan) }}">
                    <div class="craft-card">
                        <div class="img-container">
                            <span class="badge-bahan">
                                <i class="bi bi-tag-fill me-1"></i> {{ $item->bahan }}
                            </span>
                            @if ($imgSrc)
                                <img src="{{ $imgSrc }}" alt="{{ $item->nama_produk }}">
                            @else
                                <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center text-muted">
                                    <i class="bi bi-image fs-1"></i>
                                    <small>Belum ada foto</small>
                                </div>
                            @endif
                        </div>

                        <div class="card-body p-4 d-flex flex-column">
                            <div class="artisan-info mb-1">
                                <i class="bi bi-person-check-fill me-1 text-success"></i> Pengrajin: <strong>{{ $item->pengrajin }}</strong>
                            </div>
                            <h5 class="fw-bold mb-3">{{ $item->nama_produk }}</h5>
                            
                            <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                <div>
                                    <small class="text-muted d-block" style="font-size: 0.75rem;">Harga Produk</small>
                                    <span class="price-tag">Rp {{ number_format($item->harga, 0, ',', '.') }}</span>
                                </div>
                                <button type="button" 
                                        class="btn btn-outline-craft btn-sm rounded-pill px-3 btn-detail"
                                        data-bs-toggle="modal" 
                                        data-bs-target="#detailModal"
                                        data-id="{{ $item->id_produk }}"
                                        data-nama="{{ $item->nama_produk }}"
                                        data-bahan="{{ $item->bahan }}"
                                        data-harga="Rp {{ number_format($item->harga, 0, ',', '.') }}"
                                        data-pengrajin="{{ $item->pengrajin }}"
                                        data-gambar="{{ $imgSrc }}">
                                    Detail <i class="bi bi-arrow-right"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="text-center py-5 bg-white rounded-4 shadow-sm">
                        <i class="bi bi-box-seam display-4 text-muted"></i>
                        <h5 class="mt-3 fw-bold">Belum Ada Produk Tersedia</h5>
                        <p class="text-muted">Silakan login sebagai admin untuk menambahkan data produk kerajinan tangan.</p>
                        <a href="{{ route('login') }}" class="btn btn-craft rounded-pill px-4">Login Admin</a>
                    </div>
                </div>
            @endforelse
        </div>

        <!-- Pesan Jika Pencarian Tidak Ditemukan -->
        <div id="noResult" class="text-center py-5 d-none">
            <i class="bi bi-search display-5 text-muted"></i>
            <h5 class="mt-3 fw-bold">Produk tidak ditemukan</h5>
            <p class="text-muted">Coba gunakan kata kunci atau pilihan bahan yang lain.</p>
        </div>
    </section>

    <!-- Keunggulan Section -->
    <section id="keunggulan" class="py-5 bg-white border-top">
        <div class="container">
            <div class="row g-4 text-center">
                <div class="col-md-4">
                    <div class="p-3">
                        <div class="fs-1 mb-2" style="color: var(--primary-craft);"><i class="bi bi-hand-thumbs-up"></i></div>
                        <h5 class="fw-bold">Buatan Tangan Asli</h5>
                        <p class="text-muted small mb-0">Setiap produk dikerjakan secara manual oleh pengrajin berpengalaman dengan detail presisi.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3">
                        <div class="fs-1 mb-2" style="color: var(--primary-craft);"><i class="bi bi-tree"></i></div>
                        <h5 class="fw-bold">Material Alami Pilihan</h5>
                        <p class="text-muted small mb-0">Menggunakan bahan baku berkualitas seperti kayu jati, rotan, bambu, tanah liat, dan serat alam.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3">
                        <div class="fs-1 mb-2" style="color: var(--primary-craft);"><i class="bi bi-award"></i></div>
                        <h5 class="fw-bold">Mendukung UMKM Lokal</h5>
                        <p class="text-muted small mb-0">Setiap karya berkontribusi langsung pada pelestarian budaya dan kesejahteraan pengrajin daerah.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-4 mt-auto">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
            <div class="brand-font fw-bold text-white">KriyaNusantara</div>
            <small>UAS Rekayasa Web — Sistem Informasi UNPAM | NIM 251011700057</small>
        </div>
    </footer>

    <!-- Modal Detail Produk -->
    <div class="modal fade" id="detailModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 overflow-hidden">
                <div class="modal-header border-0 pb-0">
                    <span class="badge bg-light text-dark border" id="modalId">ID #</span>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <img id="modalGambar" src="" alt="Produk" class="w-100 rounded-3 mb-3 d-none" style="height: 260px; object-fit: cover;">
                    <span class="badge mb-2" style="background-color: var(--primary-craft);" id="modalBahan">Bahan</span>
                    <h4 class="fw-bold mb-1" id="modalNama">Nama Produk</h4>
                    <p class="text-muted mb-3"><i class="bi bi-person-circle me-1"></i> Pengrajin: <strong id="modalPengrajin">-</strong></p>
                    <div class="p-3 rounded-3 bg-light d-flex justify-content-between align-items-center">
                        <span class="text-muted">Harga Satuan</span>
                        <span class="fs-4 fw-bold" style="color: var(--primary-craft);" id="modalHarga">Rp 0</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts: Bootstrap & jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function () {
            // Filter & Pencarian Real-Time
            function filterProducts() {
                let keyword = $('#searchInput').val().toLowerCase();
                let material = $('#filterBahan').val().toLowerCase();
                let visibleCount = 0;

                $('.product-item').each(function () {
                    let name = $(this).data('name');
                    let artisan = $(this).data('artisan');
                    let itemMaterial = $(this).data('material');

                    let matchKeyword = name.includes(keyword) || artisan.includes(keyword);
                    let matchMaterial = material === '' || itemMaterial === material;

                    if (matchKeyword && matchMaterial) {
                        $(this).show();
                        visibleCount++;
                    } else {
                        $(this).hide();
                    }
                });

                $('#totalCount').text(visibleCount);
                if (visibleCount === 0 && $('.product-item').length > 0) {
                    $('#noResult').removeClass('d-none');
                } else {
                    $('#noResult').addClass('d-none');
                }
            }

            $('#searchInput').on('keyup', filterProducts);
            $('#filterBahan').on('change', filterProducts);

            // Isi Modal Detail Produk
            $('.btn-detail').on('click', function () {
                $('#modalId').text('ID Produk: #' + $(this).data('id'));
                $('#modalNama').text($(this).data('nama'));
                $('#modalBahan').text('Bahan: ' + $(this).data('bahan'));
                $('#modalPengrajin').text($(this).data('pengrajin'));
                $('#modalHarga').text($(this).data('harga'));

                let imgUrl = $(this).attr('data-gambar');
                if (imgUrl) {
                    $('#modalGambar').attr('src', imgUrl).removeClass('d-none');
                } else {
                    $('#modalGambar').addClass('d-none');
                }
            });
        });
    </script>
</body>
</html>