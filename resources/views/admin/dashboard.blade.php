@extends('admin.layout')

@section('content')

<div class="page-header">
    <h1 class="page-title">
        <i class="fas fa-tachometer-alt"></i>
        Dashboard Admin
    </h1>
    <div class="header-stats">
        <span class="stat-badge">Live Data</span>
    </div>
</div>

<div class="dashboard-container">

    <!-- STATISTICS CARDS -->
    <div class="stats-grid">
        <div class="stat-card primary">
            <div class="stat-icon">
                <i class="fas fa-boxes"></i>
            </div>
            <div class="stat-content">
                <h4>Total Produk</h4>
                <h2 class="stat-number">{{ $totalProduk }}</h2>
                <span class="stat-change positive">+12% bulan ini</span>
            </div>
        </div>

        <div class="stat-card success">
            <div class="stat-icon">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <div class="stat-content">
                <h4>Total Pesanan</h4>
                <h2 class="stat-number">{{ $totalPesanan }}</h2>
                <span class="stat-change positive">+28% bulan ini</span>
            </div>
        </div>

        <div class="stat-card warning">
            <div class="stat-icon">
                <i class="fas fa-dollar-sign"></i>
            </div>
            <div class="stat-content">
                <h4>Total Penghasilan</h4>
                <h2 class="stat-number">Rp {{ number_format($totalPenghasilan) }}</h2>
                <span class="stat-change positive">+45% bulan ini</span>
            </div>
        </div>

        <div class="stat-card info">
            <div class="stat-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-content">
                <h4>Status Sistem</h4>
                <h2 class="stat-number">Aktif</h2>
                <span class="stat-change success">100% Uptime</span>
            </div>
        </div>
    </div>

    <!-- RECENT ORDERS -->
    <div class="content-section">
        <div class="section-header">
            <h3>
                <i class="fas fa-clock"></i>
                Pesanan Terbaru
            </h3>
            <a href="/admin/orders" class="view-all-btn">
                Lihat Semua <i class="fas fa-arrow-right"></i>
            </a>
        </div>

        <div class="table-container">
            <table class="modern-table">
                <thead>
                    <tr>
                        <th><i class="fas fa-hashtag"></i> Kode</th>
                        <th><i class="fas fa-user"></i> Nama</th>
                        <th><i class="fas fa-credit-card"></i> Total</th>
                        <th><i class="fas fa-info-circle"></i> Status</th>
                        <th><i class="fas fa-ellipsis-v"></i> Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pesananTerbaru as $p)
                    <tr>
                        <td>
                            <span class="order-code">#{{ $p->order_code }}</span>
                        </td>
                        <td>
                            <div class="customer-info">
                                <i class="fas fa-user-circle"></i>
                                {{ $p->nama }}
                            </div>
                        </td>
                        <td>
                            <span class="price">Rp {{ number_format($p->total_price) }}</span>
                        </td>
                        <td>
                            <span class="status-badge {{ $p->status == 'Selesai' ? 'success' : ($p->status == 'Dibatalkan' ? 'danger' : 'warning') }}">
                                {{ $p->status }}
                            </span>
                        </td>
                        <td>
                            <button class="action-btn view">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="action-btn edit">
                                <i class="fas fa-edit"></i>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="empty-state">
                            <i class="fas fa-inbox"></i>
                            Belum ada pesanan
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<style>
    /* PAGE HEADER */
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: linear-gradient(135deg, rgba(255, 107, 157, 0.1) 0%, rgba(255, 196, 61, 0.1) 100%);
        padding: 25px 30px;
        border-radius: 20px;
        margin-bottom: 30px;
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .page-title {
        margin: 0;
        font-size: 32px;
        font-weight: 700;
        background: linear-gradient(45deg, #ff6b9d, #ffc43d);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .page-title i {
        font-size: 36px;
        background: linear-gradient(45deg, #ff6b9d, #ffc43d);
        padding: 10px;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(255, 107, 157, 0.3);
    }

    .header-stats .stat-badge {
        background: linear-gradient(45deg, #ff6b9d, #ffc43d);
        color: white;
        padding: 8px 20px;
        border-radius: 25px;
        font-size: 14px;
        font-weight: 600;
    }

    /* CONTAINER */
    .dashboard-container {
        animation: fadeInUp 0.6s ease;
    }

    /* STATISTICS GRID */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 25px;
        margin-bottom: 40px;
    }

    .stat-card {
        background: rgba(255, 255, 255, 0.95);
        padding: 30px;
        border-radius: 20px;
        box-shadow: 0 15px 50px rgba(0,0,0,0.1);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.3);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        position: relative;
        overflow: hidden;
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #ff6b9d, #ffc43d, #ff9f43);
    }

    .stat-card.primary::before { background: linear-gradient(90deg, #ff6b9d, #ff9f43); }
    .stat-card.success::before { background: linear-gradient(90deg, #00d4aa, #00b894); }
    .stat-card.warning::before { background: linear-gradient(90deg, #ffc43d, #ff9f43); }
    .stat-card.info::before { background: linear-gradient(90deg, #74b9ff, #0984e3); }

    .stat-card:hover {
        transform: translateY(-15px) scale(1.02);
        box-shadow: 0 25px 70px rgba(255, 107, 157, 0.25);
    }

    .stat-icon {
        width: 70px;
        height: 70px;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 20px;
        font-size: 24px;
        color: white;
    }

    .stat-card.primary .stat-icon { background: linear-gradient(45deg, #ff6b9d, #ff9f43); }
    .stat-card.success .stat-icon { background: linear-gradient(45deg, #00d4aa, #00b894); }
    .stat-card.warning .stat-icon { background: linear-gradient(45deg, #ffc43d, #ff9f43); }
    .stat-card.info .stat-icon { background: linear-gradient(45deg, #74b9ff, #0984e3); }

    .stat-content h4 {
        margin: 0 0 10px 0;
        color: #666;
        font-size: 16px;
        font-weight: 600;
    }

    .stat-number {
        margin: 0 0 8px 0;
        font-size: 36px;
        font-weight: 800;
        line-height: 1;
    }

    .stat-card.primary .stat-number { color: #ff6b9d; }
    .stat-card.success .stat-number { color: #00d4aa; }
    .stat-card.warning .stat-number { color: #ffc43d; }
    .stat-card.info .stat-number { color: #74b9ff; }

    .stat-change {
        font-size: 14px;
        font-weight: 600;
    }

    .stat-change.positive { color: #00d4aa; }
    .stat-change.success { color: #00b894; }

    /* SECTION HEADER */
    .content-section {
        background: rgba(255, 255, 255, 0.8);
        border-radius: 20px;
        padding: 30px;
        margin-bottom: 30px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.08);
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }

    .section-header h3 {
        margin: 0;
        font-size: 24px;
        font-weight: 700;
        color: #333;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .section-header h3 i {
        color: #ff6b9d;
        font-size: 26px;
    }

    .view-all-btn {
        background: linear-gradient(45deg, #ff6b9d, #ffc43d);
        color: white;
        padding: 12px 24px;
        border-radius: 25px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .view-all-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 30px rgba(255, 107, 157, 0.4);
    }

    /* MODERN TABLE */
    .table-container {
        overflow-x: auto;
        border-radius: 15px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.1);
    }

    .modern-table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        border-radius: 15px;
        overflow: hidden;
        min-width: 800px;
    }

    .modern-table th {
        background: linear-gradient(135deg, #ffc43d 0%, #ff9f43 100%);
        color: white;
        padding: 18px 15px;
        font-weight: 600;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .modern-table td {
        padding: 18px 15px;
        border-bottom: 1px solid #f0f0f0;
    }

    .modern-table tr:hover {
        background: linear-gradient(90deg, rgba(255, 196, 61, 0.08), rgba(255, 107, 157, 0.05));
        transform: scale(1.01);
    }

    .order-code {
        background: linear-gradient(45deg, #ff6b9d, #ffc43d);
        color: white;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
    }

    .customer-info {
        display: flex;
        align-items: center;
        gap: 10px;
        font-weight: 500;
    }

    .customer-info i {
        color: #ff6b9d;
        font-size: 22px;
    }

    .price {
        font-weight: 700;
        font-size: 16px;
        color: #ff6b9d;
    }

    .status-badge {
        padding: 6px 16px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
        text-transform: uppercase;
    }

    .status-badge.success {
        background: rgba(0, 212, 170, 0.2);
        color: #00d4aa;
    }

    .status-badge.warning {
        background: rgba(255, 196, 61, 0.2);
        color: #ffc43d;
    }

    .status-badge.danger {
        background: rgba(255, 71, 87, 0.2);
        color: #ff4757;
    }

    .action-btn {
        background: none;
        border: 2px solid #eee;
        width: 40px;
        height: 40px;
        border-radius: 10px;
        cursor: pointer;
        margin-left: 5px;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .action-btn.view:hover {
        background: #74b9ff;
        color: white;
        border-color: #74b9ff;
        transform: scale(1.1);
    }

    .action-btn.edit:hover {
        background: #fdcb6e;
        color: #333;
        border-color: #fdcb6e;
        transform: scale(1.1);
    }

    .empty-state {
        text-align: center;
        color: #999;
        font-style: italic;
        padding: 40px;
    }

    .empty-state i {
        font-size: 48px;
        color: #ddd;
        margin-bottom: 15px;
    }

    /* ANIMATIONS */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* RESPONSIVE */
    @media (max-width: 1200px) {
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 768px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }
        .page-header {
            flex-direction: column;
            gap: 15px;
            text-align: center;
        }
        .section-header {
            flex-direction: column;
            gap: 15px;
            align-items: stretch;
        }
    }
</style>

@endsection
