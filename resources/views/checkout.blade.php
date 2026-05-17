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
                radial-gradient(circle at 20% 80%, rgba(255, 154, 158, 0.4) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(255, 236, 210, 0.4) 0%, transparent 50%);
            z-index: -1;
        }

        .checkout-container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 0 20px;
            position: relative;
            z-index: 1;
        }

        .checkout-header {
            text-align: center;
            margin-bottom: 50px;
            animation: slideDown 0.8s ease-out;
        }

        @keyframes slideDown {
            from { transform: translateY(-50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .checkout-title {
            font-size: 44px;
            font-weight: 800;
            background: linear-gradient(135deg, #ff6b9d 0%, #ffa726 50%, #ff9a9e 100%);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 16px;
            text-shadow: 0 4px 20px rgba(255, 107, 157, 0.3);
        }

        .checkout-subtitle {
            color: rgba(255, 107, 157, 0.9);
            font-size: 18px;
            font-weight: 500;
        }

        .checkout-content {
            display: grid;
            grid-template-columns: 1fr 380px;
            gap: 40px;
            align-items: start;
        }

        .checkout-form-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(25px);
            border-radius: 28px;
            padding: 40px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow:
                0 25px 60px rgba(255, 107, 157, 0.25),
                0 12px 35px rgba(255, 167, 38, 0.15);
            animation: fadeInUp 0.6s ease-out;
        }

        @keyframes fadeInUp {
            from { transform: translateY(30px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .form-section {
            margin-bottom: 32px;
        }

        .section-title {
            font-size: 22px;
            font-weight: 700;
            background: linear-gradient(135deg, #ff6b9d, #ffa726);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .form-group {
            margin-bottom: 24px;
            position: relative;
        }

        .form-label {
            display: block;
            font-weight: 600;
            color: #92400e;
            margin-bottom: 8px;
            font-size: 15px;
        }

        .form-input, .form-textarea {
            width: 100%;
            padding: 18px 24px;
            border: 2px solid rgba(255, 167, 38, 0.3);
            border-radius: 20px;
            font-size: 16px;
            font-family: 'Poppins', sans-serif;
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            transition: all 0.4s ease;
            box-shadow: 0 4px 15px rgba(255, 167, 38, 0.1);
        }

        .form-input:focus, .form-textarea:focus {
            outline: none;
            border-color: #ff6b9d;
            box-shadow:
                0 0 0 4px rgba(255, 107, 157, 0.15),
                0 8px 30px rgba(255, 107, 157, 0.2);
            transform: translateY(-2px);
        }

        .form-textarea {
            resize: vertical;
            min-height: 140px;
            font-family: 'Poppins', sans-serif;
        }

        .order-summary {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(25px);
            border-radius: 28px;
            padding: 40px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow:
                0 25px 60px rgba(255, 167, 38, 0.25),
                0 12px 35px rgba(255, 107, 157, 0.15);
            position: sticky;
            top: 20px;
            height: fit-content;
            animation: fadeInUp 0.8s ease-out 0.2s both;
        }

        .summary-title {
            font-size: 24px;
            font-weight: 700;
            background: linear-gradient(135deg, #ff6b9d, #ffa726);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 30px;
            text-align: center;
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 0;
            border-bottom: 1px solid rgba(255, 167, 38, 0.2);
            font-size: 16px;
        }

        .summary-item:last-child {
            border-bottom: none;
            padding-top: 24px;
            margin-top: 20px;
            font-weight: 700;
            font-size: 28px;
            background: linear-gradient(135deg, #ff6b9d, #ffa726);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .summary-item-name {
            font-weight: 500;
            color: #92400e;
        }

        .total-amount {
            font-weight: 800;
            font-size: 32px;
        }

        .btn-place-order {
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
            cursor: pointer;
            margin-top: 24px;
        }

        .btn-place-order::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.6s;
        }

        .btn-place-order:hover::before {
            left: 100%;
        }

        .btn-place-order:hover {
            transform: translateY(-6px) scale(1.02);
            box-shadow: 0 25px 70px rgba(255, 107, 157, 0.7);
        }

        .progress-steps {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-bottom: 40px;
        }

        .step {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            position: relative;
        }

        .step-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255, 167, 38, 0.3);
            border: 3px solid #ffa726;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: #ff6b9d;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .step.active .step-circle {
            background: linear-gradient(135deg, #ff6b9d, #ffa726);
            color: white;
            transform: scale(1.1);
            box-shadow: 0 0 20px rgba(255, 107, 157, 0.5);
        }

        .step-label {
            font-size: 14px;
            font-weight: 500;
            color: #92400e;
        }

        @media (max-width: 768px) {
            .checkout-content {
                grid-template-columns: 1fr;
                gap: 30px;
            }

            .order-summary {
                position: static;
            }

            .checkout-title {
                font-size: 36px;
            }

            .checkout-form-card {
                padding: 30px 24px;
            }

            .form-input:focus, .form-textarea:focus {
            outline: none;
            border-color: #ff6b9d;
            box-shadow:
                0 0 0 4px rgba(255, 107, 157, 0.15),
                0 8px 30px rgba(255, 107, 157, 0.2);
            transform: translateY(-2px);
            background: rgba(255, 255, 255, 0.95);
        }
        }
    </style>
</head>
<body>

<div class="checkout-container">
    <!-- Progress Steps -->
    <div class="progress-steps">
        <div class="step active">
            <div class="step-circle">1</div>
            <div class="step-label">Checkout</div>
        </div>
        <div class="step">
            <div class="step-circle">2</div>
            <div class="step-label">Pembayaran</div>
        </div>
        <div class="step">
            <div class="step-circle">3</div>
            <div class="step-label">Selesai</div>
        </div>
    </div>

    <div class="checkout-header">
        <h1 class="checkout-title">✨ Checkout</h1>
        <p class="checkout-subtitle">Lengkapi data diri untuk melanjutkan pembelian</p>
    </div>

    <div class="checkout-content">
        <!-- Form Section -->
        <div class="checkout-form-card">
            <form method="POST" action="/checkout">
                @csrf

                <div class="form-section">
                    <h3 class="section-title">👤 Data Pribadi</h3>

                <div class="form-group">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama" class="form-input" placeholder="Masukkan nama lengkap Anda" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Nomor Handphone</label>
                    <input type="text" name="no_hp" class="form-input" placeholder="08xxxxxxxxxx" required>
                </div>
                </div>

                <div class="form-section">
                    <h3 class="section-title">📍 Alamat Pengiriman</h3>

                    <div class="form-group">
                        <label class="form-label">Alamat Lengkap</label>
                        <textarea name="alamat" class="form-textarea" placeholder="Masukkan alamat lengkap Anda (termasuk RT/RW, Kelurahan, Kecamatan, Kota)" required></textarea>
                    </div>
                </div>

                <button type="submit" class="btn-place-order">
                    🚀 Pesan Sekarang
                </button>
            </form>
        </div>

        <!-- Order Summary -->
        <div class="order-summary">
            <h3 class="summary-title">💰 Ringkasan Pesanan</h3>

            @php $total = 0; @endphp
            @foreach($items as $item)
                @php $total += $item->product->price * $item->quantity; @endphp
                <div class="summary-item">
                    <div class="summary-item-name">
                        {{ $item->product->name }} × {{ $item->quantity }}
                    </div>
                    <div>Rp {{ number_format($item->product->price * $item->quantity) }}</div>
                </div>
            @endforeach

            <div class="summary-item">
                <span class="summary-item-name">Total Belanja</span>
                <span class="total-amount">Rp {{ number_format($total) }}</span>
            </div>
        </div>
    </div>
</div>

</body>
</html>
