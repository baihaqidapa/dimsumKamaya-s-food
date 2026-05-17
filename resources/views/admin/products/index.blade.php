@extends('admin.layout')

@section('content')

<div class="page-header">
    <div class="header-content">
        <h1>
            <i class="fas fa-box"></i>
            Data Produk
        </h1>
        <a href="/admin/products/create" class="add-btn">
            <i class="fas fa-plus"></i>
            Tambah Produk
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert success">
        <i class="fas fa-check-circle"></i>
        {{ session('success') }}
    </div>
@endif

<div class="table-wrapper">
    <table class="products-table">
        <thead>
            <tr>
                <th><i class="fas fa-image"></i> Gambar</th>
                <th><i class="fas fa-tag"></i> Nama</th>
                <th><i class="fas fa-layer-group"></i> Kategori</th>
                <th><i class="fas fa-dollar-sign"></i> Harga</th>
                <th><i class="fas fa-warehouse"></i> Stock</th>
                <th><i class="fas fa-cogs"></i> Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $p)
            <tr>
                <td class="image-cell">
                    <div class="product-image">
                        <img src="{{ asset('storage/products/'.$p->image) }}" alt="{{ $p->name }}">
                    </div>
                </td>
                <td>
                    <div class="product-name">{{ $p->name }}</div>
                </td>
                <td>
                    <span class="category-tag">{{ $p->category->name ?? '-' }}</span>
                </td>
                <td>
                    <span class="price">Rp {{ number_format($p->price) }}</span>
                </td>
                <td>
                    <span class="stock {{ $p->stock <= 5 ? 'low' : '' }}">
                        {{ $p->stock }}
                    </span>
                </td>
                <td class="action-cell">
                    <a href="/admin/products/{{ $p->id }}/edit" class="btn edit">
                        <i class="fas fa-edit"></i>
                    </a>

                    <form action="/admin/products/{{ $p->id }}" method="POST" class="delete-form">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn delete" onclick="return confirm('Yakin hapus produk ini?')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="empty-state">
                    <i class="fas fa-boxes"></i>
                    <p>Belum ada produk</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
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
        flex-wrap: wrap;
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

    .add-btn {
        background: linear-gradient(45deg, #ff6b9d, #ffc43d);
        color: white;
        padding: 12px 24px;
        border-radius: 12px;
        text-decoration: none;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(255, 107, 157, 0.3);
    }

    .add-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(255, 107, 157, 0.4);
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

    .alert.success i {
        font-size: 20px;
    }

    /* TABLE WRAPPER */
    .table-wrapper {
        background: rgba(255, 255, 255, 0.95);
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255,255,255,0.3);
    }

    .products-table {
        width: 100%;
        border-collapse: collapse;
    }

    .products-table th {
        background: linear-gradient(135deg, #ffc43d 0%, #ff9f43 100%);
        color: white;
        padding: 16px 15px;
        font-weight: 600;
        font-size: 14px;
        text-align: left;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .products-table th i {
        margin-right: 8px;
    }

    .products-table td {
        padding: 16px 15px;
        border-bottom: 1px solid #f5f5f5;
        vertical-align: middle;
    }

    .products-table tr:hover {
        background: rgba(255, 196, 61, 0.08);
    }

    /* IMAGE CELL */
    .image-cell {
        width: 100px;
    }

    .product-image {
        width: 60px;
        height: 60px;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        transition: transform 0.3s ease;
    }

    .product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .product-image:hover {
        transform: scale(1.1);
    }

    /* PRODUCT NAME */
    .product-name {
        font-weight: 600;
        color: #333;
        max-width: 200px;
    }

    /* CATEGORY TAG */
    .category-tag {
        background: rgba(255, 107, 157, 0.1);
        color: #ff6b9d;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 500;
    }

    /* PRICE */
    .price {
        font-weight: 700;
        color: #ff6b9d;
        font-size: 16px;
    }

    /* STOCK */
    .stock {
        padding: 6px 12px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 14px;
    }

    .stock {
        background: rgba(0, 212, 170, 0.15);
        color: #00d4aa;
    }

    .stock.low {
        background: rgba(255, 71, 87, 0.15);
        color: #ff4757;
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.7; }
    }

    /* ACTION BUTTONS */
    .action-cell {
        white-space: nowrap;
    }

    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 42px;
        height: 42px;
        border-radius: 10px;
        text-decoration: none;
        margin: 0 4px;
        transition: all 0.3s ease;
        font-size: 14px;
        border: none;
        cursor: pointer;
    }

    .btn.edit {
        background: rgba(255, 196, 61, 0.2);
        color: #ff9f43;
        border: 2px solid rgba(255, 196, 61, 0.3);
    }

    .btn.edit:hover {
        background: #ffc43d;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(255, 196, 61, 0.4);
    }

    .btn.delete {
        background: rgba(255, 71, 87, 0.15);
        color: #ff4757;
        border: 2px solid rgba(255, 71, 87, 0.3);
    }

    .btn.delete:hover {
        background: #ff4757;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(255, 71, 87, 0.4);
    }

    .delete-form {
        display: inline;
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

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .header-content {
            flex-direction: column;
            gap: 20px;
            text-align: center;
        }

        .products-table {
            font-size: 14px;
        }

        .products-table th,
        .products-table td {
            padding: 12px 8px;
        }

        .image-cell {
            width: 80px;
        }

        .product-image {
            width: 50px;
            height: 50px;
        }
    }
</style>

@endsection
