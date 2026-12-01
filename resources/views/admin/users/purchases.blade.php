
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pembelian - TellHer Admin</title>

    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Newsreader:wght@400;500&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #FAF8F5;
            color: #34312F;
            font-family: 'Manrope', sans-serif;
            padding: 35px;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        .back {
            display: inline-block;
            text-decoration: none;
            color: #C58E9A;
            font-weight: 700;
            margin-bottom: 25px;
        }

        .back:hover {
            color: #a86e7e;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 30px;
        }

        .header h1 {
            font-family: 'Newsreader', serif;
            font-size: 35px;
            font-weight: 500;
        }

        .header p {
            color: #888;
            font-size: 13px;
            margin-top: 6px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            border: 1px solid #eee7e3;
            padding: 25px;
            border-radius: 16px;
        }

        .stat-card p {
            color: #888;
            font-size: 13px;
            margin-bottom: 10px;
        }

        .stat-card h2 {
            font-size: 27px;
        }

        .section {
            background: white;
            border: 1px solid #eee7e3;
            border-radius: 16px;
            padding: 25px;
            margin-bottom: 25px;
        }

        .section-title {
            font-size: 18px;
            margin-bottom: 20px;
            font-weight: 800;
        }

        .order-card {
            border: 1px solid #eee7e3;
            border-radius: 14px;
            padding: 22px;
            margin-bottom: 20px;
        }

        .order-header {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 18px;
        }

        .order-header h3 {
            font-size: 16px;
            margin-bottom: 5px;
        }

        .order-header p {
            color: #888;
            font-size: 12px;
        }

        .status {
            padding: 7px 12px;
            border-radius: 30px;
            background: #F4E8EA;
            color: #A36D7B;
            font-size: 12px;
            font-weight: 700;
            display: inline-block;
        }

        .product-table {
            width: 100%;
            border-collapse: collapse;
        }

        .product-table th,
        .product-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #f1eeeb;
            font-size: 13px;
        }

        .product-table th {
            color: #999;
            font-size: 11px;
            text-transform: uppercase;
        }

        .product-table td:last-child,
        .product-table th:last-child {
            text-align: right;
        }

        .order-summary {
            margin-top: 18px;
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 7px;
            font-size: 13px;
            color: #777;
        }

        .order-summary .total {
            color: #34312F;
            font-size: 17px;
            font-weight: 800;
            margin-top: 5px;
        }

        .empty {
            text-align: center;
            padding: 55px 20px;
            color: #999;
        }

        .empty .icon {
            font-size: 40px;
            margin-bottom: 12px;
        }

        .empty p {
            font-size: 14px;
        }

        @media(max-width: 700px) {
            body {
                padding: 18px;
            }

            .header h1 {
                font-size: 28px;
            }

            .stats {
                grid-template-columns: 1fr;
            }

            .section {
                padding: 15px;
            }

            .order-card {
                padding: 15px;
                overflow-x: auto;
            }

            .product-table {
                min-width: 550px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <a href="{{ route('admin.users.index') }}" class="back">
        ← Kembali ke Pengguna
    </a>

    <div class="header">
        <div>
            <h1>Riwayat Pembelian</h1>
            <p>Detail transaksi dan produk yang dibeli pengguna.</p>
        </div>
    </div>

    <!-- Informasi pengguna -->
    <div class="section">
        <div class="section-title">Informasi Pengguna</div>

        <div style="display:flex;flex-direction:column;gap:10px;">
            <div>
                <span style="color:#999;font-size:12px;">Nama</span>
                <p style="font-weight:700;margin-top:4px;">
                    {{ $user->name }}
                </p>
            </div>

            <div>
                <span style="color:#999;font-size:12px;">Email</span>
                <p style="margin-top:4px;">
                    {{ $user->email }}
                </p>
            </div>
        </div>
    </div>

    <!-- Statistik -->
    <div class="stats">

        <div class="stat-card">
            <p>Total Transaksi</p>
            <h2>{{ $totalTransactions }}</h2>
        </div>

        <div class="stat-card">
            <p>Total Belanja</p>
            <h2>
                Rp {{ number_format($totalSpent, 0, ',', '.') }}
            </h2>
        </div>

    </div>

    <!-- Daftar pembelian -->
    <div class="section">

        <div class="section-title">
            Daftar Pesanan
        </div>

        @forelse($orders as $order)

            <div class="order-card">

                <div class="order-header">
                    <div>
                        <h3>Pesanan #{{ $order->id }}</h3>

                        <p>
                            {{ $order->created_at
                                ? \Carbon\Carbon::parse($order->created_at)->format('d M Y, H:i')
                                : '-' }}
                        </p>
                    </div>

                    <span class="status">
                        {{ ucfirst(str_replace('_', ' ', $order->status ?? 'pending')) }}
                    </span>
                </div>

                <div style="margin-bottom:15px;font-size:13px;color:#777;">
                    @if(isset($order->recipient) && $order->recipient)
                        <p> penerima: {{ $order->recipient }}</p>
                    @endif

                    @if(isset($order->payment_method) && $order->payment_method)
                        <p style="margin-top:5px;">
                            Metode pembayaran: {{ $order->payment_method }}
                        </p>
                    @endif
                </div>

                <table class="product-table">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Jumlah</th>
                            <th>Harga</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($order->items as $item)
                            <tr>
                                <td>
                                    {{ $item->product_name ?? 'Produk' }}
                                </td>

                                <td>
                                    {{ $item->quantity }}
                                </td>

                                <td>
                                    Rp {{ number_format($item->price, 0, ',', '.') }}
                                </td>

                                <td>
                                    Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="text-align:center;color:#999;">
                                    Tidak ada rincian produk.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="order-summary">

                    @if(isset($order->discount) && $order->discount > 0)
                        <div>
                            Diskon:
                            - Rp {{ number_format($order->discount, 0, ',', '.') }}
                        </div>
                    @endif

                    @if(isset($order->shipping))
                        <div>
                            Ongkir:
                            Rp {{ number_format($order->shipping, 0, ',', '.') }}
                        </div>
                    @endif

                    <div class="total">
                        Total:
                        Rp {{ number_format($order->total_price, 0, ',', '.') }}
                    </div>

                </div>

            </div>

        @empty

            <div class="empty">
                <div class="icon">🛍️</div>
                <p>Pengguna ini belum memiliki riwayat pembelian.</p>
            </div>

        @endforelse

    </div>

</div>

</body>
</html>
