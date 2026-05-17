<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Detail Pesanan #{{ $order->order_code }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 50%, #a8edea 100%);
            min-height: 100vh;
            padding: 30px 20px;
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background:
                radial-gradient(circle at 20% 20%, rgba(255, 196, 61, 0.2) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(255, 107, 157, 0.2) 0%, transparent 50%);
            z-index: -1;
            animation: floatBg 20s ease-in-out infinite;
        }

        @keyframes floatBg {
            0%, 100% { transform: scale(1) rotate(0deg); opacity: 0.6; }
            50% { transform: scale(1.1) rotate(180deg); opacity: 0.8; }
        }

        .order-detail-wrapper {
            max-width: 1000px;
            margin: 0 auto;
            animation: fadeInUp 0.8s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* HEADER */
        .order-header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 25px;
            padding: 35px;
            margin-bottom: 35px;
            box-shadow: 0 25px 70px rgba(0,0,0,0.15);
            border: 1px solid rgba(255,255,255,0.3);
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .order-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #ff6b9d, #ffc43d, #ff9f43);
        }

        .order-status-badge {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 12px 25px;
            border-radius: 30px;
            font-weight: 700;
            font-size: 16px;
            margin-bottom: 25px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        .status-pending { background: rgba(255, 193, 7, 0.15); color: #ffc107; }
        .status-diproses { background: rgba(255, 196, 61, 0.15); color: #ffc43d; }
        .status-dikirim { background: rgba(116, 185, 255, 0.15); color: #74b9ff; }
        .status-selesai { background: rgba(0, 212, 170, 0.15); color: #00d4aa; }
        .status-dibatalkan { background: rgba(255, 71, 87, 0.15); color: #ff4757; }

        .order-code {
            font-size: 36px;
            font-weight: 900;
            background: linear-gradient(45deg, #ff6b9d, #ffc43d);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 20px;
            letter-spacing: -1px;
        }

        .customer-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-top: 30px;
        }

        .info-card {
            background: rgba(255, 255, 255, 0.7);
            padding: 25px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 10px 35px rgba(0,0,0,0.1);
            border: 1px solid rgba(255,255,255,0.4);
            transition: all 0.3s ease;
        }

        .info-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 50px rgba(255,107,157,0.15);
        }

        .info-icon {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 24px;
            color: white;
        }

        .info-user { background: linear-gradient(45deg, #ff6b9d, #ff9f43); }
        .info-phone { background: linear-gradient(45deg, #ffc43d, #ff9f43); }
        .info-payment { background: linear-gradient(45deg, #00d4aa, #00b894); }

        .info-label {
            font-size: 14px;
            color: #666;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
        }

        .info-value {
            font-size: 20px;
            font-weight: 700;
            color: #333;
            word-break: break-word;
        }

        /* PRODUCTS SECTION */
        .products-section {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 25px;
            padding: 35px;
            margin-bottom: 35px;
            box-shadow: 0 25px 70px rgba(0,0,0,0.15);
            border: 1px solid rgba(255,255,255,0.3);
        }

        .section-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 30px;
        }

        .section-header h3 {
            font-size: 26px;
            font-weight: 700;
            color: #333;
            margin: 0;
        }

        .section-header i {
            color: #ff9f43;
            font-size: 28px;
            background: rgba(255, 159, 67, 0.1);
            padding: 12px;
            border-radius: 16px;
        }

        .items-count {
            background: rgba(255, 107, 157, 0.15);
            color: #ff6b9d;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
        }

        .products-table {
            width: 100%;
            border-collapse: collapse;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            background: white;
        }

        .products-table th {
            background: linear-gradient(135deg, #ffc43d 0%, #ff9f43 100%);
            color: white;
            padding: 20px;
            font-weight: 600;
            font-size: 15px;
            text-align: left;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .products-table td {
            padding: 20px;
            border-bottom: 1px solid #f5f5f5;
        }

        .products-table tr:hover {
            background: rgba(255, 196, 61, 0.08);
        }

        .product-name {
            font-weight: 700;
            color: #333;
            font-size: 16px;
        }

        .category-tag {
            background: rgba(255, 107, 157, 0.15);
            color: #ff6b9d;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 500;
        }

        .qty-col, .price-col {
            text-align: right;
            font-weight: 600;
            color: #ff6b9d;
        }

        /* TOTAL */
        .total-section {
            background: linear-gradient(135deg, rgba(0,212,170,0.15) 0%, rgba(255,196,61,0.15) 100%);
            padding: 30px;
            border-radius: 25px;
            text-align: center;
            box-shadow: 0 20px 60px rgba(0,0,0,0.1);
            border: 2px solid rgba(0,212,170,0.2);
            margin-bottom: 35px;
        }

        .total-label {
            font-size: 20px;
            color: #666;
            font-weight: 600;
            margin-bottom: 15px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .total-price {
            font-size: 40px;
            font-weight: 900;
            background: linear-gradient(45deg, #00d4aa, #ff6b9d);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* PAYMENT PROOF */
        .payment-proof-section {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 25px;
            padding: 35px;
            box-shadow: 0 25px 70px rgba(0,0,0,0.15);
            border: 1px solid rgba(255,255,255,0.3);
        }

        .proof-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .proof-header h3 {
            font-size: 24px;
            font-weight: 700;
            color: #333;
            margin: 0;
        }

        .proof-header i {
            color: #ffc43d;
            font-size: 26px;
        }

        .proof-status {
            background: rgba(0, 212, 170, 0.15);
            color: #00d4aa;
            padding: 8px 20px;
            border-radius: 25px;
            font-weight: 600;
            font-size: 14px;
            display: inline-block;
        }

        .payment-proof {
            text-align: center;
            padding: 30px;
        }

        .proof-image {
            max-width: 350px;
            max-height: 350px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.2);
            transition: transform 0.3s ease;
            cursor: zoom-in;
        }

        .proof-image:hover {
            transform: scale(1.02);
        }

        .no-proof {
            text-align: center;
            padding: 60px 30px;
            color: #999;
        }

        .no-proof i {
            font-size: 64px;
            margin-bottom: 25px;
            opacity: 0.5;
        }

        .no-proof p {
            font-size: 18px;
            margin-bottom: 20px;
        }

        /* ACTION BUTTONS */
        .action-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 30px;
        }

        .btn {
            padding: 16px 35px;
            border-radius: 25px;
            font-weight: 700;
            font-size: 16px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 12px;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }

        .btn-primary {
            background: linear-gradient(45deg, #ff6b9d, #ffc43d);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(255,107,157,0.4);
        }

        .btn-secondary {
            background: rgba(255, 107, 157, 0.1);
            color: #ff6b9d;
            border: 2px solid rgba(255, 107, 157, 0.3);
        }

        .btn-secondary:hover {
            background: #ff6b9d;
            color: white;
            transform: translateY(-3px);
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .customer-info {
                grid-template-columns: 1fr;
            }

            .order-code {
                font-size: 28px;
            }

            .products-table th,
            .products-table td {
                padding: 15px 12px;
                font-size: 14px;
            }

            .total-price {
                font-size: 32px;
            }

            .action-buttons {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="order-detail-wrapper">
        <!-- ORDER HEADER -->
        <div class="order-header">
            <div class="order-status-badge status-{{ strtolower($order->status) }}">
                <i class="fas fa-circle"></i>
                {{ ucfirst($order->status) }}
            </div>
            <div class="order-code">#{{ $order->order_code }}</div>

            <div class="customer-info">
                <div class="info-card">
                    <div class="info-icon info-user">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="info-label">Pelanggan</div>
                    <div class="info-value">{{ $order->nama }}</div>
                </div>

                <div class="info-card">
                    <div class="info-icon info-phone">
                        <i class="fas fa-phone"></i>
                    </div>
                    <div class="info-label">Pembayaran</div>
                    <div class="info-value">{{ ucfirst($order->payment_status) }}</div>
                </div>
            </div>
        </div>

        <!-- PRODUCTS -->
        <div class="products-section">
            <div class="section-header">
                <i class="fas fa-boxes"></i>
                <h3>Daftar Produk</h3>
                <span class="items-count">({{ $order->items->count() }} item)</span>
            </div>

            <table class="products-table">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th class="qty-col">Qty</th>
                        <th class="price-col">Harga</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                    <tr>
                        <td class="product-name">{{ $item->product->name }}</td>
                        <td><span class="category-tag">{{ $item->product->category->name ?? '-' }}</span></td>
                        <td class="qty-col">{{ $item->quantity }}</td>
                        <td class="price-col">Rp {{ number_format($item->price) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- TOTAL -->
        <div class="total-section">
            <div class="total-label">Total Pembayaran</div>
            <div class="total-price">Rp {{ number_format($order->total_price) }}</div>
        </div>

        <!-- PAYMENT PROOF -->
        <div class="payment-proof-section">
            <div class="proof-header">
                <i class="fas fa-receipt"></i>
                <h3>Bukti Pembayaran</h3>
                <span class="proof-status">{{ ucfirst($order->payment_status) }}</span>
            </div>

            @if($order->payment_proof)
                <div class="payment-proof">
                    <img src="{{ asset('storage/payments/'.$order->payment_proof) }}"
                         alt="Bukti Pembayaran" class="proof-image">
                </div>
            @else
                <div class="no-proof">
                    <i class="fas fa-upload"></i>
                    <p>Belum ada bukti pembayaran</p>
                    <a href="/payment/{{ $order->id }}" class="btn btn-primary">
                        <i class="fas fa-upload"></i>
                        Upload Bukti
                    </a>
                </div>
            @endif
        </div>

        <!-- ACTION BUTTONS -->
        <div class="action-buttons">
            <a href="/cek-pesanan" class="btn btn-secondary">
                <i class="fas fa-list"></i>
                Lihat Pesanan Lain
            </a>
            <a href="/" class="btn btn-primary">
                <i class="fas fa-shopping-bag"></i>
                Belanja Lagi
            </a>
        </div>
    </div>
</body>
</html>
