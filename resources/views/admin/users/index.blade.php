
@extends('admin.layouts.app')

@section('title', 'TellHer')
@section('page-heading', 'Manajemen Pengguna')

@section('content')

<style>
    .user-page {
        color: #51464a;
    }

    .user-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-bottom: 28px;
        flex-wrap: wrap;
    }

    .user-heading h2 {
        font-size: 27px;
        font-weight: 500;
        margin-bottom: 8px;
    }

    .user-heading p {
        color: #95868b;
        font-size: 13px;
        line-height: 1.7;
    }

    .user-stats {
        display: flex;
        gap: 12px;
        align-items: center;
    }

    .stat-box {
        background: white;
        border: 1px solid #eadfe2;
        border-radius: 12px;
        padding: 17px 22px;
        min-width: 150px;
    }

    .stat-box span {
        display: block;
        font-size: 11px;
        color: #9c8b91;
        margin-bottom: 7px;
    }

    .stat-box strong {
        font-size: 25px;
        font-weight: 500;
        color: #51464a;
    }

    .user-search {
        display: flex;
        gap: 10px;
        background: white;
        border: 1px solid #eadfe2;
        border-radius: 12px;
        padding: 15px;
        margin-bottom: 18px;
    }

    .user-search input {
        flex: 1;
        min-width: 150px;
        border: 1px solid #eadfe2;
        border-radius: 8px;
        padding: 12px 15px;
        font-size: 13px;
        outline: none;
    }

    .user-search input:focus {
        border-color: #c9859e;
    }

    .search-button {
        background: #c56b8b;
        color: white;
        border: none;
        border-radius: 8px;
        padding: 0 20px;
        cursor: pointer;
    }

    .user-table-card {
        background: white;
        border: 1px solid #eadfe2;
        border-radius: 12px;
        overflow: hidden;
    }

    .user-table {
        width: 100%;
        border-collapse: collapse;
    }

    .user-table th {
        background: #f8f3f1;
        color: #95868b;
        font-size: 11px;
        font-weight: 500;
        text-transform: uppercase;
        padding: 17px 20px;
        text-align: left;
    }

    .user-table td {
        padding: 19px 20px;
        border-bottom: 1px solid #f0e8e8;
        font-size: 13px;
        vertical-align: middle;
    }

    .user-table tr:hover td {
        background: #fffafb;
    }

    .user-name {
        font-weight: 600;
        color: #51464a;
        margin-bottom: 5px;
    }

    .user-email {
        font-size: 12px;
        color: #a39499;
    }

    .user-id {
        color: #bd7890;
        font-size: 12px;
        margin-top: 5px;
    }

    .user-date {
        color: #6f6267;
    }

    .user-date small {
        display: block;
        color: #a39499;
        margin-top: 5px;
    }

    .purchase-button {
        display: inline-block;
        padding: 10px 15px;
        background: #c56b8b;
        color: white;
        text-decoration: none;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
        transition: 0.2s;
    }

    .purchase-button:hover {
        background: #ad5878;
        transform: translateY(-1px);
    }

    .user-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        padding: 18px 20px;
        flex-wrap: wrap;
    }

    .user-footer p {
        font-size: 12px;
        color: #a39499;
    }

    .user-footer strong {
        color: #51464a;
    }

    .pagination {
        display: flex;
        gap: 6px;
        align-items: center;
    }

    .pagination a,
    .pagination span {
        display: inline-block;
        padding: 8px 11px;
        border: 1px solid #eadfe2;
        border-radius: 6px;
        color: #8c7c82;
        text-decoration: none;
        font-size: 12px;
    }

    .pagination .active {
        background: #c56b8b;
        color: white;
        border-color: #c56b8b;
    }

    .empty-users {
        text-align: center;
        padding: 40px;
        color: #a39499;
    }

    @media (max-width: 900px) {
        .user-table-card {
            overflow-x: auto;
        }

        .user-table {
            min-width: 850px;
        }

        .user-heading {
            align-items: flex-start;
        }
    }
</style>

<div class="user-page">

    {{-- Judul dan ringkasan --}}
    <div class="user-heading">

        <div>
            <h2>Manajemen Pengguna</h2>

            <p>
                Kelola data akun pengguna dan informasi pendaftaran
                yang tersimpan di aplikasi TellHer.
            </p>
        </div>

        <div class="user-stats">

            <div class="stat-box">
                <span>TOTAL TERDAFTAR</span>
                <strong>{{ number_format($totalUsers) }}</strong>
            </div>

            <div class="stat-box">
                <span>DAFTAR BULAN INI</span>
                <strong>{{ number_format($newUsersThisMonth) }}</strong>
            </div>

        </div>

    </div>

    {{-- Pencarian pengguna --}}
    <form action="{{ route('admin.users.index') }}" method="GET"
          class="user-search">

        <input
            type="text"
            name="search"
            placeholder="Cari nama atau email pengguna..."
            value="{{ request('search') }}"
        >

        <button type="submit" class="search-button">
            Cari Pengguna
        </button>

    </form>

    {{-- Tabel pengguna --}}
    <div class="user-table-card">

        <table class="user-table">

            <thead>
                <tr>
                    <th>ID & Pengguna</th>
                    <th>Tanggal Bergabung</th>
                    <th>Email</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($users as $user)

                    <tr>

                        <td>
                            <div class="user-name">
                                {{ $user->name }}
                            </div>

                            <div class="user-email">
                                {{ $user->email }}
                            </div>

                            <div class="user-id">
                                #TH-{{ str_pad($user->id, 5, '0', STR_PAD_LEFT) }}
                            </div>
                        </td>

                        <td class="user-date">
                            @if ($user->created_at)
                                {{ \Carbon\Carbon::parse($user->created_at)->format('d M Y') }}

                                <small>
                                    {{ \Carbon\Carbon::parse($user->created_at)->diffForHumans() }}
                                </small>
                            @else
                                Belum tersedia
                            @endif
                        </td>

                        <td>
                            {{ $user->email }}
                        </td>

                        <td>
                            <a href="{{ route('admin.users.purchases', $user->id) }}"
                               class="purchase-button">
                                Lihat Pembelian
                            </a>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="4" class="empty-users">
                            Pengguna tidak ditemukan.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

        {{-- Informasi dan pagination --}}
        <div class="user-footer">

            <p>
                Menampilkan
                <strong>{{ $users->firstItem() ?? 0 }}-{{ $users->lastItem() ?? 0 }}</strong>
                dari
                <strong>{{ $users->total() }}</strong>
                pengguna
            </p>

            <div class="pagination">
                {{ $users->links() }}
            </div>

        </div>

    </div>

</div>

@endsection
