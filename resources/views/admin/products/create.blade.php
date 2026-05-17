@extends('admin.layout')

@section('content')

<div class="page-header">
    <div class="header-content">
        <h1>
            <i class="fas fa-plus"></i>
            Tambah Produk Baru
        </h1>
        <a href="/admin/products" class="back-btn">
            <i class="fas fa-arrow-left"></i>
            Kembali ke List
        </a>
    </div>
</div>

<div class="form-container">
    <form action="/admin/products" method="POST" enctype="multipart/form-data" class="product-form">
        @csrf

        <!-- IMAGE UPLOAD -->
        <div class="image-upload-section">
            <div class="upload-area">
                <div class="upload-placeholder">
                    <i class="fas fa-cloud-upload-alt"></i>
                    <p>Klik untuk upload gambar produk</p>
                    <span>Format: JPG, PNG (Max: 5MB)</span>
                </div>
                <input type="file" name="image" id="image" accept="image/*" class="file-input" required>
                <div class="preview-container" id="preview"></div>
            </div>
        </div>

        <!-- FORM FIELDS -->
        <div class="form-grid">
            <div class="form-group">
                <label>Nama Produk</label>
                <input type="text" name="name" value="{{ old('name') }}"
                       placeholder="Contoh: Dimsum enak" required>
                @error('name')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label>Kategori</label>
                <select name="category_id" required>
                    <option value="">Pilih Kategori</option>
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}" {{ old('category_id') == $c->id ? 'selected' : '' }}>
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
                <input type="number" name="price" value="{{ old('price') }}"
                       min="0" step="1000" placeholder="1500000" required>
                @error('price')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label>Stock</label>
                <input type="number" name="stock" value="{{ old('stock') }}"
                       min="0" placeholder="10" required>
                @error('stock')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <!-- ACTION BUTTONS -->
        <div class="form-actions">
            <button type="submit" class="btn primary">
                <i class="fas fa-save"></i>
                Simpan Produk
            </button>
            <a href="/admin/products" class="btn secondary">
                <i class="fas fa-times"></i>
                Batal
            </a>
        </div>
    </form>
</div>

<script>
    // Image Preview
    document.getElementById('image').addEventListener('change', function(e) {
        const file = e.target.files[0];
        const preview = document.getElementById('preview');

        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.innerHTML = `
                    <div class="image-preview">
                        <img src="${e.target.result}" alt="Preview">
                        <button type="button" class="remove-preview" onclick="removePreview()">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                `;
            }
            reader.readAsDataURL(file);
        }
    });

    function removePreview() {
        document.getElementById('image').value = '';
        document.getElementById('preview').innerHTML = '';
    }
</script>

<style>
    /* PAGE HEADER - SAME AS EDIT */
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
        color: #00d4aa;
        font-size: 32px;
        background: rgba(0, 212, 170, 0.1);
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

    /* FORM CONTAINER - SAME AS EDIT */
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
        gap: 30px;
    }

    /* IMAGE UPLOAD */
    .image-upload-section {
        background: rgba(255, 196, 61, 0.05);
        padding: 25px;
        border-radius: 16px;
        border: 2px dashed rgba(255, 196, 61, 0.3);
        transition: all 0.3s ease;
    }

    .image-upload-section:hover {
        border-color: #ffc43d;
        background: rgba(255, 196, 61, 0.1);
    }

    .upload-area {
        position: relative;
    }

    .upload-placeholder {
        text-align: center;
        padding: 40px 20px;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .upload-placeholder:hover {
        transform: scale(1.02);
    }

    .upload-placeholder i {
        font-size: 48px;
        color: #ffc43d;
        margin-bottom: 15px;
        display: block;
    }

    .upload-placeholder p {
        margin: 0 0 8px 0;
        font-weight: 600;
        color: #333;
        font-size: 18px;
    }

    .upload-placeholder span {
        color: #666;
        font-size: 14px;
    }

    .image-preview {
        position: relative;
        display: inline-block;
        margin-top: 20px;
    }

    .image-preview img {
        width: 120px;
        height: 120px;
        object-fit: cover;
        border-radius: 16px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }

    .remove-preview {
        position: absolute;
        top: -8px;
        right: -8px;
        width: 32px;
        height: 32px;
        background: #ff4757;
        color: white;
        border: none;
        border-radius: 50%;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        box-shadow: 0 4px 15px rgba(255, 71, 87, 0.3);
        transition: all 0.3s ease;
    }

    .remove-preview:hover {
        transform: scale(1.1);
        box-shadow: 0 6px 20px rgba(255, 71, 87, 0.4);
    }

    .file-input {
        position: absolute;
        width: 100%;
        height: 100%;
        top: 0;
        left: 0;
        opacity: 0;
        cursor: pointer;
    }

    /* FORM GRID - SAME AS EDIT */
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
        border-color: #00d4aa;
        box-shadow: 0 0 0 3px rgba(0, 212, 170, 0.1);
        transform: translateY(-1px);
    }

    /* ERROR - SAME AS EDIT */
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

    /* ACTION BUTTONS - SAME AS EDIT */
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
        background: linear-gradient(45deg, #00d4aa, #00b894);
        color: white;
        box-shadow: 0 5px 20px rgba(0, 212, 170, 0.3);
    }

    .btn.primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 30px rgba(0, 212, 170, 0.4);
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

    /* RESPONSIVE - SAME AS EDIT */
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

        .form-actions {
            flex-direction: column;
        }

        .form-container {
            padding: 25px 20px;
            margin: 0 10px;
        }

        .upload-placeholder {
            padding: 30px 15px;
        }

        .upload-placeholder i {
            font-size: 40px;
        }
    }
</style>

@endsection
