<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dimsum Enak</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #fffaf0 0%, #ffeaa7 50%, #fab1a0 100%);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* NAVBAR */
        .navbar {
            background: linear-gradient(135deg, #ff9ff3 0%, #ffd93d 50%, #ff6b9d 100%);
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 8px 32px rgba(255, 107, 155, 0.3);
            backdrop-filter: blur(10px);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .navbar h2 {
            margin: 0;
            color: #fff;
            font-weight: 700;
            font-size: 28px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
        }

        .btn-cart {
            background: linear-gradient(135deg, #ffe066 0%, #ffecd2 100%);
            padding: 12px 25px;
            border-radius: 50px;
            text-decoration: none;
            color: #333;
            font-weight: 600;
            font-size: 16px;
            box-shadow: 0 8px 25px rgba(255, 224, 102, 0.4);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-cart::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
            transition: left 0.5s;
        }

        .btn-cart:hover::before {
            left: 100%;
        }

        .btn-cart:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(255, 224, 102, 0.6);
        }

        /* HERO */
        .hero {
            text-align: center;
            padding: 100px 40px;
            background: linear-gradient(135deg,
                rgba(255, 159, 243, 0.9) 0%,
                rgba(255, 217, 61, 0.9) 50%,
                rgba(255, 107, 155, 0.9) 100%);
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.3) 0%, transparent 70%);
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(180deg); }
        }

        .hero h1 {
            font-size: 48px;
            background: linear-gradient(135deg, #fff 0%, #ffeaa7 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 700;
            margin-bottom: 20px;
            text-shadow: 0 4px 20px rgba(0,0,0,0.1);
            position: relative;
            z-index: 2;
        }

        .hero p {
            font-size: 20px;
            color: #fff;
            font-weight: 400;
            margin: 0;
            text-shadow: 0 2px 10px rgba(0,0,0,0.2);
            position: relative;
            z-index: 2;
        }

        /* PRODUK */
        .container {
            padding: 80px 40px;
            max-width: 1400px;
            margin: 0 auto;
        }

        .container h2 {
            text-align: center;
            font-size: 36px;
            background: linear-gradient(135deg, #ff6b9d 0%, #ffd93d 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 50px;
            font-weight: 700;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 30px;
        }

        .card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 25px;
            box-shadow: 0 20px 60px rgba(255, 107, 155, 0.2);
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            position: relative;
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #ff9ff3, #ffd93d, #ff6b9d);
        }

        .card:hover {
            transform: translateY(-15px) scale(1.02);
            box-shadow: 0 30px 80px rgba(255, 107, 155, 0.4);
        }

        .card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            transition: transform 0.4s ease;
        }

        .card:hover img {
            transform: scale(1.1);
        }

        .card-body {
            padding: 25px;
            position: relative;
        }

        .card-body h3 {
            color: #333;
            font-size: 22px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .price {
            color: #ff6b9d;
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 20px;
            text-shadow: 0 2px 4px rgba(255, 107, 155, 0.3);
        }

        .btn {
            display: block;
            margin-top: 15px;
            text-align: center;
            background: linear-gradient(135deg, #ffd93d 0%, #ff9ff3 100%);
            padding: 15px 25px;
            border-radius: 50px;
            text-decoration: none;
            color: #333;
            font-weight: 600;
            font-size: 16px;
            box-shadow: 0 10px 30px rgba(255, 217, 61, 0.4);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
            transition: left 0.5s;
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(255, 217, 61, 0.6);
            color: #333;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .navbar {
                padding: 15px 20px;
            }

            .navbar h2 {
                font-size: 24px;
            }

            .hero {
                padding: 60px 20px;
            }

            .hero h1 {
                font-size: 36px;
            }

            .hero p {
                font-size: 18px;
            }

            .container {
                padding: 50px 20px;
            }

            .grid {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
                gap: 20px;
            }
        }

        /* ANIMASI LOADING */
        @keyframes shimmer {
            0% { background-position: -200% 0; }
            100% { background-position: 200% 0; }
        }
    </style>
</head>
<body>

    <!-- NAVBAR -->
    <div class="navbar">
        <h2>🥟 DimsumKu</h2>
        <a href="/cek-pesanan" class="btn-cart">Cek Pesanan</a>
        <a href="/cart" class="btn-cart">🛒 Keranjang ({{ $cartCount ?? 0 }})</a>
    </div>

    <!-- HERO -->
    <div class="hero">
        <h1>Dimsum Lezat, Harga Bersahabat 😋</h1>
        <p>Pesan sekarang, kami antar sampai rumah dalam 30 menit!</p>
    </div>

    <!-- PRODUK -->
    <div class="container">
        <h2>🍥 Menu Dimsum Pilihan</h2>

        <div class="grid">
            @foreach($products as $product)
                <div class="card">
                    <img src="{{ asset('storage/products/'.$product->image) }}"
                        alt="{{ $product->name }}">

                    <div class="card-body">
                        <h3>{{ $product->name }}</h3>
                        <p class="price">Rp {{ number_format($product->price) }}</p>
                        <p>Stok: {{ $product->stock }}</p>
                        @if($product->stock > 0)
                            <a href="{{ route('cart.add', $product->id) }}" class="btn">🛒 Beli</a>
                        @else
                            <span style="color:red;">Stok Habis</span>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>

</body>
</html>
