@extends('admin.layouts.app')

@section('title', 'Produk HerShop')
@section('page-heading', 'Produk HerShop')

@section('styles')
<style>
    /* MODAL KONFIRMASI HAPUS */
    .product-delete-overlay {
        position: fixed;
        inset: 0;
        background: rgba(42, 33, 36, .45);
        backdrop-filter: blur(3px);
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 20px;
        z-index: 9999;
        opacity: 0;
        visibility: hidden;
        transition: .25s ease;
    }

    .product-delete-overlay.show {
        opacity: 1;
        visibility: visible;
    }

    .product-delete-modal {
        background: #fffdfc;
        width: 100%;
        max-width: 420px;
        border-radius: 20px;
        padding: 32px;
        box-shadow: 0 20px 60px rgba(40, 25, 30, .15);
        text-align: center;
        transform: translateY(20px) scale(.97);
        transition: .25s ease;
    }

    .product-delete-overlay.show .product-delete-modal {
        transform: translateY(0) scale(1);
    }

    .product-delete-icon {
        width: 64px;
        height: 64px;
        background: #fbebed;
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        font-size: 26px;
        color: #925d68;
    }

    .product-delete-title {
        font: 700 23px 'Playfair Display', Georgia, serif;
        color: #51464a;
        margin-bottom: 10px;
    }

    .product-delete-description {
        font-size: 13px;
        line-height: 1.7;
        color: #91878a;
        margin-bottom: 26px;
    }

    .product-delete-actions {
        display: flex;
        gap: 12px;
    }

    .product-delete-cancel,
    .product-delete-confirm {
        flex: 1;
        padding: 12px 15px;
        border-radius: 10px;
        border: none;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: .2s;
    }

    .product-delete-cancel {
        background: #f5f1f0;
        color: #71686b;
    }

    .product-delete-cancel:hover {
        background: #ebe4e2;
    }

    .product-delete-confirm {
        background: #925d68;
        color: white;
    }

    .product-delete-confirm:hover {
        background: #774954;
    }

    @media (max-width: 700px) {
        .product-delete-modal {
            padding: 26px 22px;
        }
    }
</style>
@endsection

@section('content')

<div class="content-card">

    {{-- Header Produk --}}
    <div style="display: flex; justify-content: space-between; align-items: center; gap: 15px; flex-wrap: wrap;">

        <div>
            <h2 style="font-size: 18px; color: #55434b; margin-bottom: 7px;">
                Daftar Produk
            </h2>

            <p style="font-size: 13px; color: #a69aa0;">
                Kelola produk HerShop yang tersimpan di database TellHer.
            </p>
        </div>

        {{-- Tombol Tambah --}}
        <a href="{{ route('admin.products.create') }}" class="btn-primary">
            + Tambah Produk
        </a>

    </div>

    {{-- Pesan berhasil --}}
    @if (session('success'))
        <div class="success-message" style="margin-top: 20px;">
            {{ session('success') }}
        </div>
    @endif

    {{-- Pesan error --}}
    @if ($errors->any())
        <div style="background: #fff0f2; color: #c05c70; padding: 13px; border-radius: 9px; margin-top: 20px;">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- Informasi jumlah produk --}}
    <div style="margin-top: 25px; margin-bottom: 15px; color: #8d7b84; font-size: 13px;">
        Total produk:
        <strong style="color: #bd6385;">
            {{ $products->count() }} produk
        </strong>
    </div>

    {{-- Tabel Produk --}}
    <div style="overflow-x: auto;">

        <table>
            <thead>
                <tr>
                    <th style="width: 55px;">No</th>
                    <th>Nama Produk</th>
                    <th>Deskripsi</th>
                    <th style="width: 150px;">Harga</th>
                    <th style="width: 90px;">Stok</th>
                    <th style="width: 150px;">Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($products as $product)

                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            <strong style="color: #55434b;">
                                {{ $product->name }}
                            </strong>
                        </td>

                        <td>
                            {{ $product->description ?: '-' }}
                        </td>

                        <td>
                            Rp{{ number_format($product->price, 0, ',', '.') }}
                        </td>

                        <td>
                            {{ $product->stock }}
                        </td>

                        <td>
                            <div style="display: flex; align-items: center; gap: 10px;">

                                {{-- Tombol Edit --}}
                                <a
                                    href="{{ route('admin.products.edit', $product->id) }}"
                                    class="btn-edit"
                                >
                                    Edit
                                </a>

                                {{-- Tombol Hapus --}}
                                <button
                                    type="button"
                                    class="btn-delete"
                                    onclick="openProductDeleteModal('{{ route('admin.products.destroy', $product->id) }}')"
                                >
                                    Hapus
                                </button>

                            </div>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="6" style="text-align: center; padding: 35px;">
                            Belum ada produk yang tersedia.
                        </td>
                    </tr>

                @endforelse

            </tbody>
        </table>

    </div>

</div>

{{-- MODAL KONFIRMASI HAPUS --}}
<div class="product-delete-overlay" id="productDeleteOverlay">

    <div class="product-delete-modal">

        <div class="product-delete-icon">
            ♡
        </div>

        <h2 class="product-delete-title">
            Hapus Produk?
        </h2>

        <p class="product-delete-description">
            Produk ini akan dihapus dari HerShop.
            Kamu yakin ingin melanjutkan?
        </p>

        <div class="product-delete-actions">

            <button
                type="button"
                class="product-delete-cancel"
                onclick="closeProductDeleteModal()"
            >
                Batal
            </button>

            <button
                type="button"
                class="product-delete-confirm"
                onclick="confirmProductDelete()"
            >
                Ya, Hapus
            </button>

        </div>

    </div>

</div>

{{-- FORM DELETE TERSEMBUNYI --}}
<form id="productDeleteForm" method="POST" style="display:none;">
    @csrf
    @method('DELETE')
</form>

<script>
    let productDeleteUrl = '';

    function openProductDeleteModal(url) {
        productDeleteUrl = url;

        document.getElementById('productDeleteOverlay')
            .classList.add('show');

        document.body.style.overflow = 'hidden';
    }

    function closeProductDeleteModal() {
        document.getElementById('productDeleteOverlay')
            .classList.remove('show');

        document.body.style.overflow = '';

        productDeleteUrl = '';
    }

    function confirmProductDelete() {
        if (!productDeleteUrl) return;

        const form = document.getElementById('productDeleteForm');

        form.action = productDeleteUrl;
        form.submit();
    }

    document.getElementById('productDeleteOverlay')
        .addEventListener('click', function(event) {
            if (event.target === this) {
                closeProductDeleteModal();
            }
        });

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeProductDeleteModal();
        }
    });
</script>

@endsection
