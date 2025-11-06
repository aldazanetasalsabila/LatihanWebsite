<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pembelian Berhasil | CutieCosmo</title>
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
        }
        .navbar-brand {
            font-family: var(--font-logo);
            font-weight: 400;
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

        .success-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            background: #fff;
        }
        
        /* --- ANIMASI CENTANG "LUCU" --- */
        .success-icon {
            font-size: 5rem;
            color: #00C851; /* Hijau cerah */
            animation: bounceIn 1s ease-out;
        }
        @keyframes bounceIn {
            0% { transform: scale(0.5); opacity: 0; }
            50% { transform: scale(1.2); }
            80% { transform: scale(0.95); }
            100% { transform: scale(1); opacity: 1; }
        }
        
        .btn-back {
            background-color: var(--warna-pink-utama);
            border-color: var(--warna-pink-utama);
            color: white;
            border-radius: 30px;
            padding: 0.8rem 2.5rem;
            font-weight: 700;
        }
        .btn-back:hover {
            background-color: #ff1493;
            border-color: #ff1493;
            transform: scale(1.05);
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg bg-white shadow-sm py-3">
    <div class="container">
        <a class="navbar-brand" href="{{ route('produk') }}" style="color: var(--warna-pink-utama);">
            <i class="bi bi-heart-fill me-2"></i>CutieCosmo
        </a>
        <div class="d-flex">
            <a href="{{ route('logout') }}" class="btn btn-logout rounded-pill" style="background-color: #ddd; border-color: #ddd; color: #333; font-weight: 700; border-radius: 50px;">
                Logout <i class="bi bi-box-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</nav>

<div class="container mt-5 py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card success-card text-center p-5">
                <div class="card-body">
                    <i class="bi bi-check-circle-fill success-icon mb-4"></i>
                    <h1 class="display-5" style="font-weight: 700; color: var(--warna-teks);">Yeay! Berhasil!</h1>
                    <p class="lead text-muted mt-3">
                        Terima kasih banyak yaa udah belanja!
                    </p>
                    <p class="fs-5 mt-4">
                        Kamu telah berhasil membeli:
                        <br>
                        <strong style="color: var(--warna-pink-utama);">{{ $item['nama'] }}</strong>
                        
                        @if(!empty($selectedShade) && $selectedShade != '-')
                            <br>
                            <span class="fs-6 text-muted">Shade: <strong>{{ $selectedShade }}</strong></span>
                        @endif
                        
                    </p>
                    <hr class="my-4">
                    <a href="{{ route('produk') }}" class="btn btn-back btn-lg">
                        <i class="bi bi-arrow-left me-2"></i> Belanja Lagi!
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<footer class="text-center bg-white py-4 mt-5" style="border-top: 5px dashed var(--warna-pink-utama);">
    <p class="mb-0">&copy; 2025 CutieCosmo. Dibuat dengan <i class="bi bi-heart-fill text-danger"></i>.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>