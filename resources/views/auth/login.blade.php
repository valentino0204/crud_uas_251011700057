<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — KriyaNusantara</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #3E2723 0%, #6D4C41 55%, #8D6E63 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            background: #FAF7F2;
            border-radius: 18px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.25);
            width: 100%;
            max-width: 410px;
            padding: 2.25rem;
        }
        .brand-title {
            font-family: 'Playfair Display', serif;
            color: #8B4513;
        }
        .btn-craft {
            background-color: #8B4513;
            color: #fff;
            border: none;
        }
        .btn-craft:hover {
            background-color: #5C2D0C;
            color: #fff;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="text-center mb-4">
            <h3 class="brand-title fw-bold mb-1"><i class="bi bi-flower1"></i> KriyaNusantara</h3>
            <p class="text-muted small mb-0">Masuk ke Panel Pengelolaan Produk</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger py-2 small">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-medium">Username</label>
                <input type="text" name="username" class="form-control" value="{{ old('username') }}" placeholder="Masukkan username" required autofocus>
            </div>
            <div class="mb-4">
                <label class="form-label fw-medium">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
            </div>
            <button type="submit" class="btn btn-craft w-100 py-2 fw-semibold rounded-3">Login</button>
        </form>

        <div class="text-center mt-3">
            <a href="{{ route('home') }}" class="text-decoration-none small text-muted">&larr; Kembali ke Katalog Publik</a>
        </div>
        <p class="text-center text-muted small mt-3 mb-0">Rekayasa Web | SI UNPAM</p>
    </div>
</body>
</html>