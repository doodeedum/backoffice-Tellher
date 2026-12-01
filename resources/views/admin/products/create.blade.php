@extends('admin.layouts.app')

@section('content')

<style>
    .create-product-wrapper {
        max-width: 850px;
        margin: 30px auto;
        padding: 10px;
    }

    .create-product-card {
        background: #fff;
        border-radius: 18px;
        padding: 32px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.04);
        border: 1px solid #eee;
    }

    .create-product-title {
        font-size: 26px;
        font-weight: 700;
        color: #292929;
        margin-bottom: 8px;
    }

    .create-product-subtitle {
        color: #888;
        margin-bottom: 28px;
        font-size: 14px;
    }

    .create-form-group {
        margin-bottom: 22px;
    }

    .create-form-group label {
        display: block;
        margin-bottom: 9px;
        font-weight: 600;
        color: #444;
        font-size: 14px;
    }

    .create-form-group input,
    .create-form-group textarea {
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

    .create-form-group input:focus,
    .create-form-group textarea:focus {
        border-color: #d88ca7;
        box-shadow: 0 0 0 3px rgba(216,140,167,0.12);
    }

    .create-form-group textarea {
        min-height: 120px;
        resize: vertical;
    }

    .create-form-buttons {
        display: flex;
        gap: 12px;
        margin-top: 28px;
    }

    .create-btn-save {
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

    .create-btn-save:hover {
        background: #c87895;
    }

    .create-btn-cancel {
        background: #f3f3f3;
        color: #555;
        padding: 13px 24px;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 600;
        font-size: 14px;
    }

    .create-btn-cancel:hover {
        background: #e9e9e9;
    }

    .create-error-box {
        background: #fff0f0;
        color: #c0392b;
        padding: 15px;
        border-radius: 10px;
        margin-bottom: 20px;
    }
</style>

<div class="create-product-wrapper">

    <div class="create-product-card">

        <h1 class="create-product-title">Tambah Produk HerShop</h1>
        <p class="create-product-subtitle">
            Tambahkan produk baru yang akan tersedia di HerShop.
        </p>

        @if ($errors->any())
            <div class="create-error-box">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('admin.products.store') }}" method="POST">
            @csrf

            <div class="create-form-group">
                <label>Nama Produk</label>
                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Masukkan nama produk"
                    required
                >
            </div>

            <div class="create-form-group">
                <label>Deskripsi Produk</label>
                <textarea
                    name="description"
                    placeholder="Masukkan deskripsi produk"
                >{{ old('description') }}</textarea>
            </div>

            <div class="create-form-group">
                <label>Harga Produk (Rp)</label>
                <input
                    type="number"
                    name="price"
                    min="0"
                    value="{{ old('price') }}"
                    placeholder="Masukkan harga produk"
                    required
                >
            </div>

            <div class="create-form-group">
                <label>Stok Produk</label>
                <input
                    type="number"
                    name="stock"
                    min="0"
                    value="{{ old('stock') }}"
                    placeholder="Masukkan jumlah stok"
                    required
                >
            </div>

            <div class="create-form-buttons">
                <button type="submit" class="create-btn-save">
                    Simpan Produk
                </button>

                <a href="{{ route('admin.products.index') }}" class="create-btn-cancel">
                    Batal
                </a>
            </div>

        </form>

    </div>

</div>

@endsection
