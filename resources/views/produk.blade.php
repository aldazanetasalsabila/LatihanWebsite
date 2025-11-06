<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Produk | CutieCosmo</title>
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

        .card-product {
            border: none;
            border-radius: 20px; /* Sudut bulat lucu */
            box-shadow: 0 8px 20px rgba(0,0,0,0.06);
            background: #fff;
            transition: all 0.3s ease;
        }
        .card-product:hover {
            transform: translateY(-8px); /* Efek "float" */
            box-shadow: 0 12px 30px rgba(255, 105, 180, 0.2);
        }
        .card-img-top {
            height: 250px;
            object-fit: cover;
            border-top-left-radius: 20px;
            border-top-right-radius: 20px;
        }
        .card-title {
            font-weight: 700;
            color: var(--warna-teks);
            font-size: 1.25rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .card-price {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--warna-pink-utama);
        }
        .btn-buy {
            background-color: var(--warna-pink-utama);
            border-color: var(--warna-pink-utama);
            border-radius: 50px;
            padding: 0.6rem 1.8rem;
            font-weight: 700;
            transition: all 0.3s ease;
        }
        .btn-buy:hover {
            background-color: #ff1493;
            border-color: #ff1493;
            transform: scale(1.1); /* Efek "Bop" */
        }
        .btn-logout {
            background-color: #ddd;
            border-color: #ddd;
            color: #333;
            font-weight: 700;
            border-radius: 50px;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg bg-white shadow-sm py-3">
    <div class="container">
        <a class="navbar-brand" href="{{ route('beranda') }}" style="color: var(--warna-pink-utama);">
            <i class="bi bi-heart-fill me-2"></i>CutieCosmo
        </a>
        <div class="d-flex">
            <a href="{{ route('logout') }}" class="btn btn-logout">
                Logout <i class="bi bi-box-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <h2 class="text-center mb-2" style="font-weight: 700; color: var(--warna-teks);">
        <i class="bi bi-stars" style="color: var(--warna-pink-utama);"></i>
        Produk Lokal Paling Hits!
        <i class="bi bi-stars" style="color: var(--warna-pink-utama);"></i>
    </h2>
    <p class="text-center text-muted mb-5 lead">Cek 20 produk favorit kami di bawah ini!</p>
    
    <div class="row">
        @foreach($produk as $item)
            <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                <div class="card card-product h-100">
                    <img src="{{ asset($item['foto']) }}" class="card-img-top" alt="{{ $item['nama'] }}">
                    <div class="card-body text-center d-flex flex-column">
                        <h5 class="card-title" title="{{ $item['nama'] }}">{{ $item['nama'] }}</h5>
                        <p class="card-text card-price mt-auto">{{ $item['harga'] }}</p>
                        <a href="{{ route('produk.detail', $item['id']) }}" class="btn btn-buy text-white mt-3">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

<footer class="text-center bg-white py-4 mt-5" style="border-top: 5px dashed var(--warna-pink-utama);">
    <p class="mb-0">&copy; 2025 CutieCosmo. Dibuat dengan <i class="bi bi-heart-fill text-danger"></i>.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>