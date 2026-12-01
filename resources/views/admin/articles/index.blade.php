@extends('admin.layouts.app')

@section('title', 'Artikel Edukasi | TellHer')
@section('page-heading', 'Artikel Edukasi')

@section('styles')
<style>
    .articles-page {
        color: #393536;
    }

    .articles-heading {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        gap: 20px;
        margin-bottom: 26px;
        flex-wrap: wrap;
    }

    .articles-eyebrow {
        font-size: 11px;
        color: #925d68;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
        margin-bottom: 8px;
    }

    .articles-title {
        font: 700 30px 'Playfair Display', Georgia, serif;
    }

    .articles-description {
        color: #91878a;
        font-size: 13px;
        margin-top: 7px;
    }

    .articles-count {
        border: 1px solid #eee5e5;
        background: white;
        padding: 11px 15px;
        border-radius: 10px;
        font-size: 12px;
        color: #925d68;
        font-weight: 600;
    }

    .articles-add-btn {
        display: inline-block;
        background: #925d68;
        color: white;
        padding: 12px 18px;
        border-radius: 9px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 600;
        transition: .2s;
    }

    .articles-add-btn:hover {
        background: #774954;
        color: white;
    }

    .articles-success {
        background: #f0f8f1;
        color: #387746;
        border: 1px solid #d9eadb;
        padding: 14px 18px;
        border-radius: 10px;
        margin-bottom: 20px;
        font-size: 13px;
    }

    .articles-card {
        background: white;
        border: 1px solid #eee5e5;
        border-radius: 15px;
        box-shadow: 0 4px 18px rgba(71, 45, 51, .04);
        padding: 24px;
    }

    .articles-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 22px;
        flex-wrap: wrap;
    }

    .articles-card-title {
        font: 700 19px Georgia, serif;
    }

    .articles-card-description {
        color: #91878a;
        font-size: 12px;
        margin-top: 6px;
    }

    .articles-table-wrap {
        overflow-x: auto;
    }

    .articles-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 700px;
    }

    .articles-table th {
        text-align: left;
        background: #fbf8f7;
        color: #a19598;
        font-size: 10px;
        letter-spacing: .7px;
        text-transform: uppercase;
        padding: 14px 16px;
        border-bottom: 1px solid #eee5e5;
    }

    .articles-table td {
        padding: 17px 16px;
        border-bottom: 1px solid #f3eeee;
        font-size: 12px;
        color: #71686b;
    }

    .articles-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .articles-table tbody tr:hover {
        background: #fdfafa;
    }

    .articles-number {
        color: #a19598;
        width: 65px;
    }

    .articles-name {
        color: #51464a;
        font-weight: 600;
        min-width: 220px;
    }

    .articles-category {
        display: inline-block;
        background: #fbf0f2;
        color: #925d68;
        padding: 6px 10px;
        border-radius: 7px;
        font-size: 10px;
        font-weight: 600;
    }

    .articles-date {
        white-space: nowrap;
        color: #91878a;
    }

    /* TOMBOL EDIT */
    .articles-edit-btn {
        display: inline-block;
        background: #f3f0ff;
        color: #6c5a9b;
        border: 1px solid #e4ddf5;
        padding: 8px 12px;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: .2s;
        margin-right: 5px;
    }

    .articles-edit-btn:hover {
        background: #6c5a9b;
        color: white;
    }

    .articles-delete-btn {
        background: #fff1f1;
        color: #b44444;
        border: 1px solid #f0dada;
        padding: 8px 12px;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 600;
        cursor: pointer;
        transition: .2s;
    }

    .articles-delete-btn:hover {
        background: #b44444;
        color: white;
    }

    .articles-empty {
        text-align: center;
        padding: 45px 20px !important;
        color: #91878a !important;
    }

    .articles-empty-icon {
        width: 48px;
        height: 48px;
        border-radius: 15px;
        background: #fbf0f2;
        color: #925d68;
        display: grid;
        place-items: center;
        margin: 0 auto 14px;
        font-size: 20px;
    }

    .articles-empty-title {
        color: #51464a;
        font-weight: 600;
        margin-bottom: 6px;
    }

    .articles-empty-description {
        color: #a19598;
        font-size: 11px;
    }

    .articles-footer {
        font-size: 11px;
        color: #a49a9d;
        margin-top: 18px;
    }

    /* MODAL KONFIRMASI HAPUS */
    .delete-modal-overlay {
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

    .delete-modal-overlay.show {
        opacity: 1;
        visibility: visible;
    }

    .delete-modal {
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

    .delete-modal-overlay.show .delete-modal {
        transform: translateY(0) scale(1);
    }

    .delete-modal-icon {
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

    .delete-modal-title {
        font: 700 23px 'Playfair Display', Georgia, serif;
        color: #51464a;
        margin-bottom: 10px;
    }

    .delete-modal-description {
        font-size: 13px;
        line-height: 1.7;
        color: #91878a;
        margin-bottom: 26px;
    }

    .delete-modal-actions {
        display: flex;
        gap: 12px;
    }

    .delete-modal-cancel,
    .delete-modal-confirm {
        flex: 1;
        padding: 12px 15px;
        border-radius: 10px;
        border: none;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: .2s;
    }

    .delete-modal-cancel {
        background: #f5f1f0;
        color: #71686b;
    }

    .delete-modal-cancel:hover {
        background: #ebe4e2;
    }

    .delete-modal-confirm {
        background: #925d68;
        color: white;
    }

    .delete-modal-confirm:hover {
        background: #774954;
    }

    @media (max-width: 700px) {
        .articles-title {
            font-size: 26px;
        }

        .articles-card {
            padding: 17px;
        }

        .articles-table th,
        .articles-table td {
            padding: 13px 12px;
        }

        .delete-modal {
            padding: 26px 22px;
        }
    }
</style>
@endsection

@section('content')
<div class="articles-page">

    <div class="articles-heading">
        <div>
            <div class="articles-eyebrow">Pusat Informasi</div>

            <h1 class="articles-title">
                Artikel Edukasi
            </h1>

            <p class="articles-description">
                Kelola informasi dan edukasi kesehatan menstruasi TellHer.
            </p>
        </div>

        <div style="display:flex; align-items:center; gap:12px; flex-wrap:wrap;">
            <div class="articles-count">
                {{ $articles->count() }} Artikel
            </div>

            <a href="{{ route('admin.articles.create') }}"
               class="articles-add-btn">
                + Tambah Artikel
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="articles-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div style="background:#fff1f1;color:#b44444;border:1px solid #f0dada;padding:14px 18px;border-radius:10px;margin-bottom:20px;font-size:13px;">
            {{ session('error') }}
        </div>
    @endif

    <section class="articles-card">

        <div class="articles-card-header">
            <div>
                <h2 class="articles-card-title">
                    Daftar Artikel
                </h2>

                <p class="articles-card-description">
                    Artikel edukasi yang tersimpan dalam database TellHer.
                </p>
            </div>
        </div>

        <div class="articles-table-wrap">
            <table class="articles-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Judul Artikel</th>
                        <th>Kategori</th>
                        <th>Tanggal Dibuat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($articles as $article)
                        <tr>
                            <td class="articles-number">
                                {{ $loop->iteration }}
                            </td>

                            <td class="articles-name">
                                {{ $article->title ?? $article->judul ?? '-' }}
                            </td>

                            <td>
                                <span class="articles-category">
                                    {{ $article->category ?? $article->kategori ?? '-' }}
                                </span>
                            </td>

                            <td class="articles-date">
                                {{ $article->published_at
                                    ? \Carbon\Carbon::parse($article->published_at)->format('d M Y')
                                    : '-' }}
                            </td>

                            <td style="white-space:nowrap;">
                                <a href="{{ route('admin.articles.edit', $article->article_id) }}"
                                   class="articles-edit-btn">
                                    Edit
                                </a>

                                <button type="button"
                                        class="articles-delete-btn"
                                        onclick="openDeleteModal('{{ route('admin.articles.destroy', $article->article_id) }}')">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="articles-empty">
                                <div class="articles-empty-icon">✦</div>

                                <div class="articles-empty-title">
                                    Belum ada artikel edukasi
                                </div>

                                <div class="articles-empty-description">
                                    Artikel yang tersimpan akan ditampilkan di sini.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="articles-footer">
            Menampilkan {{ $articles->count() }} artikel dari database.
        </div>

    </section>

</div>

<!-- MODAL KONFIRMASI HAPUS -->
<div class="delete-modal-overlay" id="deleteModalOverlay">

    <div class="delete-modal">

        <div class="delete-modal-icon">
            ♡
        </div>

        <h2 class="delete-modal-title">
            Hapus Artikel?
        </h2>

        <p class="delete-modal-description">
            Artikel ini akan dihapus dari database TellHer.
            Kamu yakin ingin melanjutkan?
        </p>

        <div class="delete-modal-actions">

            <button type="button"
                    class="delete-modal-cancel"
                    onclick="closeDeleteModal()">
                Batal
            </button>

            <button type="button"
                    class="delete-modal-confirm"
                    onclick="confirmDelete()">
                Ya, Hapus
            </button>

        </div>

    </div>

</div>

<!-- FORM DELETE TERSEMBUNYI -->
<form id="deleteArticleForm" method="POST" style="display:none;">
    @csrf
    @method('DELETE')
</form>

<script>
    let deleteArticleUrl = '';

    function openDeleteModal(url) {
        deleteArticleUrl = url;

        document.getElementById('deleteModalOverlay')
            .classList.add('show');

        document.body.style.overflow = 'hidden';
    }

    function closeDeleteModal() {
        document.getElementById('deleteModalOverlay')
            .classList.remove('show');

        document.body.style.overflow = '';

        deleteArticleUrl = '';
    }

    function confirmDelete() {
        if (!deleteArticleUrl) return;

        const form = document.getElementById('deleteArticleForm');

        form.action = deleteArticleUrl;
        form.submit();
    }

    document.getElementById('deleteModalOverlay')
        .addEventListener('click', function(event) {
            if (event.target === this) {
                closeDeleteModal();
            }
        });

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeDeleteModal();
        }
    });
</script>
@endsection
