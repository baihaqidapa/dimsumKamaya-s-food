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
            background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 50%, #ffecd2 100%);
            min-height: 100vh;
            font-family: 'Poppins', sans-serif;
            padding: 40px 20px;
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
                radial-gradient(circle at 30% 70%, rgba(255, 154, 158, 0.4) 0%, transparent 50%),
                radial-gradient(circle at 70% 30%, rgba(255, 236, 210, 0.4) 0%, transparent 50%),
                radial-gradient(circle at 50% 50%, rgba(255, 107, 157, 0.2) 0%, transparent 50%);
            z-index: -1;
        }

        .payment-container {
            max-width: 600px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }

        .payment-header {
            text-align: center;
            margin-bottom: 50px;
            animation: slideDown 0.8s ease-out;
        }

        @keyframes slideDown {
            from { transform: translateY(-50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .payment-title {
            font-size: 42px;
            font-weight: 800;
            background: linear-gradient(135deg, #ff6b9d 0%, #ffa726 50%, #ff9a9e 100%);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 16px;
            text-shadow: 0 4px 20px rgba(255, 107, 157, 0.3);
        }

        .payment-subtitle {
            color: rgba(255, 107, 157, 0.9);
            font-size: 18px;
            font-weight: 500;
            margin-bottom: 8px;
        }

        .order-badge {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            background: rgba(255, 107, 157, 0.15);
            color: #ff6b9d;
            padding: 12px 24px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 16px;
            border: 2px solid rgba(255, 107, 157, 0.3);
            backdrop-filter: blur(10px);
            box-shadow: 0 8px 25px rgba(255, 107, 157, 0.2);
        }

        .payment-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(30px);
            border-radius: 32px;
            padding: 50px 40px;
            border: 1px solid rgba(255, 255, 255, 0.4);
            box-shadow:
                0 30px 80px rgba(255, 107, 157, 0.3),
                0 15px 40px rgba(255, 167, 38, 0.2);
            animation: floatIn 1s ease-out;
            position: relative;
            overflow: hidden;
        }

        @keyframes floatIn {
            from {
                transform: translateY(50px) scale(0.9);
                opacity: 0;
            }
            to {
                transform: translateY(0) scale(1);
                opacity: 1;
            }
        }

        .payment-card::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent 30%, rgba(255, 167, 38, 0.05) 50%, transparent 70%);
            animation: shine 3s infinite;
            z-index: 0;
        }

        @keyframes shine {
            0% { transform: translateX(-100%) translateY(-100%) rotate(45deg); }
            100% { transform: translateX(100%) translateY(100%) rotate(45deg); }
        }

        .payment-content {
            position: relative;
            z-index: 1;
            text-align: center;
        }

        .order-details {
            background: linear-gradient(135deg, rgba(255, 243, 224, 0.8), rgba(254, 242, 195, 0.8));
            border-radius: 24px;
            padding: 32px;
            margin-bottom: 40px;
            border: 2px solid rgba(255, 167, 38, 0.4);
            box-shadow: 0 12px 40px rgba(255, 167, 38, 0.25);
        }

        .order-code {
            font-size: 28px;
            font-weight: 800;
            background: linear-gradient(135deg, #ff6b9d, #ffa726);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 20px;
            letter-spacing: 2px;
        }

        .order-total {
            font-size: 36px;
            font-weight: 900;
            background: linear-gradient(135deg, #ff6b9d, #ffa726);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 8px;
        }

        .bank-info {
            background: rgba(255, 255, 255, 0.7);
            border-radius: 20px;
            padding: 28px;
            margin: 32px 0;
            border: 2px solid rgba(255, 107, 157, 0.2);
            box-shadow: 0 8px 30px rgba(255, 107, 157, 0.15);
        }

        .bank-title {
            font-size: 20px;
            font-weight: 700;
            color: #92400e;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
        }

        .bank-details {
            font-size: 18px;
            font-weight: 700;
            color: #b45309;
            background: linear-gradient(135deg, rgba(255, 243, 224, 0.9), rgba(254, 242, 195, 0.9));
            padding: 20px;
            border-radius: 16px;
            border-left: 5px solid #ffa726;
            font-family: 'Courier New', monospace;
            letter-spacing: 1px;
        }

        .upload-section {
            margin: 40px 0;
        }

        .upload-label {
            display: inline-block;
            background: linear-gradient(135deg, #ff6b9d, #ffa726);
            color: white;
            padding: 20px 40px;
            border-radius: 24px;
            font-weight: 700;
            font-size: 18px;
            cursor: pointer;
            transition: all 0.4s ease;
            box-shadow: 0 12px 40px rgba(255, 107, 157, 0.4);
            position: relative;
            overflow: hidden;
        }

        .upload-label:hover {
            transform: translateY(-4px) scale(1.05);
            box-shadow: 0 20px 60px rgba(255, 107, 157, 0.6);
        }

        .upload-label::before {
            /* content: '📱 Upload Bukti Pembayaran'; */
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .file-input {
            display: none;
        }

        .file-preview {
            margin-top: 20px;
            padding: 16px;
            background: rgba(255, 243, 224, 0.8);
            border-radius: 16px;
            border: 2px dashed rgba(255, 167, 38, 0.5);
            text-align: center;
            font-weight: 600;
            color: #92400e;
            display: none;
        }

        .btn-upload {
            width: 100%;
            background: linear-gradient(135deg, #ff6b9d 0%, #ffa726 50%, #ff9a9e 100%);
            color: white;
            padding: 24px 40px;
            border: none;
            border-radius: 28px;
            font-size: 20px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 0 16px 50px rgba(255, 107, 157, 0.5);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            position: relative;
            overflow: hidden;
            margin-top: 24px;
        }

        .btn-upload::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.6s;
        }

        .btn-upload:hover::before {
            left: 100%;
        }

        .btn-upload:hover {
            transform: translateY(-6px) scale(1.02);
            box-shadow: 0 25px 70px rgba(255, 107, 157, 0.7);
        }

        .payment-instructions {
            background: rgba(255, 255, 255, 0.7);
            border-radius: 20px;
            padding: 24px;
            margin-top: 32px;
            border-left: 5px solid #ffa726;
            text-align: left;
        }

        .instruction-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 16px;
            font-size: 15px;
            color: #92400e;
        }

        .instruction-number {
            background: linear-gradient(135deg, #ff6b9d, #ffa726);
            color: white;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 14px;
            flex-shrink: 0;
        }

        @media (max-width: 480px) {
            .payment-card {
                padding: 40px 24px;
                margin: 0 10px;
            }

            .payment-title {
                font-size: 36px;
            }

            .order-total {
                font-size: 28px;
            }
        }

        .success-popup{
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.5);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            animation: fadeIn 0.3s ease;
        }

        .success-box{
            background: white;
            padding: 40px;
            border-radius: 30px;
            text-align: center;
            width: 350px;
            animation: popUp 0.5s ease;
            box-shadow: 0 20px 60px rgba(0,0,0,0.2);
        }

        .success-box h2{
            margin-top: 20px;
            color: #ff6b9d;
            font-size: 30px;
        }

        .success-box p{
            margin: 15px 0 25px;
            color: #666;
        }

        .success-box button{
            background: linear-gradient(135deg, #ff6b9d, #ffa726);
            color: white;
            border: none;
            padding: 14px 30px;
            border-radius: 15px;
            font-weight: bold;
            cursor: pointer;
        }

        .checkmark-circle{
            width: 100px;
            height: 100px;
            background: #4ade80;
            border-radius: 50%;
            margin: auto;
            position: relative;
            animation: bounce 0.6s ease;
        }

        .checkmark{
            width: 25px;
            height: 50px;
            border-right: 6px solid white;
            border-bottom: 6px solid white;
            position: absolute;
            left: 35px;
            top: 18px;
            transform: rotate(45deg);
        }

        @keyframes popUp{
            from{
                transform: scale(0.5);
                opacity:0;
            }
            to{
                transform: scale(1);
                opacity:1;
            }
        }

        @keyframes fadeIn{
            from{
                opacity:0;
            }
            to{
                opacity:1;
            }
        }

        @keyframes bounce{
            0%{
                transform: scale(0);
            }
            70%{
                transform: scale(1.1);
            }
            100%{
                transform: scale(1);
            }
        }
    </style>
</head>
<body>

<div class="payment-container">
    <div class="payment-header">
        <h1 class="payment-title">💳 Upload Bukti</h1>
        <p class="payment-subtitle">Lengkapi pembayaran untuk memproses pesanan</p>
    </div>

    <div class="payment-card">
        <div class="payment-content">
            <!-- Order Details -->
            <div class="order-details">
                <div class="order-code">Simpan Code Order ini</div>
                <div class="order-code">{{ $order->order_code }}</div>
                <div class="order-total">Rp {{ number_format($order->total_price, 0, ',', '.') }}</div>
            </div>

            <!-- Bank Info -->
            <div class="bank-info">
                <div class="bank-title">🏦 Transfer Ke Rekening</div>
                <div class="bank-details">
                    Bank BCA<br>
                    9214124834<br>
                    Kamaya's Food
                </div>
            </div>

            <!-- Upload Form -->
            <form action="/payment/{{ $order->id }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="upload-section">
                    <input type="file" name="bukti" id="fileInput" class="file-input" accept="image/*" required>
                    <label for="fileInput" class="upload-label">
                        📁 Pilih File Bukti Pembayaran
                    </label>
                    <div id="filePreview" class="file-preview"></div>
                </div>

                <button type="submit" class="btn-upload" id="uploadBtn" disabled>
                    🚀 Upload & Selesaikan Pesanan
                </button>
            </form>

            <!-- Instructions -->
            <div class="payment-instructions">
                <h4 style="font-size: 18px; font-weight: 700; color: #92400e; margin-bottom: 20px;">
                    📋 Petunjuk Transfer:
                </h4>
                <div class="instruction-item">
                    <div class="instruction-number">1</div>
                    <span>Transfer sesuai nominal yang tertera</span>
                </div>
                <div class="instruction-item">
                    <div class="instruction-number">2</div>
                    <span>Upload bukti transfer dalam format JPG/PNG</span>
                </div>
                <div class="instruction-item">
                    <div class="instruction-number">3</div>
                    <span>Tunggu konfirmasi dari admin (1-2 jam)</span>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="success-popup" id="successPopup">
    <div class="success-box">
        <div class="checkmark-circle">
            <div class="checkmark"></div>
        </div>

        <h2>Pesanan Berhasil 🎉</h2>
        <p>Bukti pembayaran berhasil diupload</p>

        <button onclick="closePopup()">OK</button>
    </div>
</div>

<script>
    const fileInput = document.getElementById('fileInput');
    const filePreview = document.getElementById('filePreview');
    const uploadBtn = document.getElementById('uploadBtn');
    const form = document.querySelector('form');

    fileInput.addEventListener('change', function(e) {
        const file = e.target.files[0];

        if (file) {
            const fileName = file.name;
            const fileSize = (file.size / 1024 / 1024).toFixed(2);

            filePreview.innerHTML = `
                ✅ <strong>${fileName}</strong><br>
                📏 Ukuran: ${fileSize} MB
            `;

            filePreview.style.display = 'block';

            uploadBtn.disabled = false;
            uploadBtn.style.opacity = '1';
            uploadBtn.style.cursor = 'pointer';
        }
    });

    form.addEventListener('submit', function(e){

        e.preventDefault();

        document.getElementById('successPopup').style.display = 'flex';

        setTimeout(() => {
            form.submit();
        }, 2000);

    });

    function closePopup(){
        document.getElementById('successPopup').style.display = 'none';
    }
</script>

</body>
</html>
