@extends('admin.layouts.app')

@section('content')

<style>
    .edit-product-wrapper {
        max-width: 850px;
        margin: 30px auto;
        padding: 10px;
    }

    .edit-product-card {
        background: #fff;
        border-radius: 18px;
        padding: 32px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.04);
        border: 1px solid #eee;
    }

    .edit-product-title {
        font-size: 26px;
        font-weight: 700;
        color: #292929;
        margin-bottom: 8px;
    }

    .edit-product-subtitle {
        color: #888;
        margin-bottom: 28px;
        font-size: 14px;
    }

    .edit-form-group {
        margin-bottom: 22px;
    }

    .edit-form-group label {
        display: block;
        margin-bottom: 9px;
        font-weight: 600;
        color: #444;
        font-size: 14px;
    }

    .edit-form-group input,
    .edit-form-group textarea {
        width: 100%;
        padding: 13px 15px;
        border: 1px solid #e5e5e5;
        border-radius: 10px;
        font-size: 14px;
        box-sizing: border-box;
        outline: none;
        transition: 0.2s;
        background: #fff;
    }

    .edit-form-group input:focus,
    .edit-form-group textarea:focus {
        border-color: #d88ca7;
        box-shadow: 0 0 0 3px rgba(216,140,167,0.12);
    }

    .edit-form-group textarea {
        min-height: 120px;
        resize: vertical;
    }

    .edit-form-buttons {
        display: flex;
        gap: 12px;
        margin-top: 28px;
    }

    .edit-btn-save {
        border: none;
        background: #d88ca7;
        color: white;
        padding: 13px 24px;
        border-radius: 10px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        font-size: 14px;
    }

    .edit-btn-save:hover {
        background: #c87895;
    }

    .edit-btn-cancel {
        background: #f3f3f3;
        color: #555;
        padding: 13px 24px;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 600;
        font-size: 14px;
    }

    .edit-btn-cancel:hover {
        background: #e9e9e9;
    }

    .edit-error-box {
        background: #fff0f0;
        color: #c0392b;
        padding: 15px;
        border-radius: 10px;
        margin-bottom: 20px;
    }
</style>

<div class="edit-product-wrapper">

    <div class="edit-product-card">

        <h1 class="edit-product-title">Edit Produk HerShop</h1>
        <p class="edit-product-subtitle">
            Perbarui informasi produk yang tersedia di HerShop.
        </p>

        @if ($errors->any())
            <div class="edit-error-box">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('admin.products.update', $product->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="edit-form-group">
                <label>Nama Produk</label>
                <input
                    type="text"
                    name="name"
                    value="{{ old('name', $product->name) }}"
                    required
                >
            </div>

            <div class="edit-form-group">
                <label>Deskripsi Produk</label>
                <textarea
                    name="description"
                >{{ old('description', $product->description) }}</textarea>
            </div>

            <div class="edit-form-group">
                <label>Harga Produk (Rp)</label>
                <input
                    type="number"
                    name="price"
                    value="{{ old('price', $product->price) }}"
                    min="0"
                    required
                >
            </div>

            <div class="edit-form-group">
                <label>Stok Produk</label>
                <input
                    type="number"
                    name="stock"
                    value="{{ old('stock', $product->stock) }}"
                    min="0"
                    required
                >
            </div>

            <div class="edit-form-buttons">
                <button type="submit" class="edit-btn-save">
                    Simpan Perubahan
                </button>

                <a href="{{ route('admin.products.index') }}" class="edit-btn-cancel">
                    Batal
                </a>
            </div>

        </form>

    </div>

</div>

@endsection
