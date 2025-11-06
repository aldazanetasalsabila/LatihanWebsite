<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login | CutieCosmo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@500;700&family=Pacifico&display=swap" rel="stylesheet">
    <style>
        :root {
            --warna-pink-utama: #FF69B4;
            --warna-pink-muda: #FFF0F5;
            --warna-teks: #5d4037;
            --font-logo: 'Pacifico', cursive;
            --font-body: 'Quicksand', sans-serif;
        }
        body {
            font-family: var(--font-body);
            background-color: var(--warna-pink-muda);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .card {
            border-radius: 20px; /* Sudut bulat lucu */
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            overflow: hidden;
            border: 3px solid #fff;
            animation: fadeIn 0.8s ease-out;
        }
        .card-header {
            background-color: var(--warna-pink-utama);
            color: white;
            border-bottom: none;
            padding: 2rem 1.5rem;
            font-size: 1.8rem;
            font-weight: 700;
        }
        .form-control {
            border-radius: 12px;
            border: 1px solid #ddd;
            padding: 0.8rem 1rem;
        }
        .form-control:focus {
            border-color: var(--warna-pink-utama);
            box-shadow: 0 0 0 0.25rem rgba(255, 105, 180, 0.3);
        }
        .btn-login {
            background-color: var(--warna-pink-utama);
            border-color: var(--warna-pink-utama);
            border-radius: 12px;
            padding: 0.8rem 1.5rem;
            font-weight: 700;
            transition: all 0.3s ease;
        }
        .btn-login:hover {
            background-color: #ff1493; /* Darker Pink */
            transform: scale(1.05); /* Efek Bop */
        }
        .text-link {
            color: var(--warna-pink-utama);
            text-decoration: none;
            font-weight: 700;
        }
        .text-link:hover { color: #ff1493; }
        .navbar-brand {
            font-family: var(--font-logo);
            font-weight: 400;
            color: var(--warna-pink-utama);
        }
        
        /* --- ANIMASI HATI "LUCU" --- */
        .navbar-brand .bi-heart-fill {
            font-size: 1.5rem;
            animation: pulseHeart 1.5s infinite;
        }
        @keyframes pulseHeart {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.2); }
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">
            <div class="text-center mb-4">
                <a class="navbar-brand fs-2" href="{{ route('beranda') }}">
                    <i class="bi bi-heart-fill"></i> CutieCosmo
                </a>
            </div>
            <div class="card">
                <div class="card-header text-center">
                    <i class="bi bi-brightness-high-fill me-2"></i>Login Dulu Yuk!
                </div>
                <div class="card-body p-4">
                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif
                    <form action="{{ route('login.process') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label" for="username">Username</label>
                            <input type="text" name="username" id="username" class="form-control" placeholder="masukkan username" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label" for="password">Password</label>
                            <input type="password" name="password" id="password" class="form-control" placeholder="masukkan password" required>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-login btn-lg text-white">
                                <i class="bi bi-box-arrow-in-right me-2"></i>Login
                            </button>
                        </div>
                    </form>
                </div>
                <div class="card-footer text-center bg-light border-0 py-3">
                    <a href="{{ route('beranda') }}" class="text-link"><i class="bi bi-arrow-left"></i> Kembali ke Beranda</a>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>