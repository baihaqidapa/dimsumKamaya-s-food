<!DOCTYPE html>
<html>
<head>
    <title>Cek Status Pesanan</title>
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
            background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 35%, #a8edea 70%, #fed6e3 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }

        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background:
                radial-gradient(circle at 25% 25%, rgba(255, 196, 61, 0.25) 0%, transparent 50%),
                radial-gradient(circle at 75% 75%, rgba(255, 107, 157, 0.25) 0%, transparent 50%),
                radial-gradient(circle at 50% 10%, rgba(0, 212, 170, 0.15) 0%, transparent 50%);
            animation: backgroundFloat 25s ease-in-out infinite;
            z-index: 1;
        }

        @keyframes backgroundFloat {
            0%, 100% { transform: scale(1) rotate(0deg); opacity: 0.7; }
            33% { transform: scale(1.05) rotate(120deg); opacity: 0.9; }
            66% { transform: scale(0.98) rotate(240deg); opacity: 0.8; }
        }

        .cek-container {
            background: rgba(255, 255, 255, 0.97);
            backdrop-filter: blur(30px);
            border-radius: 30px;
            padding: 60px 45px;
            width: 100%;
            max-width: 450px;
            box-shadow:
                0 35px 80px rgba(255, 107, 157, 0.3),
                0 20px 50px rgba(255, 196, 61, 0.25),
                inset 0 1px 0 rgba(255, 255, 255, 0.9);
            border: 1px solid rgba(255, 255, 255, 0.5);
            position: relative;
            z-index: 2;
            animation: slideUp 1s cubic-bezier(0.175, 0.885, 0.32, 1.275) 0.2s both;
            transform-style: preserve-3d;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(60px) scale(0.95) rotateX(10deg);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1) rotateX(0deg);
            }
        }

        /* HEADER */
        .cek-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .search-icon {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, #ff6b9d 0%, #ffc43d 50%, #ff9f43 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            box-shadow:
                0 20px 50px rgba(255, 107, 157, 0.4),
                inset 0 1px 0 rgba(255, 255, 255, 0.3);
            animation: searchBounce 3s ease-in-out infinite;
        }

        .search-icon i {
            font-size: 40px;
            color: white;
            text-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }

        @keyframes searchBounce {
            0%, 100% {
                transform: scale(1) rotate(0deg);
            }
            25% {
                transform: scale(1.05) rotate(-5deg);
            }
            75% {
                transform: scale(1.05) rotate(5deg);
            }
        }

        .cek-title {
            font-size: 32px;
            font-weight: 800;
            background: linear-gradient(45deg, #ff6b9d, #ffc43d, #00d4aa);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 8px;
            letter-spacing: -0.8px;
        }

        .cek-subtitle {
            color: #666;
            font-size: 16px;
            font-weight: 500;
        }

        /* SEARCH FORM */
        .search-form {
            position: relative;
            margin-bottom: 25px;
        }

        .search-input-wrapper {
            position: relative;
        }

        .search-input {
            width: 100%;
            padding: 22px 25px 22px 70px;
            border: 3px solid rgba(255, 196, 61, 0.4);
            border-radius: 25px;
            font-size: 18px;
            font-weight: 600;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(15px);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            outline: none;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .search-input:focus {
            border-color: #ffc43d;
            box-shadow:
                0 0 0 4px rgba(255, 196, 61, 0.2),
                0 15px 40px rgba(255, 196, 61, 0.25);
            transform: translateY(-3px);
        }

        .search-input::placeholder {
            color: #999;
            font-weight: 500;
        }

        .search-icon-input {
            position: absolute;
            left: 25px;
            top: 50%;
            transform: translateY(-50%);
            color: #ff9f43;
            font-size: 22px;
            z-index: 2;
            transition: all 0.3s ease;
        }

        .search-input:focus + .search-icon-input,
        .search-input:focus ~ .search-icon-input {
            color: #ffc43d;
            transform: translateY(-50%) scale(1.1);
        }

        /* SEARCH BUTTON */
        .search-btn {
            width: 100%;
            padding: 20px;
            background: linear-gradient(45deg, #ff6b9d 0%, #ffc43d 50%, #ff9f43 100%);
            color: white;
            border: none;
            border-radius: 25px;
            font-size: 20px;
            font-weight: 800;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 15px 45px rgba(255, 107, 157, 0.4);
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-top: 20px;
        }

        .search-btn:hover {
            transform: translateY(-6px);
            box-shadow: 0 25px 60px rgba(255, 107, 157, 0.5);
        }

        .search-btn:active {
            transform: translateY(-3px);
        }

        .search-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
            transition: left 0.7s;
        }

        .search-btn:hover::before {
            left: 100%;
        }

        /* ERROR */
        .error {
            background: rgba(255, 71, 87, 0.15);
            color: #ff4757;
            padding: 20px;
            border-radius: 20px;
            margin-bottom: 25px;
            border-left: 5px solid #ff4757;
            display: flex;
            align-items: center;
            gap: 15px;
            font-weight: 600;
            font-size: 15px;
            animation: shakeError 0.6s ease-in-out;
            box-shadow: 0 8px 25px rgba(255, 71, 87, 0.2);
        }

        .error::before {
            content: '⚠️';
            font-size: 22px;
        }

        @keyframes shakeError {
            0%, 100% { transform: translateX(0); }
            20%, 60% { transform: translateX(-8px); }
            40%, 80% { transform: translateX(8px); }
        }

        /* HELPER TEXT */
        .helper-text {
            text-align: center;
            color: #666;
            font-size: 14px;
            margin-top: 15px;
            padding: 20px;
            background: rgba(255, 255, 255, 0.6);
            border-radius: 15px;
            border-left: 4px solid #ffc43d;
        }

        .helper-text i {
            color: #ffc43d;
            margin-right: 10px;
        }

        /* RESPONSIVE */
        @media (max-width: 480px) {
            .cek-container {
                margin: 20px;
                padding: 45px 30px;
            }

            .cek-title {
                font-size: 26px;
            }

            .search-icon {
                width: 80px;
                height: 80px;
            }

            .search-icon i {
                font-size: 34px;
            }
        }
    </style>
</head>
<body>

<div class="cek-container">
    <!-- HEADER -->
    <div class="cek-header">
        <div class="search-icon">
            <i class="fas fa-search"></i>
        </div>
        <h2 class="cek-title">Cek Pesanan</h2>
        <p class="cek-subtitle">Masukkan kode order untuk melacak status pesanan Anda</p>
    </div>

    @if(session('error'))
        <div class="error">
            {{ session('error') }}
        </div>
    @endif

    <!-- SEARCH FORM -->
    <form method="POST" action="/cek-pesanan" class="search-form">
        @csrf

        <div class="search-input-wrapper">
            <i class="fas fa-hashtag search-icon-input"></i>
            <input type="text" name="kode" class="search-input"
                   placeholder="Contoh: ORD20241234" required
                   value="{{ old('kode') }}" maxlength="20"
                   autocomplete="off">
        </div>

        <button type="submit" class="search-btn">
            <i class="fas fa-search"></i>
            Cek Status
        </button>
    </form>

    <!-- HELPER -->
    <div class="helper-text">
        <i class="fas fa-info-circle"></i>
        Kode order dapat ditemukan saat melakukan pembelian atau hubungi nomor ini 089342412.
    </div>
</div>

<script>
    // Enhanced input effects
    const searchInput = document.querySelector('.search-input');

    searchInput.addEventListener('input', function() {
        this.style.transform = 'scale(1.02)';
        setTimeout(() => {
            this.style.transform = 'scale(1)';
        }, 150);
    });

    // Form submission feedback
    document.querySelector('.search-form').addEventListener('submit', function() {
        const btn = document.querySelector('.search-btn');
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mencari...';
        btn.style.opacity = '0.9';
    });

    // Auto-format input
    searchInput.addEventListener('input', function(e) {
        let value = e.target.value.toUpperCase().replace(/[^A-Z0-9-]/g, '');
        if (value.startsWith('ORD-')) {
            value = value.substring(4);
        }
        e.target.value = 'ORD' + value;
    });
</script>

</body>
</html>
