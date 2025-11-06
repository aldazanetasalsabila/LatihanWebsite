<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Beranda | CutieCosmo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@500;700&family=Pacifico&display=swap" rel="stylesheet">
    <style>
        :root {
            --warna-pink-utama: #FF69B4; /* Hot Pink */
            --warna-pink-muda: #FFF0F5; /* Lavender Blush */
            --warna-peach: #FFDAB9; /* Peach Puff */
            --warna-teks: #5d4037; /* Coklat tua */
            --font-logo: 'Pacifico', cursive;
            --font-body: 'Quicksand', sans-serif;
        }
        body {
            font-family: var(--font-body);
            background-color: var(--warna-pink-muda); /* Latar belakang pink super muda */
            color: var(--warna-teks);
        }
        .navbar-brand {
            font-family: var(--font-logo);
            font-weight: 400;
            font-size: 2.2rem;
            color: var(--warna-pink-utama) !important;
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
        
        .hero-section {
            background-image: linear-gradient(135deg, var(--warna-peach) 0%, var(--warna-pink-muda) 100%);
            padding: 8rem 0;
            text-align: center;
            border-bottom: 5px dashed #fff;
        }
        .hero-section h1 {
            font-family: var(--font-body);
            font-weight: 700;
            font-size: 3.5rem;
            color: var(--warna-teks);
            text-shadow: 1px 1px 2px #fff;
        }
        .hero-section .bi-stars {
            color: var(--warna-pink-utama);
            animation: sparkle 2s infinite linear;
        }
        
        /* --- ANIMASI BINTANG "LUCU" --- */
        @keyframes sparkle {
            0%, 100% { transform: scale(1) rotate(0deg); opacity: 1; }
            50% { transform: scale(1.3) rotate(45deg); opacity: 0.5; }
        }
        
        .btn-custom {
            background-color: var(--warna-pink-utama);
            border-color: var(--warna-pink-utama);
            color: #fff;
            padding: 0.8rem 2.5rem;
            border-radius: 50px; /* Sangat bulat */
            font-weight: 700;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(255, 105, 180, 0.4);
        }
        .btn-custom:hover {
            transform: scale(1.1); /* Efek "Bop" */
            box-shadow: 0 6px 20px rgba(255, 105, 180, 0.6);
        }
        footer {
            background-color: #fff;
            color: var(--warna-teks);
            padding: 2.5rem 0;
            margin-top: 3rem;
            border-top: 5px dashed var(--warna-pink-utama);
        }
        .btn-login-outline {
            border: 2px solid var(--warna-pink-utama);
            color: var(--warna-pink-utama);
            border-radius: 50px;
            font-weight: 700;
        }
        .btn-login-outline:hover {
            background-color: var(--warna-pink-utama);
            color: #fff;
            transform: scale(1.05);
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg bg-white shadow-sm py-3">
    <div class="container">
        <a class="navbar-brand" href="{{ route('beranda') }}">
            <i class="bi bi-heart-fill me-2"></i>CutieCosmo
        </a>
        <div class="d-flex">
            <a href="{{ route('login') }}" class="btn btn-login-outline">
                Login <i class="bi bi-person-circle ms-2"></i>
            </a>
        </div>
    </div>
</nav>

<div class="hero-section">
    <div class="container">
        <h1 class="display-4"><i class="bi bi-stars me-2"></i>Halo, Cantik!</h1>
        <p class="lead fs-4" style="font-weight: 500;">
            Temukan koleksi makeup lokal paling lucu di sini!
        </p>
        <a href="{{ route('login') }}" class="btn btn-custom btn-lg mt-4">
            Yuk, Belanja! <i class="bi bi-arrow-right ms-2"></i>
        </a>
    </div>
</div>

<footer class="text-center">
    <p class="mb-0">&copy; 2025 CutieCosmo. Dibuat dengan <i class="bi bi-heart-fill text-danger"></i>.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>