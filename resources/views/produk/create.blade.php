<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk — KriyaNusantara</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #FAF7F2; }
        .bg-craft { background-color: #8B4513; color: #fff; }
        .btn-craft { background-color: #8B4513; color: #fff; border: none; }
        .btn-craft:hover { background-color: #5C2D0C; color: #fff; }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-7">
                <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
                    <div class="card-header bg-craft py-3">
                        <h5 class="mb-0 fw-bold">Tambah Data Produk Kerajinan Tangan</h5>
                    </div>
                    <div class="card-body p-4">
                        <form action="{{ route('produk.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-medium">Gambar Produk</label>
                                <input type="file" name="gambar" class="form-control @error('gambar') is-invalid @enderror">
                                @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-medium">Nama Produk</label>
                                <input type="text" name="nama_produk" class="form-control @error('nama_produk') is-invalid @enderror" value="{{ old('nama_produk') }}" placeholder="Contoh: Vas Bunga Anyaman Rotan">
                                @error('nama_produk') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-medium">Bahan</label>
                                <input type="text" name="bahan" class="form-control @error('bahan') is-invalid @enderror" value="{{ old('bahan') }}" placeholder="Contoh: Rotan Kalimantan">
                                @error('bahan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-medium">Harga (Rp)</label>
                                <input type="number" name="harga" class="form-control @error('harga') is-invalid @enderror" value="{{ old('harga') }}" placeholder="Contoh: 150000">
                                @error('harga') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-medium">Pengrajin</label>
                                <input type="text" name="pengrajin" class="form-control @error('pengrajin') is-invalid @enderror" value="{{ old('pengrajin') }}" placeholder="Contoh: Sanggar Kriya Cirebon">
                                @error('pengrajin') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="{{ route('produk.index') }}" class="btn btn-secondary">Kembali</a>
                                <button type="submit" class="btn btn-craft px-4">Simpan Data</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>