@extends('admin.layout')

@section('content')

<div class="page-header">
    <div class="header-content">
        <h1>
            <i class="fas fa-shopping-bag"></i> Data Pesanan
        </h1>
        <br>
            <span class="stat-badge">{{ $orders->count() }} Pesanan</span>
    </div>
</div>

@if(session('success'))
    <div class="alert success">
        <i class="fas fa-check-circle"></i>
        {{ session('success') }}
    </div>
@endif

<div class="table-wrapper">
    <div class="table-header">
        <h3>Pesanan Terbaru</h3>
        <div class="table-actions">
            <input type="text" id="search" placeholder="Cari pesanan..." class="search-input">
            <select id="status-filter" class="filter-select">
                <option value="">Semua Status</option>
                <option value="Pending">Pending</option>
                <option value="Diproses">Diproses</option>
                <option value="Dikirim">Dikirim</option>
                <option value="Selesai">Selesai</option>
                <option value="Dibatalkan">Dibatalkan</option>
            </select>
        </div>
    </div>

    <div class="table-container">
        <table class="orders-table">
            <thead>
                <tr>
                    <th><i class="fas fa-hashtag"></i> Kode</th>
                    <th><i class="fas fa-user"></i> Pelanggan</th>
                    <th><i class="fas fa-credit-card"></i> Total</th>
                    <th><i class="fas fa-info-circle"></i> Status</th>
                    <th><i class="fas fa-wallet"></i> Pembayaran</th>
                    <th><i class="fas fa-cogs"></i> Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $o)
                <tr>
                    <td>
                        <span class="order-code">#{{ $o->order_code }}</span>
                    </td>
                    <td>
                        <div class="customer-info">
                            <i class="fas fa-user-circle"></i>
                            {{ $o->nama }}
                        </div>
                    </td>
                    <td>
                        <span class="price">Rp {{ number_format($o->total_price) }}</span>
                    </td>
                    <td>
                        <span class="status-badge {{ $o->status == 'Selesai' ? 'success' : ($o->status == 'Dibatalkan' ? 'danger' : ($o->status == 'Dikirim' ? 'info' : 'warning')) }}">
                            {{ $o->status }}
                        </span>
                    </td>
                    <td>
                        <span class="payment-badge {{ $o->payment_status == 'Lunas' ? 'success' : 'pending' }}">
                            {{ $o->payment_status }}
                        </span>
                    </td>
                    <td class="action-cell">
                        <a href="/admin/orders/{{ $o->id }}" class="btn view" title="Detail">
                            <i class="fas fa-eye"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="empty-state">
                        <i class="fas fa-shopping-cart"></i>
                        <p>Belum ada pesanan</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>


</div>

<script>
    // Simple Search & Filter
    document.getElementById('search').addEventListener('input', function() {
        const search = this.value.toLowerCase();
        const rows = document.querySelectorAll('.orders-table tbody tr');

        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(search) ? '' : 'none';
        });
    });

    document.getElementById('status-filter').addEventListener('change', function() {
        const filter = this.value.toLowerCase();
        const rows = document.querySelectorAll('.orders-table tbody tr');

        rows.forEach(row => {
            const status = row.querySelector('.status-badge')?.textContent.toLowerCase() || '';
            row.style.display = filter === '' || status.includes(filter) ? '' : 'none';
        });
    });
</script>

<style>
    /* PAGE HEADER */
    .page-header {
        background: rgba(255, 255, 255, 0.9);
        padding: 25px 30px;
        border-radius: 16px;
        margin-bottom: 25px;
        box-shadow: 0 8px 30px rgba(0,0,0,0.08);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255,255,255,0.3);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .header-content h1 {
        margin: 0;
        /* font-size: 28px; */
        font-weight: 700;
        color: #333;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .header-content h1 i {
        color: #ff9f43;
        font-size: 32px;
        background: rgba(255, 159, 67, 0.1);
        padding: 8px;
        border-radius: 12px;
    }

    .stat-badge {
        background: linear-gradient(45deg, #ffc43d, #ff9f43);
        color: white;
        padding: 10px 20px;
        border-radius: 25px;
        font-weight: 600;
        font-size: 14px;
        box-shadow: 0 4px 15px rgba(255, 196, 61, 0.3);
    }

    /* ALERT */
    .alert {
        padding: 15px 20px;
        border-radius: 12px;
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        gap: 12px;
        font-weight: 500;
        backdrop-filter: blur(10px);
    }

    .alert.success {
        background: rgba(0, 212, 170, 0.15);
        color: #00d4aa;
        border: 1px solid rgba(0, 212, 170, 0.3);
    }

    /* TABLE WRAPPER */
    .table-wrapper {
        background: rgba(255, 255, 255, 0.95);
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 15px 50px rgba(0,0,0,0.1);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(255,255,255,0.3);
    }

    .table-header {
        padding: 25px 30px;
        border-bottom: 1px solid #f0f0f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }

    .table-header h3 {
        margin: 0;
        font-size: 22px;
        font-weight: 700;
        color: #333;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .table-header h3 i {
        color: #ff6b9d;
    }

    .table-actions {
        display: flex;
        gap: 12px;
        align-items: center;
    }

    .search-input,
    .filter-select {
        padding: 12px 18px;
        border: 2px solid #e9ecef;
        border-radius: 12px;
        font-size: 14px;
        background: rgba(255, 255, 255, 0.8);
        transition: all 0.3s ease;
        backdrop-filter: blur(10px);
    }

    .search-input:focus,
    .filter-select:focus {
        outline: none;
        border-color: #ffc43d;
        box-shadow: 0 0 0 3px rgba(255, 196, 61, 0.1);
    }

    /* TABLE */
    .table-container {
        overflow-x: auto;
    }

    .orders-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 900px;
    }

    .orders-table th {
        background: linear-gradient(135deg, #ff6b9d 0%, #ffc43d 100%);
        color: white;
        padding: 18px 15px;
        font-weight: 600;
        font-size: 14px;
        text-align: left;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .orders-table th i {
        margin-right: 8px;
    }

    .orders-table td {
        padding: 18px 15px;
        border-bottom: 1px solid #f5f5f5;
        vertical-align: middle;
    }

    .orders-table tr:hover {
        background: rgba(255, 196, 61, 0.08);
        transform: scale(1.01);
    }

    /* ORDER CODE */
    .order-code {
        background: linear-gradient(45deg, #ff6b9d, #ffc43d);
        color: white;
        padding: 8px 14px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
    }

    /* CUSTOMER INFO */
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

    /* PRICE */
    .price {
        font-weight: 700;
        color: #ff6b9d;
        font-size: 16px;
    }

    /* STATUS BADGES */
    .status-badge,
    .payment-badge {
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
        text-transform: uppercase;
    }

    .status-badge.success,
    .payment-badge.success {
        background: rgba(0, 212, 170, 0.2);
        color: #00d4aa;
    }

    .status-badge.warning {
        background: rgba(255, 196, 61, 0.2);
        color: #ffc43d;
    }

    .status-badge.info {
        background: rgba(116, 185, 255, 0.2);
        color: #74b9ff;
    }

    .status-badge.danger {
        background: rgba(255, 71, 87, 0.2);
        color: #ff4757;
    }

    .payment-badge.pending {
        background: rgba(255, 193, 7, 0.2);
        color: #ffc107;
    }

    /* ACTION BUTTONS */
    .action-cell {
        white-space: nowrap;
    }

    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 44px;
        height: 44px;
        border-radius: 12px;
        text-decoration: none;
        margin: 0 4px;
        transition: all 0.3s ease;
        font-size: 14px;
        border: none;
    }

    .btn.view {
        background: rgba(116, 185, 255, 0.2);
        color: #74b9ff;
        border: 2px solid rgba(116, 185, 255, 0.3);
    }

    .btn.view:hover {
        background: #74b9ff;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(116, 185, 255, 0.4);
    }

    .btn.edit {
        background: rgba(255, 196, 61, 0.2);
        color: #ffc43d;
        border: 2px solid rgba(255, 196, 61, 0.3);
    }

    .btn.edit:hover {
        background: #ffc43d;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(255, 196, 61, 0.4);
    }

    /* EMPTY STATE */
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #999;
    }

    .empty-state i {
        font-size: 64px;
        margin-bottom: 20px;
        opacity: 0.5;
    }

    .empty-state p {
        font-size: 18px;
        margin: 0;
    }

    /* PAGINATION */
    .pagination-wrapper {
        padding: 25px 30px;
        background: rgba(255, 255, 255, 0.8);
        border-top: 1px solid #f0f0f0;
        text-align: center;
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .page-header,
        .table-header {
            flex-direction: column;
            gap: 20px;
            text-align: center;
        }

        .table-actions {
            width: 100%;
            justify-content: center;
        }

        .orders-table {
            font-size: 14px;
            min-width: 700px;
        }

        .orders-table th,
        .orders-table td {
            padding: 14px 10px;
        }
    }
</style>

@endsection
