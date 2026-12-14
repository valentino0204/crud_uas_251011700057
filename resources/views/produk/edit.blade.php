<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk — KriyaNusantara</title>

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
        .preview-img {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border: 1px solid rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-7">
                <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
                    <div class="card-header bg-warning py-3 px-4">
                        <h5 class="mb-0 fw-bold">
                            <i class="bi bi-pencil-square me-1"></i> Edit Data Produk Kerajinan Tangan
                        </h5>
                    </div>

                    <div class="card-body p-4">
                        <form action="{{ route('produk.update', $produk->id_produk) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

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

                            <div class="mb-3">
                                <label class="form-label fw-medium">Gambar Produk (Kosongkan jika tidak diganti)</label>
                                <div class="mb-2 {{ $imgSrc ? '' : 'd-none' }}" id="previewContainer">
                                    <img id="previewImage" src="{{ $imgSrc }}" class="rounded-3 shadow-sm preview-img" alt="{{ $produk->nama_produk }}">
                                </div>
                                <input type="file" name="gambar" id="gambarInput" accept="image/jpeg,image/png,image/jpg,image/webp" class="form-control @error('gambar') is-invalid @enderror">
                                <div class="form-text">Format: JPG, JPEG, PNG, atau WEBP (maksimal 1 MB).</div>
                                @error('gambar')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-medium">Nama Produk</label>
                                <input type="text" name="nama_produk" class="form-control @error('nama_produk') is-invalid @enderror" value="{{ old('nama_produk', $produk->nama_produk) }}" required>
                                @error('nama_produk')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-medium">Bahan</label>
                                <input type="text" name="bahan" class="form-control @error('bahan') is-invalid @enderror" value="{{ old('bahan', $produk->bahan) }}" required>
                                @error('bahan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-medium">Harga (Rp)</label>
                                <input type="number" name="harga" min="0" class="form-control @error('harga') is-invalid @enderror" value="{{ old('harga', $produk->harga) }}" required>
                                @error('harga')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-medium">Pengrajin</label>
                                <input type="text" name="pengrajin" class="form-control @error('pengrajin') is-invalid @enderror" value="{{ old('pengrajin', $produk->pengrajin) }}" required>
                                @error('pengrajin')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-between pt-2">
                                <a href="{{ route('produk.index') }}" class="btn btn-secondary px-4">
                                    <i class="bi bi-arrow-left me-1"></i> Kembali
                                </a>
                                <button type="submit" class="btn btn-warning fw-semibold px-4">
                                    <i class="bi bi-save me-1"></i> Update Data
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('gambarInput').addEventListener('change', function (event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    document.getElementById('previewImage').src = e.target.result;
                    document.getElementById('previewContainer').classList.remove('d-none');
                };
                reader.readAsDataURL(file);
            }
        });
    </script>
</body>
</html>