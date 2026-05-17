<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>

    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #fffaf0 0%, #ffe4e1 100%);
        }

        /* SIDEBAR */
        .sidebar {
            width: 250px;
            height: 100vh;
            background: linear-gradient(180deg, #ff6b9d 0%, #ffc43d 50%, #ff9f43 100%);
            position: fixed;
            padding: 30px 20px;
            box-shadow: 5px 0 25px rgba(255, 107, 157, 0.3);
            transition: all 0.3s ease;
        }

        .sidebar:hover {
            box-shadow: 8px 0 35px rgba(255, 107, 157, 0.4);
        }

        .sidebar h2 {
            color: #fff;
            margin: 0 0 30px 0;
            font-size: 28px;
            font-weight: 700;
            text-align: center;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
            background: linear-gradient(45deg, #fff, #ffe4e1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            margin: 18px 0;
            padding: 15px 20px;
            text-decoration: none;
            color: #fff;
            font-weight: 600;
            font-size: 16px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border: 2px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .sidebar a::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
            transition: left 0.5s;
        }

        .sidebar a:hover::before {
            left: 100%;
        }

        .sidebar a:hover {
            background: linear-gradient(45deg, #fff, #ffe4e1);
            color: #ff6b9d;
            transform: translateX(10px);
            box-shadow: 0 8px 25px rgba(255, 107, 157, 0.4);
            border-color: rgba(255, 255, 255, 0.5);
        }

        .sidebar a i {
            margin-right: 12px;
            font-size: 20px;
        }

        /* LOGOUT BUTTON */
        .logout-form {
            margin-top: 40px;
            padding: 20px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            border: 2px solid rgba(255, 255, 255, 0.2);
        }

        .logout-btn {
            width: 100%;
            padding: 15px;
            background: linear-gradient(45deg, #ff4757, #ff6b9d);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .logout-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(255, 71, 87, 0.4);
        }

        /* CONTENT */
        .content {
            margin-left: 270px;
            padding: 30px;
            min-height: 100vh;
        }

        .title {
            color: #ff6b9d;
            font-size: 32px;
            margin-bottom: 20px;
            font-weight: 700;
        }

        /* CARD */
        .cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 25px;
            margin-bottom: 40px;
        }

        .card {
            background: rgba(255, 255, 255, 0.95);
            padding: 25px;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(255, 107, 157, 0.15);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            transition: all 0.3s ease;
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 50px rgba(255, 107, 157, 0.25);
        }

        .card h3 {
            margin: 0 0 10px 0;
            color: #555;
            font-size: 18px;
        }

        .card p {
            font-size: 24px;
            font-weight: 700;
            color: #ff6b9d;
            margin: 0;
        }

        /* TABLE */
        table {
            width: 100%;
            border-collapse: collapse;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        }

        th, td {
            padding: 15px;
            text-align: left;
        }

        th {
            background: linear-gradient(45deg, #ffc43d, #ff9f43);
            color: #fff;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 14px;
            letter-spacing: 1px;
        }

        tr:hover {
            background: rgba(255, 196, 61, 0.1);
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }
            .content {
                margin-left: 0;
            }
            .cards {
                grid-template-columns: 1fr;
            }
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2><i class="fas fa-crown"></i> Admin</h2>

    <a href="/admin/dashboard">
        <i class="fas fa-tachometer-alt"></i> Dashboard
    </a>
    <a href="/admin/products">
        <i class="fas fa-box"></i> Produk
    </a>
    <a href="/admin/orders">
        <i class="fas fa-shopping-cart"></i> Pesanan
    </a>

    <div class="logout-form">
        <form method="POST" action="/admin/logout">
            @csrf
            <button type="submit" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i> Logout
            </button>
        </form>
    </div>
</div>

<!-- CONTENT -->
<div class="content">
    @yield('content')
</div>

</body>
</html>
