<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Produk | CutieCosmo</title>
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

        .product-image-container {
            border-radius: 25px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            background: #fff;
            border: 5px solid #fff;
        }
        .product-image-container img {
            width: 100%;
            height: 500px;
            object-fit: cover;
            border-radius: 20px;
        }
        .product-title {
            font-family: var(--font-body);
            font-weight: 700;
            color: var(--warna-teks);
            font-size: 2.8rem;
        }
        .product-price {
            font-size: 2.2rem;
            font-weight: 700;
            color: var(--warna-pink-utama);
            margin-bottom: 1.5rem;
        }
        .product-description {
            font-size: 1.1rem;
            line-height: 1.8;
            color: var(--warna-teks);
        }
        .btn-add-cart, .btn-back {
            border-radius: 30px;
            padding: 0.8rem 2.5rem;
            font-weight: 700;
            transition: all 0.3s ease;
        }
        .btn-add-cart {
            background-color: var(--warna-pink-utama);
            border-color: var(--warna-pink-utama);
            color: white;
            box-shadow: 0 4px 15px rgba(255, 105, 180, 0.4);
        }
        /* --- ANIMASI TOMBOL "LUCU" --- */
        .btn-add-cart:hover {
            background-color: #ff1493;
            border-color: #ff1493;
            transform: scale(1.1);
        }
        .btn-back {
            background-color: #fff;
            border-color: #eee;
            color: #777;
        }
        .btn-back:hover {
            transform: scale(1.1);
            border-color: #ddd;
        }
        .form-select {
            border-radius: 12px;
            font-weight: 700;
            color: var(--warna-teks);
        }
        .form-select:focus {
            border-color: var(--warna-pink-utama);
            box-shadow: 0 0 0 0.25rem rgba(255, 105, 180, 0.3);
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
            <a href="{{ route('logout') }}" class="btn btn-logout rounded-pill">
                Logout <i class="bi bi-box-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</nav>

<div class="container mt-5 py-4">
    <div class="row align-items-center justify-content-center">
        <div class="col-lg-5 col-md-8 mb-4 mb-lg-0">
            <div class="product-image-container">
                <img src="{{ asset($detail['foto']) }}" alt="{{ $detail['nama'] }}">
            </div>
        </div>
        <div class="col-lg-6 col-md-8">
            <h1 class="product-title">{{ $detail['nama'] }}</h1>
            <p class="product-price">{{ $detail['harga'] }}</p>
            <p class="product-description">{{ $detail['deskripsi'] }}</p>
            
            <form action="{{ route('produk.sukses', $id) }}" method="GET">
                
                @if(!empty($detail['shades']) && count($detail['shades']) > 0)
                    <div class="mb-3">
                        <label for="shade" class="form-label fs-5"><strong><i class="bi bi-palette-fill me-2"></i>Pilih Shade:</strong></label>
                        
                        @if(count($detail['shades']) == 1)
                            @if($detail['shades'][0] == '-' || $detail['shades'][0] == 'Translucent' || $detail['shades'][0] == 'Black')
                                <input type="text" name="shade" class="form-control-plaintext fs-5 ps-0" value="{{ $detail['shades'][0] }}" readonly>
                            @else
                                <select name="shade" id="shade" class="form-select form-select-lg" required>
                                    <option value="{{ $detail['shades'][0] }}">{{ $detail['shades'][0] }}</option>
                                </select>
                            @endif
                        
                        @else
                            <select name="shade" id="shade" class="form-select form-select-lg" required>
                                <option value="" disabled selected>-- Pilih shade lucu-mu! --</option>
                                @foreach($detail['shades'] as $shade)
                                    <option value="{{ $shade }}">{{ $shade }}</option>
                                @endforeach
                            </select>
                        @endif
                    </div>
                @endif
                
                <div class="d-flex flex-column flex-md-row gap-3 mt-4">
                    <button type="submit" class="btn btn-add-cart">
                        <i class="bi bi-bag-heart-fill me-2"></i> Beli Sekarang!
                    </button>
                    
                    <a href="{{ route('produk') }}" class="btn btn-back">
                        <i class="bi bi-arrow-left me-2"></i> Kembali
                    </a>
                </div>
            </form>
            
        </div>
    </div>
</div>

<footer class="text-center bg-white py-4 mt-5" style="border-top: 5px dashed var(--warna-pink-utama);">
    <p class="mb-0">&copy; 2025 CutieCosmo. Dibuat dengan <i class="bi bi-heart-fill text-danger"></i>.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>