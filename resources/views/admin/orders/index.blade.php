<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manajemen Pesanan | TellHer</title>

    {{-- FAVICON TELLHER --}}
    <link rel="icon" type="image/png" href="{{ asset('tellher-logo.png') }}">
    <link rel="shortcut icon" type="image/jpeg" href="{{ asset('tellher-logo.jpeg') }}">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #faf8f5;
            color: #443b3b;
            font-size: 13px;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 195px;
            background: white;
            border-right: 1px solid #eee5e2;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: fixed;
            height: 100vh;
        }

        .brand {
            padding: 25px 20px;
            border-bottom: 1px solid #eee5e2;
            font-size: 22px;
            font-weight: bold;
            color: #514343;
        }

        .brand span {
            font-size: 10px;
            background: #f3e7e1;
            padding: 4px 7px;
            border-radius: 5px;
            color: #9b7771;
            font-weight: normal;
        }

        .nav-title {
            padding: 20px;
            font-size: 10px;
            color: #9b9290;
        }

        .nav a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 13px 20px;
            margin: 3px 12px;
            text-decoration: none;
            color: #817674;
            border-radius: 9px;
        }

        .nav a:hover,
        .nav a.active {
            background: #f3dfe1;
            color: #a36d77;
        }

        .sidebar-bottom {
            border-top: 1px solid #eee5e2;
            padding: 15px 12px;
        }

        .sidebar-bottom a {
            display: block;
            padding: 12px;
            text-decoration: none;
            color: #817674;
        }

        .sidebar-bottom .logout {
            color: #c65b5b;
        }

        /* MAIN */
        .main {
            margin-left: 195px;
            width: calc(100% - 195px);
            padding: 30px;
        }

        .breadcrumb {
            font-size: 10px;
            color: #a59a97;
            margin-bottom: 10px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 25px;
            gap: 15px;
        }

        .header h1 {
            font-size: 27px;
            font-weight: normal;
            margin-bottom: 10px;
        }

        .header p {
            color: #9a8e8b;
            line-height: 1.6;
        }

        .header-button {
            background: white;
            border: 1px solid #e9dfdb;
            border-radius: 9px;
            padding: 12px 16px;
            color: #665a57;
            text-decoration: none;
            white-space: nowrap;
        }

        /* SUMMARY */
        .summary {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-bottom: 22px;
        }

        .summary-card {
            background: white;
            border: 1px solid #eee5e2;
            border-radius: 13px;
            padding: 22px;
        }

        .summary-card .label {
            display: inline-block;
            background: #f3dfe1;
            color: #a36d77;
            padding: 5px 9px;
            border-radius: 5px;
            font-size: 10px;
            margin-bottom: 15px;
        }

        .summary-card .number {
            font-size: 30px;
            margin-bottom: 8px;
        }

        .summary-card .description {
            color: #746966;
            margin-bottom: 12px;
        }

        .summary-card .small {
            color: #a59a97;
            font-size: 11px;
        }

        /* TABLE */
        .order-card {
            background: white;
            border: 1px solid #eee5e2;
            border-radius: 13px;
            overflow: hidden;
        }

        .toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 18px;
            border-bottom: 1px solid #eee5e2;
            flex-wrap: wrap;
        }

        .toolbar h2 {
            font-size: 16px;
            font-weight: normal;
        }

        .search {
            padding: 10px 13px;
            border: 1px solid #e9dfdb;
            border-radius: 8px;
            outline: none;
            width: 220px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1050px;
        }

        th {
            background: #fbf7f5;
            color: #9a8e8b;
            font-size: 10px;
            font-weight: normal;
            text-align: left;
            padding: 15px;
        }

        td {
            padding: 18px 15px;
            border-bottom: 1px solid #eee5e2;
            color: #665a57;
            vertical-align: top;
        }

        .order-id {
            font-weight: bold;
            color: #514343;
            margin-bottom: 5px;
        }

        .muted {
            color: #a59a97;
            font-size: 11px;
            margin-top: 5px;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 5px;
            background: #e5ecdf;
            color: #64785d;
            font-size: 10px;
            white-space: nowrap;
        }

        .status.pending {
            background: #f5eadb;
            color: #a17b4e;
        }

        .status.cancelled {
            background: #f4e0e0;
            color: #b66c6c;
        }

        .status.processing {
            background: #e5eaf5;
            color: #64789d;
        }

        .total {
            font-weight: bold;
            color: #514343;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #a59a97;
        }

        .footer {
            padding: 18px;
            color: #a59a97;
            font-size: 11px;
        }

        /* STATUS FORM */
        .status-form {
            display: flex;
            flex-direction: column;
            gap: 8px;
            min-width: 160px;
        }

        .status-select {
            width: 100%;
            padding: 9px 10px;
            border: 1px solid #e9dfdb;
            border-radius: 8px;
            background: white;
            color: #665a57;
            font-size: 12px;
            outline: none;
            cursor: pointer;
        }

        .status-select:focus {
            border-color: #c995a0;
        }

        .save-status {
            background: #c995a0;
            border: none;
            color: white;
            padding: 9px 12px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
        }

        .save-status:hover {
            background: #b77d8a;
        }

        .save-status:active {
            transform: scale(0.98);
        }

        .success-message {
            padding: 15px 18px;
            background: #e8f1e5;
            color: #627a59;
            border: 1px solid #d5e5cf;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .error-message {
            padding: 15px 18px;
            background: #f8e6e6;
            color: #ad6767;
            border: 1px solid #efd2d2;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        @media (max-width: 1000px) {
            .summary {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 700px) {
            .sidebar {
                width: 65px;
            }

            .brand {
                font-size: 15px;
                padding: 20px 10px;
            }

            .brand span,
            .nav-title {
                display: none;
            }

            .nav a {
                font-size: 0;
                padding: 15px 10px;
            }

            .sidebar-bottom a {
                font-size: 0;
            }

            .main {
                margin-left: 65px;
                width: calc(100% - 65px);
                padding: 18px;
            }

            .summary {
                grid-template-columns: 1fr;
            }

            .header {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>

<div class="layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div>
            <div class="brand">
                TellHer <span>ADMIN</span>
            </div>

            <div class="nav-title">CORE MENU</div>

            <nav class="nav">
                <a href="{{ route('admin.dashboard') }}">▦ Dashboard</a>

                <a href="{{ route('admin.users.index') }}">♙ Pengguna</a>

                <a href="{{ route('admin.articles.index') }}">▤ Artikel Edukasi</a>

                <a href="{{ route('admin.products.index') }}">▣ Produk HerShop</a>

                <a href="{{ route('admin.orders.index') }}" class="active">
                    ▧ Pesanan
                </a>
            </nav>
        </div>

        <div class="sidebar-bottom">
            <a href="{{ route('admin.profile.index') }}">
                ♙ Profil Admin
            </a>

            <a href="{{ route('admin.logout') }}" class="logout">
                ↪ Logout
            </a>
        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main">

        <div class="breadcrumb">
            HER SHOP E-COMMERCE HUB &nbsp; · &nbsp; OPERATIONAL LOGISTICS
        </div>

        <!-- HEADER -->
        <div class="header">
            <div>
                <h1>Manajemen Pesanan HerShop</h1>

                <p>
                    Kelola pesanan pelanggan, pembayaran, dan status pengiriman
                    dengan lebih mudah.
                </p>
            </div>

            <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">

                <a href="{{ route('admin.orders.create') }}"
                   class="header-button"
                   style="background:#c995a0;color:white;border-color:#c995a0;">
                    + Tambah Pesanan
                </a>

                <a href="#" class="header-button">
                    ↓ Ekspor Pesanan
                </a>

            </div>
        </div>

        <!-- NOTIFIKASI -->
        @if(session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="error-message">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="error-message">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <!-- SUMMARY -->
        <section class="summary">

            <div class="summary-card">
                <div class="label">TOTAL PESANAN</div>

                <div class="number">
                    {{ number_format($totalOrders, 0, ',', '.') }}
                </div>

                <div class="description">Seluruh Pesanan</div>

                <div class="small">
                    Data dari database TellHer
                </div>
            </div>

            <div class="summary-card">
                <div class="label">MENUNGGU</div>

                <div class="number">
                    {{ $orderStatusCounts->where('status', 'pending')->sum('total') }}
                </div>

                <div class="description">Menunggu Pembayaran</div>

                <div class="small">
                    Status pesanan pending
                </div>
            </div>

            <div class="summary-card">
                <div class="label">DIPROSES</div>

                <div class="number">
                    {{ $orderStatusCounts->where('status', 'processing')->sum('total') }}
                </div>

                <div class="description">Pesanan Diproses</div>

                <div class="small">
                    Status pesanan processing
                </div>
            </div>

            <div class="summary-card">
                <div class="label">TOTAL TRANSAKSI</div>

                <div class="number" style="font-size: 25px;">
                    Rp{{ number_format($totalOrderValue, 0, ',', '.') }}
                </div>

                <div class="description">Nilai Seluruh Pesanan</div>

                <div class="small">
                    Berdasarkan total_price
                </div>
            </div>

        </section>

        <!-- ORDER TABLE -->
        <section class="order-card">

            <div class="toolbar">
                <h2>Daftar Pesanan</h2>

                <input
                    type="text"
                    id="searchOrder"
                    class="search"
                    placeholder="Cari ID atau nama pelanggan..."
                >
            </div>

            <div class="table-wrapper">

                <table>
                    <thead>
                        <tr>
                            <th>ID PESANAN</th>
                            <th>PELANGGAN</th>
                            <th>WAKTU PESANAN</th>
                            <th>TOTAL BAYAR</th>
                            <th>STATUS SAAT INI</th>
                            <th>UBAH STATUS</th>
                        </tr>
                    </thead>

                    <tbody id="orderTable">

                        @forelse ($orders as $order)
                            <tr>
                                <td>
                                    <div class="order-id">
                                        #ORD-{{ $order->id }}
                                    </div>

                                    <div class="muted">
                                        TellHer HerShop
                                    </div>
                                </td>

                                <td>
                                    {{ $order->customer_name ?? 'Pengguna' }}
                                </td>

                                <td>
                                    {{ $order->created_at ?? '-' }}
                                </td>

                                <td class="total">
                                    Rp{{ number_format($order->total_price, 0, ',', '.') }}
                                </td>

                                <!-- STATUS SAAT INI -->
                                <td>
                                    @php
                                        $statusClass = match(strtolower($order->status ?? 'pending')) {
                                            'pending' => 'pending',
                                            'processing' => 'processing',
                                            'cancelled', 'canceled' => 'cancelled',
                                            default => ''
                                        };

                                        $statusLabel = match(strtolower($order->status ?? 'pending')) {
                                            'pending' => 'Pending',
                                            'processing' => 'Diproses',
                                            'completed' => 'Selesai',
                                            'cancelled', 'canceled' => 'Dibatalkan',
                                            default => ucfirst($order->status ?? 'pending')
                                        };
                                    @endphp

                                    <span class="status {{ $statusClass }}">
                                        {{ $statusLabel }}
                                    </span>
                                </td>

                                <!-- FORM UBAH STATUS -->
                                <td>
                                    <form
                                        action="{{ route('admin.orders.updateStatus', $order->id) }}"
                                        method="POST"
                                        class="status-form"
                                    >
                                        @csrf
                                        @method('PUT')

                                        <select name="status" class="status-select">
                                            <option value="pending"
                                                {{ strtolower($order->status ?? '') === 'pending' ? 'selected' : '' }}>
                                                Pending
                                            </option>

                                            <option value="processing"
                                                {{ strtolower($order->status ?? '') === 'processing' ? 'selected' : '' }}>
                                                Diproses
                                            </option>

                                            <option value="completed"
                                                {{ strtolower($order->status ?? '') === 'completed' ? 'selected' : '' }}>
                                                Selesai
                                            </option>

                                            <option value="cancelled"
                                                {{ strtolower($order->status ?? '') === 'cancelled' || strtolower($order->status ?? '') === 'canceled' ? 'selected' : '' }}>
                                                Dibatalkan
                                            </option>
                                        </select>

                                        <button type="submit" class="save-status">
                                            Simpan Status
                                        </button>
                                    </form>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="6" class="empty">
                                    Belum ada pesanan di database TellHer.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>

            </div>

            <div class="footer">
                Menampilkan {{ $orders->count() }} pesanan dari database
            </div>

        </section>

    </main>

</div>

<script>
    const searchInput = document.getElementById('searchOrder');
    const rows = document.querySelectorAll('#orderTable tr');

    searchInput.addEventListener('input', function () {
        const keyword = this.value.toLowerCase();

        rows.forEach(function (row) {
            const text = row.innerText.toLowerCase();

            row.style.display = text.includes(keyword) ? '' : 'none';
        });
    });
</script>

</body>
</html>
