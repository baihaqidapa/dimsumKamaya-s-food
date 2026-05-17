@extends('admin.layout')

@section('content')

<div class="page-header">
    <div class="header-content">
        <h1>
            <i class="fas fa-edit"></i>
            Edit Produk
        </h1>
        <a href="/admin/products" class="back-btn">
            <i class="fas fa-arrow-left"></i>
            Kembali
        </a>
    </div>
</div>

<div class="form-container">
    <form action="/admin/products/{{ $product->id }}" method="POST" enctype="multipart/form-data" class="product-form">
        @csrf
        @method('PUT')

        <!-- PRODUCT IMAGE PREVIEW -->
        <div class="image-preview-section">
            <div class="current-image">
                <img src="{{ asset('storage/products/'.$product->image) }}" alt="{{ $product->name }}">
                <span>Gambar Saat Ini</span>
            </div>

            <div class="file-input-wrapper">
                <label for="image" class="file-label">
                    <i class="fas fa-camera"></i>
                    Ganti Gambar
                </label>
                <input type="file" name="image" id="image" accept="image/*" class="file-input">
            </div>
        </div>

        <!-- FORM FIELDS -->
        <div class="form-grid">
            <div class="form-group">
                <label>Nama Produk</label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}"
                       placeholder="Masukkan nama produk" required>
                @error('name')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label>Kategori</label>
                <select name="category_id" required>
                    <option value="">Pilih Kategori</option>
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}" {{ old('category_id', $product->category_id) == $c->id ? 'selected' : '' }}>
                            {{ $c->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label>Harga (Rp)</label>
                <input type="number" name="price" value="{{ old('price', $product->price) }}"
                       min="0" step="1000" placeholder="0" required>
                @error('price')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label>Stock</label>
                <input type="number" name="stock" value="{{ old('stock', $product->stock) }}"
                       min="0" placeholder="0" required>
                @error('stock')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <!-- ACTION BUTTONS -->
        <div class="form-actions">
            <button type="submit" class="btn primary">
                <i class="fas fa-save"></i>
                Update Produk
            </button>
            <a href="/admin/products" class="btn secondary">
                <i class="fas fa-times"></i>
                Batal
            </a>
        </div>
    </form>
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
        color: #ffc43d;
        font-size: 32px;
        background: rgba(255, 196, 61, 0.1);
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
        box-shadow: 0 5px 15px rgba(255, 107, 157, 0.3);
    }

    /* FORM CONTAINER */
    .form-container {
        background: rgba(255, 255, 255, 0.95);
        padding: 35px;
        border-radius: 20px;
        box-shadow: 0 15px 50px rgba(0,0,0,0.1);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(255,255,255,0.3);
        max-width: 800px;
        margin: 0 auto;
    }

    .product-form {
        display: flex;
        flex-direction: column;
        gap: 25px;
    }

    /* IMAGE PREVIEW */
    .image-preview-section {
        display: grid;
        grid-template-columns: 1fr auto;
        gap: 25px;
        align-items: center;
    }

    .current-image {
        text-align: center;
    }

    .current-image img {
        width: 120px;
        height: 120px;
        object-fit: cover;
        border-radius: 16px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        margin-bottom: 10px;
    }

    .current-image span {
        font-size: 14px;
        color: #666;
        font-weight: 500;
    }

    .file-input-wrapper {
        position: relative;
    }

    .file-label {
        display: block;
        background: linear-gradient(45deg, #ff6b9d, #ffc43d);
        color: white;
        padding: 20px 25px;
        border-radius: 16px;
        text-align: center;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 5px 20px rgba(255, 107, 157, 0.3);
    }

    .file-label:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 30px rgba(255, 107, 157, 0.4);
    }

    .file-input {
        display: none;
    }

    /* FORM GRID */
    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 25px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
    }

    .form-group label {
        font-weight: 600;
        color: #333;
        margin-bottom: 8px;
        font-size: 15px;
    }

    .form-group input,
    .form-group select {
        padding: 15px 18px;
        border: 2px solid #e9ecef;
        border-radius: 12px;
        font-size: 16px;
        transition: all 0.3s ease;
        background: rgba(255, 255, 255, 0.8);
        backdrop-filter: blur(10px);
    }

    .form-group input:focus,
    .form-group select:focus {
        outline: none;
        border-color: #ffc43d;
        box-shadow: 0 0 0 3px rgba(255, 196, 61, 0.1);
        transform: translateY(-1px);
    }

    /* ERROR */
    .error {
        color: #ff4757;
        font-size: 13px;
        margin-top: 6px;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .error::before {
        content: '⚠️';
        font-size: 14px;
    }

    /* ACTION BUTTONS */
    .form-actions {
        display: flex;
        gap: 15px;
        justify-content: flex-end;
        padding-top: 20px;
        border-top: 1px solid #f0f0f0;
        margin-top: 20px;
    }

    .btn {
        padding: 15px 30px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 16px;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 10px;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
    }

    .btn.primary {
        background: linear-gradient(45deg, #ff6b9d, #ffc43d);
        color: white;
        box-shadow: 0 5px 20px rgba(255, 107, 157, 0.3);
    }

    .btn.primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 30px rgba(255, 107, 157, 0.4);
    }

    .btn.secondary {
        background: rgba(255, 107, 157, 0.1);
        color: #ff6b9d;
        border: 2px solid rgba(255, 107, 157, 0.2);
    }

    .btn.secondary:hover {
        background: #ff6b9d;
        color: white;
        transform: translateY(-2px);
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .header-content {
            flex-direction: column;
            gap: 20px;
            text-align: center;
        }

        .form-grid {
            grid-template-columns: 1fr;
            gap: 20px;
        }

        .image-preview-section {
            grid-template-columns: 1fr;
            text-align: center;
        }

        .form-actions {
            flex-direction: column;
        }

        .form-container {
            padding: 25px 20px;
            margin: 0 10px;
        }
    }

    @media (max-width: 480px) {
        .page-header h1 {
            font-size: 24px;
        }

        .current-image img {
            width: 100px;
            height: 100px;
        }
    }
</style>

@endsection
