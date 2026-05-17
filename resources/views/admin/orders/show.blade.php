@extends('admin.layout')

@section('content')

<div class="page-header">
    <div class="header-content">
        <h1>
            <i class="fas fa-file-invoice-dollar"></i>
            Detail Pesanan #{{ $order->order_code }}
        </h1>
        <a href="/admin/orders" class="back-btn">
            <i class="fas fa-arrow-left"></i>
            Kembali
        </a>
    </div>
</div>

<div class="order-detail-container">
    <!-- ORDER INFO -->
    <div class="order-info-card">
        <div class="order-header">
            <div class="order-status {{ $order->status == 'Selesai' ? 'success' : ($order->status == 'Dibatalkan' ? 'danger' : ($order->status == 'Dikirim' ? 'info' : 'warning')) }}">
                <i class="fas fa-circle"></i>
                {{ ucfirst($order->status) }}
            </div>
            <div class="order-code">#{{ $order->order_code }}</div>
        </div>

        <div class="customer-details">
            <div class="detail-group">
                <i class="fas fa-user"></i>
                <div>
                    <label>Pelanggan</label>
                    <span>{{ $order->nama }}</span>
                </div>
            </div>
            <div class="detail-group">
                <i class="fas fa-phone"></i>
                <div>
                    <label>No HP</label>
                    <span>{{ $order->no_hp }}</span>
                </div>
            </div>
            <div class="detail-group">
                <i class="fas fa-map-marker-alt"></i>
                <div>
                    <label>Alamat</label>
                    <span>{{ $order->alamat }}</span>
                </div>
            </div>
        </div>

        <div class="order-total">
            <div class="total-label">Total Belanja</div>
            <div class="total-price">Rp {{ number_format($order->total_price) }}</div>
        </div>
    </div>

    <!-- PRODUCTS TABLE -->
    <div class="products-section">
        <h3 class="section-title">
            <i class="fas fa-boxes"></i>
            Daftar Produk ({{ $order->items->count() }} item)
        </h3>
        <div class="table-wrapper">
            <table class="items-table">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th class="qty-col">Qty</th>
                        <th class="price-col">Harga Satuan</th>
                        <th class="subtotal-col">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                    <tr>
                        <td class="product-name">
                            <div class="product-info">
                                <span>{{ $item->product->name }}</span>
                            </div>
                        </td>
                        <td>
                            <span class="category-tag">{{ $item->product->category->name ?? '-' }}</span>
                        </td>
                        <td class="qty-col">{{ $item->quantity }}x</td>
                        <td class="price-col">Rp {{ number_format($item->price) }}</td>
                        <td class="subtotal-col">
                            <strong>Rp {{ number_format($item->quantity * $item->price) }}</strong>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- PAYMENT PROOF -->
    <div class="payment-section">
        <h3 class="section-title">
            <i class="fas fa-receipt"></i>
            Bukti Pembayaran
        </h3>
        @if($order->payment_proof)
            <div class="payment-proof">
                <img src="{{ asset('storage/payments/'.$order->payment_proof) }}" alt="Bukti Pembayaran">
                <div class="proof-actions">
                    <a href="{{ asset('storage/payments/'.$order->payment_proof) }}" target="_blank" class="btn view">
                        <i class="fas fa-expand"></i> Lihat Besar
                    </a>
                </div>
            </div>
        @else
            <div class="no-proof">
                <i class="fas fa-upload"></i>
                <p>Belum ada bukti pembayaran</p>
            </div>
        @endif
    </div>

    <!-- UPDATE STATUS -->
    <div class="status-section">
        <h3 class="section-title">
            <i class="fas fa-cog"></i>
            Update Status Pesanan
        </h3>
        <form method="POST" action="/admin/orders/{{ $order->id }}/update" class="status-form">
            @csrf
            <div class="status-selector">
                <select name="status" required>
                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="diproses" {{ $order->status == 'diproses' ? 'selected' : '' }}>Diproses</option>
                    <option value="dikirim" {{ $order->status == 'dikirim' ? 'selected' : '' }}>Dikirim</option>
                    <option value="selesai" {{ $order->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
                <button type="submit" class="btn primary">
                    <i class="fas fa-save"></i>
                    Update Status
                </button>
            </div>
        </form>
    </div>
</div>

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
    }

    .header-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
    }

    .page-header h1 {
        margin: 0;
        font-size: 28px;
        font-weight: 700;
        color: #333;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .page-header h1 i {
        color: #ff6b9d;
        font-size: 32px;
        background: rgba(255, 107, 157, 0.1);
        padding: 8px;
        border-radius: 12px;
    }

    .back-btn {
        background: rgba(255, 107, 157, 0.1);
        color: #ff6b9d;
        padding: 12px 20px;
        border-radius: 12px;
        text-decoration: none;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
        border: 2px solid rgba(255, 107, 157, 0.2);
    }

    .back-btn:hover {
        background: #ff6b9d;
        color: white;
        transform: translateY(-2px);
    }

    /* MAIN CONTAINER */
    .order-detail-container {
        display: grid;
        gap: 30px;
    }

    /* ORDER INFO CARD */
    .order-info-card {
        background: rgba(255, 255, 255, 0.95);
        padding: 30px;
        border-radius: 20px;
        box-shadow: 0 15px 50px rgba(0,0,0,0.1);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(255,255,255,0.3);
    }

    .order-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        padding-bottom: 20px;
        border-bottom: 2px solid #f0f0f0;
    }

    .order-status {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 10px 20px;
        border-radius: 25px;
        font-weight: 600;
        font-size: 14px;
    }

    .order-status.success { background: rgba(0,212,170,0.15); color: #00d4aa; }
    .order-status.warning { background: rgba(255,196,61,0.15); color: #ffc43d; }
    .order-status.info { background: rgba(116,185,255,0.15); color: #74b9ff; }
    .order-status.danger { background: rgba(255,71,87,0.15); color: #ff4757; }

    .order-status i { font-size: 10px; }

    .order-code {
        font-size: 24px;
        font-weight: 800;
        color: #ff6b9d;
        background: linear-gradient(45deg, #ff6b9d, #ffc43d);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .customer-details {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-bottom: 25px;
    }

    .detail-group {
        display: flex;
        align-items: flex-start;
        gap: 15px;
    }

    .detail-group i {
        color: #ffc43d;
        font-size: 22px;
        margin-top: 2px;
        flex-shrink: 0;
    }

    .detail-group label {
        display: block;
        color: #666;
        font-size: 14px;
        margin-bottom: 4px;
        font-weight: 500;
    }

    .detail-group span {
        font-weight: 600;
        color: #333;
        font-size: 16px;
        word-break: break-word;
    }

    .order-total {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 20px;
        background: linear-gradient(135deg, rgba(255,107,157,0.05) 0%, rgba(255,196,61,0.05) 100%);
        border-radius: 16px;
        border: 1px solid rgba(255,107,157,0.1);
    }

    .total-label {
        font-size: 18px;
        color: #666;
        font-weight: 500;
    }

    .total-price {
        font-size: 32px;
        font-weight: 800;
        color: #ff6b9d;
    }

    /* SECTION TITLES */
    .section-title {
        font-size: 22px;
        font-weight: 700;
        color: #333;
        margin: 0 0 20px 0;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .section-title i {
        color: #ff9f43;
        font-size: 24px;
    }

    /* PRODUCTS TABLE */
    .products-section .table-wrapper {
        background: rgba(255,255,255,0.7);
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 10px 40px rgba(0,0,0,0.08);
        border: 1px solid rgba(255,255,255,0.3);
    }

    .items-table {
        width: 100%;
        border-collapse: collapse;
    }

    .items-table th {
        background: linear-gradient(135deg, #ffc43d 0%, #ff9f43 100%);
        color: white;
        padding: 16px 20px;
        font-weight: 600;
        font-size: 14px;
        text-align: left;
    }

    .items-table td {
        padding: 18px 20px;
        border-bottom: 1px solid #f5f5f5;
    }

    .items-table tr:hover {
        background: rgba(255,196,61,0.05);
    }

    .product-name {
        font-weight: 600;
        color: #333;
    }

    .category-tag {
        background: rgba(255,107,157,0.1);
        color: #ff6b9d;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 500;
    }

    .qty-col, .price-col, .subtotal-col {
        text-align: right;
        font-weight: 600;
    }

    /* PAYMENT PROOF */
    .payment-section {
        background: rgba(255,255,255,0.95);
        padding: 30px;
        border-radius: 20px;
        box-shadow: 0 15px 50px rgba(0,0,0,0.1);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(255,255,255,0.3);
    }

    .payment-proof {
        text-align: center;
        position: relative;
    }

    .payment-proof img {
        max-width: 300px;
        max-height: 300px;
        border-radius: 16px;
        box-shadow: 0 15px 50px rgba(0,0,0,0.15);
        transition: transform 0.3s ease;
    }

    .payment-proof img:hover {
        transform: scale(1.02);
    }

    .proof-actions {
        margin-top: 15px;
    }

    .no-proof {
        text-align: center;
        padding: 40px 20px;
        color: #999;
    }

    .no-proof i {
        font-size: 48px;
        margin-bottom: 15px;
        opacity: 0.5;
    }

    /* STATUS UPDATE */
    .status-section {
        background: rgba(255,255,255,0.95);
        padding: 30px;
        border-radius: 20px;
        box-shadow: 0 15px 50px rgba(0,0,0,0.1);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(255,255,255,0.3);
    }

    .status-form {
        display: flex;
        gap: 15px;
        align-items: center;
        flex-wrap: wrap;
    }

    .status-selector {
        display: flex;
        gap: 15px;
        align-items: center;
        flex-wrap: wrap;
    }

    .status-selector select {
        padding: 15px 20px;
        border: 2px solid #e9ecef;
        border-radius: 12px;
        font-size: 16px;
        background: rgba(255,255,255,0.8);
        min-width: 200px;
        backdrop-filter: blur(10px);
    }

    .status-selector select:focus {
        outline: none;
        border-color: #00d4aa;
        box-shadow: 0 0 0 3px rgba(0,212,170,0.1);
    }

    .btn {
        padding: 15px 25px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 15px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
    }

    .btn.primary {
        background: linear-gradient(45deg, #00d4aa, #00b894);
        color: white;
        box-shadow: 0 5px 20px rgba(0,212,170,0.3);
    }

    .btn.primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 30px rgba(0,212,170,0.4);
    }

    .btn.view {
        background: rgba(116,185,255,0.2);
        color: #74b9ff;
        border: 2px solid rgba(116,185,255,0.3);
        padding: 12px 18px;
        font-size: 14px;
    }

    .btn.view:hover {
        background: #74b9ff;
        color: white;
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .header-content {
            flex-direction: column;
            gap: 20px;
            text-align: center;
        }

        .customer-details {
            grid-template-columns: 1fr;
        }

        .order-header {
            flex-direction: column;
            gap: 15px;
            text-align: center;
        }

        .status-form {
            flex-direction: column;
            align-items: stretch;
        }

        .status-selector {
            flex-direction: column;
        }

        .status-selector select {
            min-width: auto;
        }

        .order-total {
            flex-direction: column;
            gap: 10px;
            text-align: center;
        }
    }
</style>

@endsection
