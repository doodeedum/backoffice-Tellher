
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TellHer - Catatan Menstruasi</title>
</head>
<body>

    <h1>TellHer</h1>
    <h2>Catatan Menstruasi</h2>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <h3>Tambah Catatan</h3>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('period-records.store') }}" method="POST">
        @csrf

        <label>Tanggal Mulai:</label>
        <input type="date" name="start_date" required>

        <br><br>

        <label>Tanggal Selesai:</label>
        <input type="date" name="end_date">

        <br><br>

        <label>Catatan:</label>
        <textarea name="notes"></textarea>

        <br><br>

        <button type="submit">Simpan Catatan</button>
    </form>

    <hr>

    <h3>Riwayat Menstruasi</h3>

    @forelse ($records as $record)
        <div>
            <p>Mulai: {{ $record->start_date }}</p>
            <p>Selesai: {{ $record->end_date ?? '-' }}</p>
            <p>Catatan: {{ $record->notes ?? '-' }}</p>
        </div>
        <hr>
    @empty
        <p>Belum ada catatan menstruasi.</p>
    @endforelse

</body>
</html>
