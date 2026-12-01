
@extends('admin.layouts.app')

@section('title', 'Dashboard | TellHer')
@section('page-heading', 'Dashboard')

@section('styles')
<style>
    .dashboard-content {
        color: #393536;
    }

    .dashboard-heading {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        gap: 20px;
        margin-bottom: 26px;
        flex-wrap: wrap;
    }

    .dashboard-eyebrow {
        font-size: 11px;
        color: #925d68;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
        margin-bottom: 8px;
    }

    .dashboard-title {
        font: 700 30px 'Playfair Display', Georgia, serif;
    }

    .dashboard-description {
        color: #91878a;
        font-size: 13px;
        margin-top: 7px;
    }

    .dashboard-date {
        border: 1px solid #eee5e5;
        background: white;
        padding: 10px 14px;
        border-radius: 10px;
        font-size: 12px;
        color: #91878a;
    }

    .dashboard-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 22px;
    }

    .dashboard-card {
        background: white;
        border: 1px solid #eee5e5;
        border-radius: 15px;
        box-shadow: 0 4px 18px rgba(71, 45, 51, .04);
    }

    .dashboard-stat {
        padding: 21px;
    }

    .dashboard-stat-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        color: #91878a;
        font-size: 12px;
        font-weight: 600;
    }

    .dashboard-stat-icon {
        width: 34px;
        height: 34px;
        border-radius: 11px;
        background: #f6e8eb;
        display: grid;
        place-items: center;
        color: #925d68;
        font-weight: 700;
    }

    .dashboard-stat-value {
        font: 700 30px Georgia, serif;
        margin: 17px 0 5px;
    }

    .dashboard-stat-note {
        font-size: 11px;
        color: #91878a;
    }

    .dashboard-two-col {
        display: grid;
        grid-template-columns: minmax(0, 1.5fr) minmax(260px, 1fr);
        gap: 20px;
        margin-bottom: 22px;
    }

    .dashboard-section {
        padding: 23px;
    }

    .dashboard-section-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 20px;
    }

    .dashboard-section-title {
        font: 700 19px Georgia, serif;
    }

    .dashboard-section-desc {
        font-size: 12px;
        color: #91878a;
        margin-top: 5px;
    }

    .dashboard-label {
        font-size: 11px;
        background: #fbf4f5;
        color: #925d68;
        padding: 6px 9px;
        border-radius: 7px;
    }

    .dashboard-summary-value {
        font: 700 29px Georgia, serif;
        margin: 16px 0 5px;
    }

    .dashboard-summary-caption {
        font-size: 12px;
        color: #91878a;
    }

    .dashboard-status-list {
        display: grid;
        gap: 17px;
        margin-top: 15px;
    }

    .dashboard-status-row {
        display: grid;
        grid-template-columns: 1fr auto;
        gap: 8px;
        font-size: 12px;
    }

    .dashboard-status-name {
        color: #71686b;
    }

    .dashboard-status-count {
        font-weight: 700;
    }

    .dashboard-progress {
        height: 7px;
        background: #f3eeee;
        border-radius: 20px;
        overflow: hidden;
        grid-column: 1 / -1;
    }

    .dashboard-progress span {
        display: block;
        height: 100%;
        border-radius: 20px;
        background: #c995a0;
    }

    .dashboard-table-card {
        padding: 23px;
        margin-bottom: 22px;
    }

    .dashboard-table-wrap {
        overflow-x: auto;
    }

    .dashboard-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 600px;
        margin-top: 0;
    }

    .dashboard-table th {
        text-align: left;
        background: #fbf8f7;
        color: #a19598;
        font-size: 10px;
        letter-spacing: .7px;
        text-transform: uppercase;
        padding: 13px 14px;
        border-bottom: 1px solid #eee5e5;
    }

    .dashboard-table td {
        padding: 15px 14px;
        border-bottom: 1px solid #f3eeee;
        font-size: 12px;
    }

    .dashboard-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .dashboard-order-id {
        font-weight: 700;
        color: #925d68;
    }

    .dashboard-customer {
        font-weight: 600;
    }

    .dashboard-money {
        font-weight: 700;
        white-space: nowrap;
    }

    .dashboard-status-pill {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        background: #f1eeee;
        color: #766b6e;
    }

    .dashboard-status-pill.pending,
    .dashboard-status-pill.diproses {
        background: #f8f0df;
        color: #9a7543;
    }

    .dashboard-status-pill.dikirim {
        background: #e9eef8;
        color: #6178a5;
    }

    .dashboard-status-pill.selesai,
    .dashboard-status-pill.completed {
        background: #eaf1e9;
        color: #647a68;
    }

    .dashboard-status-pill.dibatalkan,
    .dashboard-status-pill.cancelled {
        background: #f8e8e8;
        color: #a65e62;
    }

    .dashboard-empty {
        text-align: center !important;
        padding: 30px 15px !important;
        color: #91878a;
    }

    .dashboard-footer {
        font-size: 11px;
        color: #a49a9d;
        text-align: center;
        padding-top: 8px;
    }

    .dashboard-chart-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.5fr) minmax(0, 1fr);
    gap: 20px;
    margin-bottom: 22px;
}

.dashboard-chart-container {
    position: relative;
    width: 100%;
    height: 300px;
}

@media (max-width: 1100px) {
    .dashboard-chart-grid {
        grid-template-columns: 1fr;
    }
}

    @media (max-width: 1100px) {
        .dashboard-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .dashboard-two-col {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 600px) {
        .dashboard-stats {
            gap: 10px;
        }

        .dashboard-stat {
            padding: 15px;
        }

        .dashboard-stat-value {
            font-size: 25px;
        }

        .dashboard-title {
            font-size: 26px;
        }
    }
</style>
@endsection

@section('content')
<div class="dashboard-content">

    <div class="dashboard-heading">
        <div>
            <div class="dashboard-eyebrow">Ringkasan Sistem</div>
            <h1 class="dashboard-title">Dashboard</h1>
            <p class="dashboard-description">
                Pantau data pengguna dan aktivitas HerShop.
            </p>
        </div>

        <div class="dashboard-date">
            {{ now()->format('d M Y') }}
        </div>
    </div>

    {{-- Ringkasan Data --}}
    <section class="dashboard-stats">

        <article class="dashboard-card dashboard-stat">
            <div class="dashboard-stat-top">
                <span>Total Pengguna</span>
                <span class="dashboard-stat-icon">U</span>
            </div>
            <div class="dashboard-stat-value">
                {{ number_format($totalUsers ?? 0, 0, ',', '.') }}
            </div>
            <div class="dashboard-stat-note">Akun terdaftar</div>
        </article>

        <article class="dashboard-card dashboard-stat">
            <div class="dashboard-stat-top">
                <span>Artikel Edukasi</span>
                <span class="dashboard-stat-icon">A</span>
            </div>
            <div class="dashboard-stat-value">
                {{ number_format($totalArticles ?? 0, 0, ',', '.') }}
            </div>
            <div class="dashboard-stat-note">Artikel tersedia</div>
        </article>

        <article class="dashboard-card dashboard-stat">
            <div class="dashboard-stat-top">
                <span>Produk HerShop</span>
                <span class="dashboard-stat-icon">P</span>
            </div>
            <div class="dashboard-stat-value">
                {{ number_format($totalProducts ?? 0, 0, ',', '.') }}
            </div>
            <div class="dashboard-stat-note">Produk terdaftar</div>
        </article>

        <article class="dashboard-card dashboard-stat">
            <div class="dashboard-stat-top">
                <span>Total Pesanan</span>
                <span class="dashboard-stat-icon">O</span>
            </div>
            <div class="dashboard-stat-value">
                {{ number_format($totalOrders ?? 0, 0, ',', '.') }}
            </div>
            <div class="dashboard-stat-note">Pesanan tercatat</div>
        </article>

    </section>

    {{-- Ringkasan HerShop dan Status Pesanan --}}
    <section class="dashboard-two-col">

        <article class="dashboard-card dashboard-section">
            <div class="dashboard-section-head">
                <div>
                    <h2 class="dashboard-section-title">Ringkasan HerShop</h2>
                    <p class="dashboard-section-desc">
                        Total nilai pesanan dari database
                    </p>
                </div>
                <span class="dashboard-label">Data aktual</span>
            </div>

            <div class="dashboard-summary-value">
                Rp {{ number_format($totalOrderValue ?? 0, 0, ',', '.') }}
            </div>

            <div class="dashboard-summary-caption">
                Total nilai pesanan
            </div>

            <p class="dashboard-section-desc" style="margin-top:20px">
                Nilai akan bertambah ketika transaksi tersimpan.
            </p>
        </article>

        <article class="dashboard-card dashboard-section">
            <div class="dashboard-section-head">
                <div>
                    <h2 class="dashboard-section-title">Status Pesanan</h2>
                    <p class="dashboard-section-desc">
                        Ringkasan status transaksi
                    </p>
                </div>
            </div>

            @if(isset($orderStatusCounts) && $orderStatusCounts->count() > 0)
                <div class="dashboard-status-list">
                    @foreach($orderStatusCounts as $item)
                        <div class="dashboard-status-row">
                            <span class="dashboard-status-name">
                                {{ ucfirst($item->status ?? 'Lainnya') }}
                            </span>

                            <span class="dashboard-status-count">
                                {{ $item->jumlah }}
                            </span>

                            <div class="dashboard-progress">
                                <span style="width: {{ $totalOrders > 0 ? ($item->jumlah / $totalOrders) * 100 : 0 }}%"></span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="dashboard-empty">
                    Belum ada pesanan yang tercatat.
                </div>
            @endif
        </article>

    </section>

{{-- Diagram Dashboard --}}
<section class="dashboard-chart-grid">

    {{-- Diagram Penjualan --}}
    <article class="dashboard-card dashboard-section">
        <div class="dashboard-section-head">
            <div>
                <h2 class="dashboard-section-title">Penjualan Bulanan</h2>
                <p class="dashboard-section-desc">
                    Omzet penjualan tahun {{ date('Y') }}
                </p>
            </div>
            <span class="dashboard-label">Omzet</span>
        </div>

        <div class="dashboard-chart-container">
            <canvas id="salesChart"></canvas>
        </div>
    </article>

    {{-- Diagram Stok --}}
    <article class="dashboard-card dashboard-section">
        <div class="dashboard-section-head">
            <div>
                <h2 class="dashboard-section-title">Stok Produk</h2>
                <p class="dashboard-section-desc">
                    Jumlah stok setiap produk
                </p>
            </div>
            <span class="dashboard-label">Inventory</span>
        </div>

        <div class="dashboard-chart-container">
            <canvas id="stockChart"></canvas>
        </div>
    </article>

</section>

{{-- Library Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // Diagram Penjualan
    const salesData = @json($monthlySales ?? []);

    const monthNames = [
        'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
        'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'
    ];

    const salesValues = Array(12).fill(0);

    salesData.forEach(item => {
        salesValues[Number(item.bulan) - 1] = Number(item.total);
    });

    new Chart(document.getElementById('salesChart'), {
        type: 'bar',
        data: {
            labels: monthNames,
            datasets: [{
                label: 'Omzet (Rp)',
                data: salesValues,
                backgroundColor: '#c995a0',
                borderRadius: 6,
                maxBarThickness: 35
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + new Intl.NumberFormat('id-ID')
                                .format(value);
                        }
                    }
                }
            }
        }
    });

    // Diagram Stok Produk
    const stockData = @json($stockProducts ?? []);

    new Chart(document.getElementById('stockChart'), {
        type: 'bar',
        data: {
            labels: stockData.map(item => item.name),
            datasets: [{
                label: 'Jumlah Stok',
                data: stockData.map(item => Number(item.stock)),
                backgroundColor: '#91b8d8',
                borderRadius: 6,
                maxBarThickness: 35
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });

});
</script>

    {{-- Pesanan Terbaru --}}
    <section class="dashboard-card dashboard-table-card">

        <div class="dashboard-section-head">
            <div>
                <h2 class="dashboard-section-title">Pesanan Terbaru</h2>
                <p class="dashboard-section-desc">
                    Lima transaksi terakhir TellHer
                </p>
            </div>

            <span class="dashboard-label">
                {{ isset($latestOrders) ? $latestOrders->count() : 0 }} data
            </span>
        </div>

        <div class="dashboard-table-wrap">
            <table class="dashboard-table">
                <thead>
                    <tr>
                        <th>ID Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Tanggal</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse(($latestOrders ?? collect()) as $order)
                        <tr>
                            <td class="dashboard-order-id">
                                #{{ $order->id }}
                            </td>

                            <td class="dashboard-customer">
                                {{ $order->customer_name ?? 'Pengguna' }}
                            </td>

                            <td>
                                {{ $order->created_at ? \Carbon\Carbon::parse($order->created_at)->format('d/m/Y') : '-' }}
                            </td>

                            <td class="dashboard-money">
                                Rp {{ number_format($order->total_price ?? 0, 0, ',', '.') }}
                            </td>

                            <td>
                                <span class="dashboard-status-pill {{ strtolower($order->status ?? 'pending') }}">
                                    {{ ucfirst($order->status ?? 'Pending') }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="dashboard-empty">
                                Belum ada pesanan masuk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <p class="dashboard-section-desc" style="margin-top:15px">
            Menampilkan {{ isset($latestOrders) ? $latestOrders->count() : 0 }}
            dari {{ number_format($totalOrders ?? 0, 0, ',', '.') }}
            pesanan.
        </p>

    </section>

    <div class="dashboard-footer">
        TellHer Admin · Data berdasarkan database aplikasi
    </div>

</div>
@endsection
