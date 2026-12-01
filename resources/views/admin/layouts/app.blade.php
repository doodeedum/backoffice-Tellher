<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin TellHer')</title>

    {{-- FAVICON TELLHER --}}
<link rel="icon" href="{{ asset('tellher-logo.jpeg') }}?v=2" type="image/jpeg">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #faf7f5;
            color: #44363b;
        }

        .admin-layout {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 245px;
            background: #fff;
            border-right: 1px solid #f0e5e8;
            padding: 28px 18px;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
        }

        .brand {
            padding: 0 12px 30px;
        }

        .brand h2 {
            color: #c56b8b;
            font-size: 25px;
        }

        .brand p {
            color: #a69aa0;
            font-size: 12px;
            margin-top: 5px;
        }

        .menu-title {
            font-size: 11px;
            color: #b5a6ad;
            margin: 20px 12px 12px;
            letter-spacing: 1px;
        }

        .sidebar a {
            display: block;
            text-decoration: none;
            color: #776970;
            padding: 13px 14px;
            border-radius: 10px;
            margin-bottom: 6px;
            font-size: 14px;
            transition: 0.2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #fbeaf0;
            color: #bd6385;
        }

        .logout-button {
            display: block;
            width: 100%;
            text-align: left;
            background: none;
            border: none;
            color: #776970;
            padding: 13px 14px;
            border-radius: 10px;
            margin-bottom: 6px;
            font-size: 14px;
            cursor: pointer;
            transition: 0.2s;
        }

        .logout-button:hover {
            background: #fbeaf0;
            color: #bd6385;
        }

        .main {
            margin-left: 245px;
            width: calc(100% - 245px);
            padding: 32px 38px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            gap: 20px;
        }

        .topbar h1 {
            font-size: 25px;
            font-weight: 600;
        }

        .topbar p {
            color: #a69aa0;
            font-size: 13px;
            margin-top: 7px;
        }

        .admin-label {
            background: #fff;
            border: 1px solid #f0e5e8;
            padding: 10px 16px;
            border-radius: 20px;
            color: #bd6385;
            font-size: 13px;
            white-space: nowrap;
        }

        .content-card {
            background: #fff;
            border: 1px solid #f0e8eb;
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(100, 60, 75, 0.04);
        }

        .btn-primary {
            display: inline-block;
            background: #c56b8b;
            color: white;
            padding: 11px 18px;
            border-radius: 9px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 13px;
        }

        .btn-primary:hover {
            background: #ad5577;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 22px;
        }

        th {
            background: #fcf5f8;
            color: #987987;
            font-size: 12px;
            text-align: left;
            padding: 15px 12px;
        }

        td {
            padding: 15px 12px;
            border-bottom: 1px solid #f3edf0;
            font-size: 13px;
            color: #65565e;
        }

        tr:hover td {
            background: #fffafb;
        }

        .btn-edit {
            color: #bd6385;
            text-decoration: none;
            margin-right: 10px;
        }

        .btn-delete {
            background: #fff0f2;
            color: #c05c70;
            border: none;
            padding: 7px 11px;
            border-radius: 6px;
            cursor: pointer;
        }

        .success-message {
            background: #fceaf1;
            color: #a84e73;
            padding: 13px 16px;
            border-radius: 9px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        @media (max-width: 800px) {
            .sidebar {
                width: 190px;
            }

            .main {
                margin-left: 190px;
                width: calc(100% - 190px);
                padding: 20px;
            }
        }
    </style>

    @yield('styles')
</head>

<body>
<div class="admin-layout">

    <aside class="sidebar">

        <div class="brand">
            <h2>TellHer</h2>
            <p>Admin Workspace</p>
        </div>

        <div class="menu-title">MENU UTAMA</div>

        <a href="{{ route('admin.dashboard') }}"
           class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            Dashboard
        </a>

        <a href="{{ route('admin.users.index') }}"
           class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
            Pengguna
        </a>

        <a href="{{ route('admin.articles.index') }}"
           class="{{ request()->routeIs('admin.articles.*') ? 'active' : '' }}">
            Artikel Edukasi
        </a>

        <a href="{{ route('admin.products.index') }}"
           class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
            Produk HerShop
        </a>

        <a href="{{ route('admin.orders.index') }}"
           class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
            Pesanan
        </a>

        <div class="menu-title">AKUN</div>

        <a href="{{ route('admin.profile.index') }}"
           class="{{ request()->routeIs('admin.profile.*') ? 'active' : '' }}">
            Profil Admin
        </a>

        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf

            <button type="submit" class="logout-button">
                Logout
            </button>
        </form>

    </aside>

    <main class="main">

        <div class="topbar">
            <div>
                <h1>@yield('page-heading', 'Admin TellHer')</h1>
                <p>Kelola data dan aktivitas aplikasi TellHer</p>
            </div>

            <div class="admin-label">
                Administrator
            </div>
        </div>

        @yield('content')

    </main>

</div>
</body>
</html>
