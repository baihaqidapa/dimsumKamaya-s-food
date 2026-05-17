<!DOCTYPE html>
<html>
<head>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 25%, #fecfef 75%, #ffecd2 100%);
            min-height: 100vh;
            font-family: 'Poppins', sans-serif;
            padding: 20px 0;
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background:
                radial-gradient(circle at 20% 80%, rgba(255, 154, 158, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(255, 236, 210, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 40% 40%, rgba(255, 107, 157, 0.2) 0%, transparent 50%);
            z-index: -1;
        }

        .cart-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            position: relative;
            z-index: 1;
        }

        .cart-header {
            text-align: center;
            margin-bottom: 50px;
            animation: slideDown 0.8s ease-out;
        }

        @keyframes slideDown {
            from { transform: translateY(-50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .cart-title {
            font-size: 42px;
            font-weight: 800;
            background: linear-gradient(135deg, #ff6b9d 0%, #ffa726 50%, #ff9a9e 100%);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 12px;
            text-shadow: 0 4px 20px rgba(255, 107, 157, 0.3);
        }

        .cart-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 107, 157, 0.2);
            color: #ff6b9d;
            padding: 8px 20px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 16px;
            border: 2px solid rgba(255, 107, 157, 0.4);
            backdrop-filter: blur(10px);
        }

        .cart-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(25px);
            border-radius: 28px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow:
                0 25px 60px rgba(255, 107, 157, 0.25),
                0 12px 35px rgba(255, 167, 38, 0.15);
            overflow: hidden;
            margin-bottom: 30px;
            animation: fadeInUp 0.6s ease-out;
        }

        @keyframes fadeInUp {
            from { transform: translateY(30px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .cart-table {
            width: 100%;
            border-collapse: collapse;
        }

        .cart-table th {
            background: linear-gradient(135deg, #ff6b9d, #ff8a80);
            color: white;
            padding: 24px 28px;
            font-weight: 600;
            font-size: 15px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .cart-table td {
            padding: 28px;
            vertical-align: middle;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
        }

        .cart-table tr {
            position: relative;
        }

        .cart-table tr::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background: linear-gradient(180deg, #ffa726, #ff6b9d);
            border-radius: 0 4px 4px 0;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .cart-table tr:hover::before {
            opacity: 1;
        }

        .cart-table tr:hover {
            transform: translateX(8px);
            background: linear-gradient(135deg, rgba(255, 167, 38, 0.08), rgba(255, 107, 157, 0.08));
        }

        .product-preview {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .product-image {
            width: 90px;
            height: 90px;
            border-radius: 20px;
            object-fit: cover;
            box-shadow: 0 12px 40px rgba(255, 107, 157, 0.3);
            border: 3px solid rgba(255, 255, 255, 0.8);
            transition: all 0.4s ease;
            position: relative;
        }

        .product-image::before {
            content: '';
            position: absolute;
            inset: -4px;
            background: linear-gradient(45deg, #ff6b9d, #ffa726);
            border-radius: 24px;
            z-index: -1;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .product-image:hover::before {
            opacity: 1;
        }

        .product-image:hover {
            transform: scale(1.1) rotate(3deg);
        }

        .product-info h4 {
            font-weight: 700;
            background: linear-gradient(135deg, #1f2937, #374151);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-size: 18px;
            margin-bottom: 6px;
        }

        .product-price-unit {
            color: #9ca3af;
            font-size: 14px;
            font-weight: 500;
        }

        .price-display {
            font-weight: 800;
            font-size: 20px;
            background: linear-gradient(135deg, #ffa726, #ff8a80);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .quantity-badge {
            background: linear-gradient(135deg, #fff3e0, #fef3c7);
            border: 2px solid #fbbf24;
            border-radius: 16px;
            padding: 16px 24px;
            font-weight: 700;
            color: #d97706;
            font-size: 18px;
            box-shadow: 0 8px 25px rgba(255, 167, 38, 0.3);
            text-align: center;
            min-width: 70px;
        }

        .item-total {
            font-weight: 800;
            font-size: 20px;
            background: linear-gradient(135deg, #ff6b9d, #ffa726);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .btn-delete {
            background: linear-gradient(135deg, #ff6b9d, #ff8a80);
            color: white;
            padding: 14px 24px;
            border-radius: 16px;
            text-decoration: none;
            font-weight: 600;
            font-size: 15px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 8px 30px rgba(255, 107, 157, 0.4);
            transition: all 0.4s ease;
            border: none;
        }

        .btn-delete:hover {
            transform: translateY(-4px) scale(1.05);
            box-shadow: 0 16px 45px rgba(255, 107, 157, 0.6);
        }

        .checkout-section {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(25px);
            border-radius: 28px;
            padding: 40px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow:
                0 25px 60px rgba(255, 167, 38, 0.25),
                0 12px 35px rgba(255, 107, 157, 0.15);
            margin-top: 30px;
            animation: fadeInUp 0.8s ease-out 0.2s both;
        }

        .total-breakdown {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
            background: rgba(255, 243, 224, 0.5);
            border-radius: 16px;
            border: 1px solid rgba(255, 167, 38, 0.3);
        }

        .total-label {
            font-weight: 600;
            color: #92400e;
            font-size: 16px;
        }

        .grand-total {
            grid-column: 1 / -1;
            background: linear-gradient(135deg, rgba(255, 107, 157, 0.15), rgba(255, 167, 38, 0.15));
            border-color: rgba(255, 107, 157, 0.4);
        }

        .grand-total .total-value {
            font-size: 36px;
            font-weight: 900;
            background: linear-gradient(135deg, #ff6b9d, #ffa726);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .btn-proceed {
            width: 100%;
            background: linear-gradient(135deg, #ff6b9d 0%, #ffa726 50%, #ff9a9e 100%);
            color: white;
            padding: 24px 40px;
            border: none;
            border-radius: 24px;
            font-size: 20px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 0 16px 50px rgba(255, 107, 157, 0.5);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .btn-proceed::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.6s;
        }

        .btn-proceed:hover::before {
            left: 100%;
        }

        .btn-proceed:hover {
            transform: translateY(-6px) scale(1.02);
            box-shadow: 0 25px 70px rgba(255, 107, 157, 0.7);
        }

        @media (max-width: 768px) {
            .product-preview {
                flex-direction: column;
                text-align: center;
                gap: 16px;
            }

            .product-image {
                width: 70px;
                height: 70px;
            }

            .cart-table td {
                padding: 20px 16px;
            }

            .total-breakdown {
                grid-template-columns: 1fr;
            }
        }

        .empty-cart {
            text-align: center;
            padding: 80px 40px;
            color: rgba(255, 107, 157, 0.7);
        }

        .empty-icon {
            font-size: 100px;
            margin-bottom: 20px;
            opacity: 0.6;
        }
    </style>
</head>
<body>

<div class="cart-container">
    <div class="cart-header">
        <h1 class="cart-title">🛒 Keranjang</h1>
        <div class="cart-badge">
            {{ count($items) }} {{ count($items) > 1 ? 'items' : 'item' }}
        </div>
    </div>

    @if(count($items) > 0)
    <div class="cart-card">
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Qty</th>
                    <th>Total</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @php $total = 0; @endphp
                @foreach($items as $item)
                <tr>
                    <td>
                        <div class="product-preview">
                            <img src="{{ asset('storage/products/'.$item->product->image) }}"
                                 alt="{{ $item->product->name }}"
                                 class="product-image"
                                 onerror="this.src='https://via.placeholder.com/90x90/ff6b9d/fff3e0?text=?'">
                            <div class="product-info">
                                <h4>{{ $item->product->name }}</h4>
                                <div class="product-price-unit">
                                    Rp {{ number_format($item->product->price) }}/unit
                                </div>
                            </div>
                        </div>
                    </td>
                    <td><div class="price-display">Rp {{ number_format($item->product->price) }}</div></td>
                    <td><div class="quantity-badge">{{ $item->quantity }}</div></td>
                    <td><div class="item-total">Rp {{ number_format($item->product->price * $item->quantity) }}</div></td>
                    <td>
                        <a href="/cart/remove/{{ $item->id }}" class="btn-delete">
                            🗑️ Hapus
                        </a>
                    </td>
                </tr>
                @php $total += $item->product->price * $item->quantity; @endphp
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="checkout-section">
        <div class="total-breakdown">
            <div class="total-row">
                <span class="total-label">Subtotal</span>
                <div>Rp {{ number_format($total) }}</div>
            </div>
            <div class="total-row">
                <span class="total-label">Ongkir</span>
                <div>Gratis ✨</div>
            </div>
            <div class="total-row grand-total">
                <span class="total-label">Total</span>
                <div class="total-value">Rp {{ number_format($total) }}</div>
            </div>
        </div>
        <a href="/checkout" class="btn-proceed">
            🚀 Checkout Sekarang
        </a>
    </div>
    @else
    <div class="cart-card empty-cart">
        <div class="empty-icon">🛒</div>
        <h2 style="font-size: 28px; font-weight: 700; margin-bottom: 16px; background: linear-gradient(135deg, #ff6b9d, #ffa726); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Keranjang Kosong</h2>
        <p style="font-size: 18px; color: rgba(255, 107, 157, 0.8);">Mulai belanja dan tambahkan produk favoritmu!</p>
    </div>
    @endif
</div>

</body>
</html>
