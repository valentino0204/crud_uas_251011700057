<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk — KriyaNusantara</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #FAF7F2; }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-7">
                <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
                    <div class="card-header bg-warning py-3">
                        <h5 class="mb-0 fw-bold">Edit Data Produk Kerajinan Tangan</h5>
                    </div>
                    <div class="card-body p-4">
                        <form action="{{ route('produk.update', $produk->id_produk) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            @php
                                $imgSrc = '';
                                if ($produk->gambar) {
                                    $imgSrc = str_starts_with($produk->gambar, 'images/')
                                        ? asset($produk->gambar)
                                        : asset('storage/' . $produk->gambar);
                                }
                            @endphp

                            <div class="mb-3">
                                <label class="form-label fw-medium">Gambar Produk (Kosongkan jika tidak diganti)</label>
                                @if ($imgSrc)
                                    <div class="mb-2">
                                        <img src="{{ $imgSrc }}" width="110" class="rounded shadow-sm" alt="{{ $produk->nama_produk }}">
                                    </div>
                                @endif
                                <input type="file" name="gambar" class="form-control @error('gambar') is-invalid @enderror">
                                @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-medium">Nama Produk</label>
                                <input type="text" name="nama_produk" class="form-control @error('nama_produk') is-invalid @enderror" value="{{ old('nama_produk', $produk->nama_produk) }}">
                                @error('nama_produk') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-medium">Bahan</label>
                                <input type="text" name="bahan" class="form-control @error('bahan') is-invalid @enderror" value="{{ old('bahan', $produk->bahan) }}">
                                @error('bahan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-medium">Harga (Rp)</label>
                                <input type="number" name="harga" class="form-control @error('harga') is-invalid @enderror" value="{{ old('harga', $produk->harga) }}">
                                @error('harga') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-medium">Pengrajin</label>
                                <input type="text" name="pengrajin" class="form-control @error('pengrajin') is-invalid @enderror" value="{{ old('pengrajin', $produk->pengrajin) }}">
                                @error('pengrajin') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="{{ route('produk.index') }}" class="btn btn-secondary">Kembali</a>
                                <button type="submit" class="btn btn-warning fw-semibold px-4">Update Data</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>