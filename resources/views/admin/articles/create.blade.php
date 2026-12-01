@extends('admin.layouts.app')

@section('content')

<div style="padding: 30px; max-width: 900px; margin: auto;">

    <h1 style="font-size: 28px; margin-bottom: 8px;">
        Tambah Artikel
    </h1>

    <p style="color: #777; margin-bottom: 25px;">
        Tambahkan artikel edukasi baru untuk TellHer.
    </p>

    @if ($errors->any())
        <div style="background: #ffe5e5; padding: 15px; border-radius: 10px; margin-bottom: 20px; color: #b42318;">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div style="background: white; padding: 30px; border-radius: 15px; border: 1px solid #e5e5e5;">

        <form action="{{ route('admin.articles.store') }}" method="POST">
            @csrf

            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: bold; margin-bottom: 8px;">
                    Judul Artikel
                </label>

                <input
                    type="text"
                    name="title"
                    value="{{ old('title') }}"
                    placeholder="Masukkan judul artikel"
                    required
                    style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;"
                >
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: bold; margin-bottom: 8px;">
                    Kategori
                </label>

                <input
                    type="text"
                    name="category"
                    value="{{ old('category') }}"
                    placeholder="Contoh: Menstruasi, Kesehatan, Tips"
                    required
                    style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;"
                >
            </div>

            <div style="margin-bottom: 25px;">
                <label style="display: block; font-weight: bold; margin-bottom: 8px;">
                    Isi Artikel
                </label>

                <textarea
                    name="content"
                    rows="10"
                    placeholder="Tuliskan isi artikel di sini..."
                    required
                    style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; resize: vertical;"
                >{{ old('content') }}</textarea>
            </div>

            <div style="display: flex; gap: 12px;">

                <a
                    href="{{ route('admin.articles.index') }}"
                    style="padding: 12px 20px; text-decoration: none; background: #eee; color: #333; border-radius: 8px;"
                >
                    Kembali
                </a>

                <button
                    type="submit"
                    style="padding: 12px 20px; background: #d98ca8; color: white; border: none; border-radius: 8px; cursor: pointer;"
                >
                    Simpan Artikel
                </button>

            </div>

        </form>

    </div>

</div>

@endsection