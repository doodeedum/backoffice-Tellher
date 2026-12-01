<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Artikel - TellHer Admin</title>

    <link rel="icon" type="image/png" href="{{ asset('tellher-logo.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('tellher-logo.png') }}">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #FAF8F5;
            color: #333;
        }

        .container {
            max-width: 850px;
            margin: 40px auto;
            padding: 20px;
        }

        .card {
            background: white;
            padding: 35px;
            border-radius: 18px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.04);
        }

        h1 {
            margin-top: 0;
            font-size: 28px;
        }

        .subtitle {
            color: #888;
            margin-bottom: 30px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 10px;
        }

        input, select, textarea {
            width: 100%;
            padding: 14px;
            border: 1px solid #ddd;
            border-radius: 10px;
            margin-bottom: 22px;
            font-size: 14px;
            font-family: inherit;
            outline: none;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #D98EAD;
        }

        textarea {
            min-height: 280px;
            resize: vertical;
            line-height: 1.7;
        }

        .buttons {
            display: flex;
            gap: 12px;
            justify-content: flex-end;
        }

        .btn {
            padding: 12px 20px;
            border: none;
            border-radius: 10px;
            text-decoration: none;
            font-weight: bold;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-save {
            background: #D98EAD;
            color: white;
        }

        .btn-save:hover {
            background: #C77899;
        }

        .btn-back {
            background: #eee;
            color: #444;
        }

        .error {
            color: #C0392B;
            background: #FDECEC;
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        @media(max-width:600px) {
            .container {
                margin: 15px auto;
            }

            .card {
                padding: 22px;
            }

            .buttons {
                flex-direction: column;
            }

            .btn {
                text-align: center;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card">

        <h1>Edit Artikel</h1>
        <p class="subtitle">Perbarui informasi dan isi artikel TellHer.</p>

        @if ($errors->any())
            <div class="error">
                <ul style="margin:0; padding-left:20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.articles.update', $article->article_id) }}" method="POST">
            @csrf
            @method('PUT')

            <label for="title">Judul Artikel</label>
            <input
                type="text"
                id="title"
                name="title"
                value="{{ old('title', $article->title) }}"
                required
            >

            <label for="category">Kategori</label>
            <input
                type="text"
                id="category"
                name="category"
                value="{{ old('category', $article->category) }}"
                required
            >

            <label for="content">Isi Artikel</label>
            <textarea
                id="content"
                name="content"
                required
            >{{ old('content', $article->content) }}</textarea>

            <div class="buttons">
                <a href="{{ route('admin.articles.index') }}" class="btn btn-back">
                    Batal
                </a>

                <button type="submit" class="btn btn-save">
                    Simpan Perubahan
                </button>
            </div>
        </form>

    </div>
</div>

</body>
</html>