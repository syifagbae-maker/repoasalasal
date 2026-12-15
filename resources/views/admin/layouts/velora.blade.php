
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'VELORA Admin')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --maroon: #8e1748;
            --maroon-dark: #681b3b;
            --pink: #fce4ec;
            --pink-light: #fff0f5;
            --text: #171217;
            --muted: #66545e;
            --border: #f0dce5;
            --white: #ffffff;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background:
                radial-gradient(circle at top left, #f8dce8, transparent 38%),
                linear-gradient(135deg, #fff0f5, #f9e5ed, #fceff4);
            color: var(--text);
            font-size: 13px;
            min-height: 100vh;
        }

        /* SIDEBAR */

        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: 245px;
            height: 100vh;
            background: linear-gradient(180deg, #8e1748, #681b3b);
            color: white;
            padding: 25px 17px;
            overflow-y: auto;
            z-index: 1000;
            scrollbar-width: thin;
            scrollbar-color: #d58aa9 transparent;
        }

        .brand {
            font-size: 25px;
            font-weight: 800;
            letter-spacing: 3px;
            text-align: center;
            padding: 8px 0 5px;
            color: white;
        }

        .brand small {
            display: block;
            font-size: 9px;
            letter-spacing: 4px;
            font-weight: 600;
            margin-top: 5px;
        }

        .admin-profile {
            text-align: center;
            padding: 20px 10px;
            margin: 18px 0;
            background: rgba(255,255,255,.08);
            border: 1px solid rgba(255,255,255,.08);
            border-radius: 13px;
        }

        .admin-avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: #e91e63;
            display: grid;
            place-items: center;
            font-size: 21px;
            margin: auto auto 10px;
        }

        .admin-profile strong {
            font-size: 12px;
            font-weight: 800;
            color: white;
        }

        .admin-profile p {
            font-size: 10px;
            opacity: .85;
            margin-top: 4px;
            text-transform: capitalize;
            color: white;
        }

        .menu-title {
            font-size: 10px;
            letter-spacing: 1.5px;
            color: #f2cbd9;
            font-weight: 800;
            padding: 16px 12px 9px;
        }

        .menu a,
        .menu button {
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
            padding: 11px 12px;
            margin: 4px 0;
            border-radius: 9px;
            color: #fff;
            text-decoration: none;
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            transition: .2s;
        }

        .menu a:hover,
        .menu a.active {
            background: white;
            color: var(--maroon);
            font-weight: 800;
        }

        .menu a i,
        .menu button i {
            font-size: 16px;
            width: 19px;
            flex-shrink: 0;
        }

        .logout-link {
            border: none;
            background: transparent;
            cursor: pointer;
            text-align: left;
        }

        .logout-link:hover {
            background: rgba(255,255,255,.15);
            color: white;
        }

        /* MAIN */

        .main {
            margin-left: 245px;
            min-height: 100vh;
        }

        .topbar {
            min-height: 85px;
            padding: 18px 35px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            background: rgba(255,255,255,.75);
            border-bottom: 1px solid var(--border);
        }

        .topbar-title {
            font-size: 17px;
            font-weight: 800;
            color: var(--text);
        }

        .topbar-subtitle {
            font-size: 11px;
            font-weight: 700;
            color: var(--muted);
            margin-top: 4px;
        }

        .admin-label {
            background: white;
            padding: 11px 17px;
            border: 1px solid var(--border);
            border-radius: 10px;
            font-size: 12px;
            font-weight: 800;
            color: var(--text);
            box-shadow: 0 4px 15px rgba(94,35,59,.05);
        }

        .content {
            padding: 30px 35px 45px;
        }

        .page-heading {
            margin-bottom: 25px;
        }

        .page-heading h1 {
            font-size: 25px;
            font-weight: 800;
            color: var(--text);
            margin-bottom: 7px;
        }

        .page-heading p {
            font-size: 12px;
            font-weight: 700;
            color: var(--muted);
            margin: 0;
        }

        /* GENERAL CARDS */

        .panel,
        .content-card {
            background: white;
            border-radius: 15px;
            padding: 23px;
            box-shadow: 0 5px 20px rgba(94,35,59,.05);
            border: 1px solid var(--border);
            margin-bottom: 22px;
        }

        .panel-title,
        .content-card h2,
        .content-card h3 {
            font-size: 16px;
            font-weight: 800;
            color: var(--text);
            margin-bottom: 18px;
        }

        /* STATISTICS */

        .stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 25px;
        }

        .stat,
        .stat-card {
            background: white;
            border-radius: 14px;
            padding: 21px;
            box-shadow: 0 5px 20px rgba(94,35,59,.05);
            border: 1px solid var(--border);
        }

        .stat-icon {
            width: 43px;
            height: 43px;
            border-radius: 11px;
            display: grid;
            place-items: center;
            background: var(--pink);
            color: var(--maroon);
            font-size: 20px;
        }

        .stat-label,
        .stat-card p {
            font-size: 12px;
            color: var(--muted);
            font-weight: 800;
            margin-top: 15px;
        }

        .stat-value,
        .stat-card h3 {
            font-size: 24px;
            margin-top: 5px;
            color: var(--text);
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        /* TABLE */

        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        .table {
            width: 100%;
            margin-bottom: 0;
            vertical-align: middle;
        }

        .table thead th {
            text-align: left;
            background: #fff2f6;
            color: #38212c;
            font-size: 11px;
            font-weight: 800;
            padding: 14px;
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
        }

        .table tbody td {
            padding: 15px 14px;
            font-size: 12px;
            color: var(--text);
            font-weight: 800;
            border-bottom: 1px solid #f2edf0;
        }

        .table tbody tr:hover {
            background: #fffafd;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: var(--muted);
            font-weight: 800;
        }

        /* FORMS */

        .form-label {
            font-size: 12px;
            font-weight: 800;
            color: var(--text);
            margin-bottom: 8px;
        }

        .form-control,
        .form-select {
            min-height: 43px;
            border: 1px solid var(--border);
            border-radius: 9px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            color: var(--text);
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--maroon);
            box-shadow: 0 0 0 3px rgba(142,23,72,.08);
        }

        textarea.form-control {
            min-height: 90px;
        }

        /* BUTTONS */

        .btn-velora {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            background: var(--maroon);
            color: white !important;
            border: none;
            border-radius: 10px;
            padding: 11px 18px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 800;
            text-decoration: none;
            cursor: pointer;
            transition: .2s;
        }

        .btn-velora:hover {
            background: var(--maroon-dark);
            color: white !important;
        }

        .btn-light-velora {
            background: #fce4ec;
            color: var(--maroon) !important;
            border: 1px solid var(--border);
            border-radius: 9px;
            font-weight: 800;
            padding: 9px 14px;
            text-decoration: none;
        }

        /* ALERTS */

        .alert {
            border-radius: 10px;
            font-weight: 800;
            font-size: 12px;
        }

        /* PAGINATION */

        .pagination {
            margin-top: 20px;
        }

        .pagination .page-link {
            color: var(--maroon);
            font-weight: 800;
            border-color: var(--border);
        }

        .pagination .active .page-link {
            background: var(--maroon);
            border-color: var(--maroon);
            color: white;
        }

        /* BADGES */

        .badge {
            font-weight: 800;
            padding: 7px 10px;
            border-radius: 20px;
        }

        /* RESPONSIVE */

        @media(max-width: 1100px) {
            .content {
                padding: 25px 22px;
            }

            .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media(max-width: 760px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
                max-height: none;
                padding: 17px;
            }

            .brand {
                text-align: left;
                padding: 5px 10px 18px;
            }

            .admin-profile {
                display: none;
            }

            .menu {
                display: flex;
                flex-wrap: wrap;
                gap: 3px;
            }

            .menu-title {
                width: 100%;
                margin-top: 8px;
            }

            .menu a,
            .menu button {
                width: auto;
                min-height: 40px;
                padding: 9px 11px;
            }

            .main {
                margin-left: 0;
            }

            .topbar {
                min-height: 65px;
                padding: 15px 20px;
            }

            .content {
                padding: 25px 16px 40px;
            }

            .page-heading h1 {
                font-size: 21px;
            }
        }

        @media(max-width: 480px) {
            .stats {
                grid-template-columns: 1fr;
            }

            .admin-label {
                font-size: 10px;
                padding: 9px;
            }

            .topbar-title {
                font-size: 14px;
            }

            .topbar-subtitle {
                font-size: 10px;
            }

            .panel,
            .content-card {
                padding: 17px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

@php
    $currentUser = auth()->user();

    $adminName = $currentUser?->name ?? 'Administrator';

    $adminRole = $currentUser?->role?->name ?? 'Admin';

    $isActive = function ($patterns) {
        return request()->routeIs(...(array) $patterns) ? 'active' : '';
    };
@endphp

<!-- SIDEBAR -->
<aside class="sidebar">

    <div class="brand">
        VELORA
        <small>BEAUTY ADMIN</small>
    </div>

    <div class="admin-profile">
        <div class="admin-avatar">
            <i class="bi bi-person-fill"></i>
        </div>

        <strong>{{ $adminName }}</strong>
        <p>{{ $adminRole }}</p>
    </div>

    <nav class="menu">

        <div class="menu-title">MAIN MENU</div>

        <a href="{{ route('admin.dashboard') }}"
           class="{{ $isActive('admin.dashboard') }}">
            <i class="bi bi-grid-fill"></i>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('admin.products.index') }}"
           class="{{ $isActive('admin.products.*') }}">
            <i class="bi bi-box-seam"></i>
            <span>Manajemen Produk</span>
        </a>

        <a href="{{ route('admin.best-sellers.index') }}"
           class="{{ $isActive('admin.best-sellers.*') }}">
            <i class="bi bi-star-fill"></i>
            <span>Kelola Best Seller</span>
        </a>

        <a href="{{ route('admin.categories.index') }}"
           class="{{ $isActive('admin.categories.*') }}">
            <i class="bi bi-tags"></i>
            <span>Kategori</span>
        </a>

        <a href="{{ route('admin.brands.index') }}"
           class="{{ $isActive('admin.brands.*') }}">
            <i class="bi bi-bookmark"></i>
            <span>Brand</span>
        </a>

        <a href="{{ route('admin.banners.index') }}"
           class="{{ $isActive('admin.banners.*') }}">
            <i class="bi bi-images"></i>
            <span>Banner</span>
        </a>

        <div class="menu-title">TRANSAKSI</div>

        <a href="{{ route('admin.orders.index') }}"
           class="{{ $isActive('admin.orders.*') }}">
            <i class="bi bi-receipt"></i>
            <span>Pesanan</span>
        </a>

        <a href="{{ route('admin.payments.index') }}"
           class="{{ $isActive('admin.payments.*') }}">
            <i class="bi bi-credit-card"></i>
            <span>Pembayaran</span>
        </a>

        <a href="{{ route('admin.shipments.index') }}"
           class="{{ $isActive('admin.shipments.*') }}">
            <i class="bi bi-truck"></i>
            <span>Pengiriman</span>
        </a>

        <a href="{{ route('admin.returns.index') }}"
           class="{{ $isActive('admin.returns.*') }}">
            <i class="bi bi-arrow-counterclockwise"></i>
            <span>Retur</span>
        </a>

        <div class="menu-title">PENGELOLAAN</div>

        <a href="{{ route('admin.customers.index') }}"
           class="{{ $isActive('admin.customers.*') }}">
            <i class="bi bi-people"></i>
            <span>Pelanggan</span>
        </a>

        <a href="{{ route('admin.reviews.index') }}"
           class="{{ $isActive('admin.reviews.*') }}">
            <i class="bi bi-star"></i>
            <span>Ulasan</span>
        </a>

        <a href="{{ route('admin.inventory.index') }}"
           class="{{ $isActive('admin.inventory.*') }}">
            <i class="bi bi-boxes"></i>
            <span>Stok</span>
        </a>

        <a href="{{ route('admin.notifications.index') }}"
           class="{{ $isActive('admin.notifications.*') }}">
            <i class="bi bi-bell"></i>
            <span>Notifikasi</span>
        </a>

        <div class="menu-title">MARKETING</div>

        <a href="{{ route('admin.coupons.index') }}"
           class="{{ $isActive(['admin.coupons.*', 'admin.flash-sales.*']) }}">
            <i class="bi bi-ticket-perforated"></i>
            <span>Kupon &amp; Promo</span>
        </a>

        <div class="menu-title">AKUN</div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-link">
                <i class="bi bi-box-arrow-left"></i>
                <span>Keluar</span>
            </button>
        </form>

    </nav>
</aside>

<!-- MAIN CONTENT -->
<main class="main">

    <header class="topbar">
        <div>
            <div class="topbar-title">
                @yield('page-heading', 'Manajemen Toko')
            </div>

            <div class="topbar-subtitle">
                Pusat Pengelolaan Toko VELORA
            </div>
        </div>

        <div class="admin-label">
            <i class="bi bi-person-circle"></i>
            {{ $adminName }}
        </div>
    </header>

    <div class="content">

        @if(session('success'))
            <div class="alert alert-success">
                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-circle-fill me-2"></i>
                {{ session('error') }}
            </div>
        @endif

        @yield('content')

    </div>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')

</body>
</html>
