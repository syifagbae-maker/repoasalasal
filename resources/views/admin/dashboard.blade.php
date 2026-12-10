 <!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VELORA Admin Dashboard</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --wine: #861744;
            --wine-dark: #5e1738;
            --pink: #c43d75;
            --pink-soft: #fff0f5;
            --ink: #241720;
            --muted: #806d78;
            --line: #f0dce6;
            --surface: #ffffff;
            --shadow: 0 10px 30px rgba(94, 23, 56, .07);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Poppins', sans-serif;
            background:
                radial-gradient(circle at 85% 0%, rgba(246, 202, 220, .55), transparent 30%),
                linear-gradient(135deg, #fff8fb 0%, #f9eaf1 52%, #fff3f7 100%);
            color: var(--ink);
            font-size: 14px;
        }

        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: 265px;
            height: 100vh;
            padding: 27px 18px 22px;
            overflow-y: auto;
            z-index: 100;
            color: white;
            background: linear-gradient(180deg, #94194f 0%, #76163f 52%, #591832 100%);
            box-shadow: 8px 0 30px rgba(75, 16, 43, .12);
            scrollbar-width: thin;
            scrollbar-color: #d58aa9 transparent;
        }

        .brand {
            text-align: center;
            padding: 7px 0 8px;
            font-size: 29px;
            font-weight: 800;
            letter-spacing: 4px;
            color: #fff;
        }

        .brand small {
            display: block;
            margin-top: 5px;
            font-size: 9px;
            font-weight: 600;
            letter-spacing: 4px;
            color: #f8dce8;
        }

        .admin-profile {
            margin: 23px 0 20px;
            padding: 20px 12px;
            text-align: center;
            border: 1px solid rgba(255,255,255,.13);
            border-radius: 17px;
            background: rgba(255,255,255,.09);
            backdrop-filter: blur(8px);
        }

        .admin-avatar {
            display: grid;
            place-items: center;
            width: 58px;
            height: 58px;
            margin: 0 auto 11px;
            border: 3px solid rgba(255,255,255,.35);
            border-radius: 50%;
            background: linear-gradient(135deg, #f7a9c8, #e45b91);
            color: #681638;
            font-size: 25px;
            box-shadow: 0 5px 16px rgba(30,0,14,.15);
        }

        .admin-profile strong {
            display: block;
            color: white;
            font-size: 13px;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .admin-profile p {
            margin-top: 5px;
            color: #f6dce7;
            font-size: 10px;
            font-weight: 600;
            text-transform: capitalize;
        }

        .menu-title {
            padding: 19px 12px 9px;
            color: #edbfd1;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.7px;
        }

        .menu a,
        .menu button {
            display: flex;
            align-items: center;
            gap: 13px;
            width: 100%;
            margin: 4px 0;
            padding: 13px 13px;
            border: 0;
            border-radius: 11px;
            background: transparent;
            color: #f9eaf0;
            text-decoration: none;
            text-align: left;
            font-family: inherit;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: .22s ease;
        }

        .menu a i,
        .menu button i {
            display: inline-grid;
            place-items: center;
            width: 21px;
            flex-shrink: 0;
            font-size: 17px;
        }

        .menu a:hover,
        .menu a.active {
            background: #fff;
            color: var(--wine);
            transform: translateX(3px);
            box-shadow: 0 5px 15px rgba(45, 0, 20, .10);
            font-weight: 800;
        }

        .menu form { margin: 0; }

        .logout-link:hover {
            background: rgba(255,255,255,.14) !important;
            color: white !important;
            transform: none !important;
            box-shadow: none !important;
        }

        .main {
            min-height: 100vh;
            margin-left: 265px;
            padding: 35px 40px 45px;
        }

        .main-inner {
            width: 100%;
            max-width: 1650px;
            margin: 0 auto;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 29px;
        }

        .topbar h1 {
            color: var(--ink);
            font-size: 29px;
            line-height: 1.25;
            font-weight: 800;
            letter-spacing: -.7px;
        }

        .topbar p {
            margin-top: 7px;
            color: var(--muted);
            font-size: 13px;
            font-weight: 500;
        }

        .admin-label {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 13px 18px;
            border: 1px solid var(--line);
            border-radius: 13px;
            background: white;
            color: var(--wine);
            font-size: 12px;
            font-weight: 800;
            box-shadow: var(--shadow);
            white-space: nowrap;
        }

        .welcome {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            margin-bottom: 26px;
            padding: 32px 35px;
            border-radius: 20px;
            background: linear-gradient(112deg, #831642 0%, #a9235e 55%, #ca4c7e 100%);
            color: white;
            box-shadow: 0 13px 28px rgba(132, 23, 72, .17);
        }

        .welcome::after {
            content: "✦";
            position: absolute;
            z-index: -1;
            top: -54px;
            right: 34px;
            color: rgba(255,255,255,.13);
            font-size: 190px;
            line-height: 1;
        }

        .welcome h2 {
            margin-bottom: 9px;
            color: white;
            font-size: 23px;
            font-weight: 800;
        }

        .welcome p {
            color: #fff0f5;
            font-size: 13px;
            font-weight: 500;
        }

        .welcome-tag {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            margin-top: 18px;
            padding: 7px 11px;
            border: 1px solid rgba(255,255,255,.22);
            border-radius: 30px;
            background: rgba(255,255,255,.12);
            color: white;
            font-size: 10px;
            font-weight: 700;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 22px;
            width: 100%;
            max-width: 1380px;
            margin: 0 auto 30px;
        }

        .stat-card {
            position: relative;
            display: flex;
            min-height: 190px;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 27px 22px;
            overflow: hidden;
            border: 1px solid var(--line);
            border-radius: 21px;
            background: linear-gradient(145deg, #fff 0%, #fffafd 65%, #fff1f6 100%);
            box-shadow: 0 9px 26px rgba(94, 23, 56, .065);
            text-align: center;
            transition: transform .22s ease, box-shadow .22s ease;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 22%;
            width: 56%;
            height: 4px;
            border-radius: 0 0 10px 10px;
            background: var(--card-accent, #a51d57);
            opacity: .8;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 16px 34px rgba(94, 23, 56, .12);
        }

        .stat-icon {
            display: grid;
            place-items: center;
            width: 58px;
            height: 58px;
            margin: 0 auto;
            border: 1px solid color-mix(in srgb, var(--card-accent, #a51d57) 16%, white);
            border-radius: 18px;
            background: var(--icon-bg, #fce5ee);
            color: var(--card-accent, var(--wine));
            font-size: 25px;
            box-shadow: 0 7px 16px rgba(94, 23, 56, .06);
        }

        .stat-card p {
            margin-top: 16px;
            color: #77616d;
            font-size: 12px;
            font-weight: 700;
        }

        .stat-card h3 {
            margin-top: 5px;
            color: var(--card-accent, var(--ink));
            font-size: 29px;
            font-weight: 800;
            letter-spacing: -.5px;
            overflow-wrap: anywhere;
        }

        .stat-card:nth-child(1) { --card-accent: #a51d57; --icon-bg: #fce5ee; }
        .stat-card:nth-child(2) { --card-accent: #8a4c9e; --icon-bg: #f3e8f8; }
        .stat-card:nth-child(3) { --card-accent: #bd5b76; --icon-bg: #fde9ed; }
        .stat-card:nth-child(4) { --card-accent: #a66b28; --icon-bg: #fff1df; }
        .stat-card:nth-child(5) { --card-accent: #5577a9; --icon-bg: #eaf1fb; }
        .stat-card:nth-child(6) { --card-accent: #47866e; --icon-bg: #e6f5ee; }

        .content-card {
            overflow: hidden;
            padding: 26px;
            border: 1px solid var(--line);
            border-radius: 19px;
            background: white;
            box-shadow: var(--shadow);
        }

        .content-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 21px;
        }

        .content-heading h3 {
            color: var(--ink);
            font-size: 17px;
            font-weight: 800;
        }

        .content-heading p {
            margin-top: 5px;
            color: var(--muted);
            font-size: 11px;
            font-weight: 500;
        }

        .table-wrap { overflow-x: auto; }

        table {
            width: 100%;
            min-width: 650px;
            border-collapse: separate;
            border-spacing: 0;
        }

        th {
            padding: 16px 15px;
            background: #fff1f6;
            color: #54283c;
            text-align: left;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .45px;
            white-space: nowrap;
        }

        th:first-child { border-radius: 10px 0 0 10px; }
        th:last-child { border-radius: 0 10px 10px 0; }

        td {
            padding: 17px 15px;
            border-bottom: 1px solid #f3eaf0;
            color: #382a32;
            font-size: 12px;
            font-weight: 600;
        }

        tbody tr:last-child td { border-bottom: 0; }
        tbody tr:hover td { background: #fffafd; }

        .order-number {
            color: var(--wine);
            font-weight: 800;
        }

        .empty {
            padding: 42px 20px;
            color: var(--muted);
            text-align: center;
            font-weight: 600;
        }

        .empty i {
            display: block;
            margin-bottom: 10px;
            color: #d9a8bd;
            font-size: 35px;
        }

        /* LIVE DATE, QUICK ACTIONS & FINISHING DETAILS */
        .topbar-tools { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; justify-content: flex-end; }
        .live-date-card { display: flex; align-items: center; gap: 11px; padding: 10px 14px; border: 1px solid var(--line); border-radius: 14px; background: rgba(255,255,255,.88); box-shadow: var(--shadow); }
        .live-date-icon { display: grid; place-items: center; width: 39px; height: 39px; border-radius: 12px; background: #fce5ee; color: var(--wine); font-size: 18px; }
        .live-date-copy { display: flex; flex-direction: column; gap: 2px; }
        .live-date-copy span { color: var(--muted); font-size: 10px; font-weight: 700; text-transform: capitalize; }
        .live-date-copy strong { color: var(--wine); font-size: 15px; font-weight: 800; font-variant-numeric: tabular-nums; }
        .live-dot { width: 7px; height: 7px; margin-left: 2px; border-radius: 50%; background: #2eb872; box-shadow: 0 0 0 4px rgba(46,184,114,.12); }
        .quick-actions { display: grid; grid-template-columns: repeat(3,minmax(0,1fr)); gap: 15px; margin: -7px 0 25px; }
        .quick-action { display: flex; align-items: center; gap: 12px; min-width: 0; padding: 16px; border: 1px solid var(--line); border-radius: 15px; background: rgba(255,255,255,.88); box-shadow: 0 6px 20px rgba(94,23,56,.045); text-decoration: none; transition: .2s ease; }
        .quick-action:hover { transform: translateY(-3px); border-color: #e6b7cb; box-shadow: 0 12px 24px rgba(94,23,56,.09); }
        .quick-action-icon { display: grid; place-items: center; width: 43px; height: 43px; flex: 0 0 43px; border-radius: 13px; background: #fff0f5; color: var(--wine); font-size: 19px; }
        .quick-action strong { display: block; color: var(--ink); font-size: 11px; font-weight: 800; }
        .quick-action small { display: block; margin-top: 3px; color: var(--muted); font-size: 9px; font-weight: 500; }
        .quick-arrow { margin-left: auto; color: #b77a96; font-size: 14px; }
        .section-caption { display: flex; align-items: center; justify-content: space-between; gap: 12px; width: 100%; max-width: 1380px; margin: 0 auto 13px; color: #967d89; font-size: 9px; font-weight: 800; letter-spacing: 1.4px; }
        .section-caption span:last-child { color: #a17f90; font-size: 9px; font-weight: 600; letter-spacing: 0; }
        .stat-card > * { position: relative; z-index: 1; }
        .stat-card::after { content: ''; position: absolute; width: 110px; height: 110px; right: -48px; bottom: -60px; border-radius: 50%; background: var(--icon-bg, #fce5ee); opacity: .48; }
        .content-heading h3 { display: flex; align-items: center; }
        .welcome-tag { letter-spacing: .5px; }

        @media (max-width: 1200px) {
            .main { padding: 30px 27px; }
            .stats { gap: 15px; }
            .stat-card { padding: 20px; }
        }

        @media (max-width: 1000px) {
            .sidebar { width: 240px; }
            .main { margin-left: 240px; }
            .stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        @media (max-width: 650px) {
            .sidebar {
                width: 76px;
                padding: 18px 9px;
            }

            .brand {
                font-size: 12px;
                letter-spacing: 1px;
            }

            .brand small,
            .admin-profile,
            .menu-title,
            .menu span { display: none; }

            .menu a,
            .menu button {
                justify-content: center;
                padding: 14px 5px;
                font-size: 0;
            }

            .menu a i,
            .menu button i {
                width: auto;
                font-size: 19px;
            }

            .main {
                margin-left: 76px;
                padding: 22px 14px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
                margin-bottom: 21px;
            }

            .topbar h1 { font-size: 22px; }
            .topbar p { font-size: 11px; }
            .admin-label { padding: 10px 13px; font-size: 10px; }
            .welcome { padding: 24px 21px; border-radius: 16px; }
            .welcome h2 { font-size: 19px; }
            .welcome p { font-size: 11px; }
            .stats { grid-template-columns: 1fr; gap: 13px; }
            .stat-card { min-height: 155px; }
            .content-card { padding: 18px; }
            .topbar-tools { width: 100%; justify-content: flex-start; }
            .live-date-card { flex: 1; min-width: 0; }
            .quick-actions { grid-template-columns: 1fr; gap: 10px; }
            .quick-action { padding: 13px; }
            .section-caption { margin-top: 4px; }
        }

        @media (min-width: 1500px) {
            .main { padding-left: 48px; padding-right: 48px; }
            .stats { gap: 22px; }
            .stat-card { min-height: 178px; padding: 26px; }
        }
    
        /* FINAL POLISH: full-width accents, stronger typography, aligned header tools */
        .stat-card::before {
            left: 0 !important;
            right: 0 !important;
            width: 100% !important;
            height: 6px !important;
            border-radius: 0 !important;
            opacity: 1 !important;
            background: linear-gradient(90deg,
                color-mix(in srgb, var(--card-accent, #a51d57) 78%, white),
                var(--card-accent, #a51d57),
                color-mix(in srgb, var(--card-accent, #a51d57) 78%, white)) !important;
        }

        .stat-card {
            padding-top: 31px;
            border-color: color-mix(in srgb, var(--card-accent, #a51d57) 17%, white);
        }

        .topbar-tools {
            display: flex;
            align-items: stretch;
            gap: 12px;
        }

        .live-date-card,
        .admin-label {
            min-height: 66px;
            height: 66px;
            display: flex;
            align-items: center;
            border-radius: 15px;
            padding: 10px 16px;
        }

        .live-date-card {
            min-width: 245px;
            gap: 12px;
            background: linear-gradient(135deg, #fff, #fff3f7);
            border: 1px solid #edcada;
        }

        .live-date-icon {
            width: 44px;
            height: 44px;
            flex: 0 0 44px;
            border-radius: 13px;
            font-size: 20px;
        }

        .live-date-copy span {
            font-size: 11px;
            font-weight: 700;
            line-height: 1.35;
        }

        .live-date-copy strong {
            font-size: 17px;
            font-weight: 800;
            line-height: 1.35;
        }

        .admin-label {
            justify-content: center;
            gap: 10px;
            min-width: 190px;
            font-size: 13px;
            font-weight: 800;
            background: linear-gradient(135deg, #fff, #fff3f7);
            border: 1px solid #edcada;
        }

        .admin-label i { font-size: 19px; }

        .quick-actions {
            gap: 17px;
            margin-top: -5px;
            margin-bottom: 29px;
        }

        .quick-action {
            min-height: 88px;
            padding: 17px 19px;
            gap: 15px;
            border: 1px solid #edcada;
            background: linear-gradient(135deg, #fff 0%, #fff8fb 100%);
            border-radius: 17px;
        }

        .quick-action-icon {
            width: 49px;
            height: 49px;
            flex: 0 0 49px;
            font-size: 22px;
            border-radius: 15px;
            background: linear-gradient(135deg, #ffe5ef, #f8d3e2);
        }

        .quick-action strong {
            font-size: 13px;
            line-height: 1.45;
            font-weight: 800;
            color: #321b28;
        }

        .quick-action small {
            margin-top: 5px;
            font-size: 11px;
            line-height: 1.45;
            font-weight: 600;
            color: #806d78;
        }

        .quick-arrow {
            font-size: 18px;
            font-weight: 800;
        }

        .menu a,
        .menu button {
            font-size: 13px;
            font-weight: 700;
            padding-top: 14px;
            padding-bottom: 14px;
        }

        .menu a i,
        .menu button i { font-size: 18px; }

        .section-caption {
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.15px;
        }

        @media (max-width: 900px) {
            .topbar-tools { width: 100%; }
            .live-date-card, .admin-label { flex: 1 1 0; min-width: 0; }
        }

        @media (max-width: 650px) {
            .topbar-tools { flex-direction: column; }
            .live-date-card, .admin-label {
                width: 100%;
                min-height: 62px;
                height: 62px;
            }
            .quick-action { min-height: 78px; }
            .quick-action strong { font-size: 12px; }
            .quick-action small { font-size: 10px; }
        }

    </style>
</head>

<body>

<aside class="sidebar">
    <div class="brand">
        VELORA
        <small>BEAUTY ADMIN</small>
    </div>

    <div class="admin-profile">
        <div class="admin-avatar">
            <i class="bi bi-person-fill"></i>
        </div>
        <strong>{{ auth()->user()->name }}</strong>
        <p>{{ auth()->user()->role->name }}</p>
    </div>

    <nav class="menu">
        <div class="menu-title">MAIN MENU</div>

        <a href="{{ route('admin.dashboard') }}"
           class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-fill"></i><span>Dashboard</span>
        </a>

        <a href="{{ route('admin.products.index') }}"
           class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
            <i class="bi bi-box-seam"></i><span>Manajemen Produk</span>
        </a>

        <a href="{{ route('admin.categories.index') }}"
           class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
            <i class="bi bi-tags"></i><span>Kategori</span>
        </a>

        <a href="{{ route('admin.brands.index') }}"
           class="{{ request()->routeIs('admin.brands.*') ? 'active' : '' }}">
            <i class="bi bi-bookmark"></i><span>Brand</span>
        </a>

        <a href="{{ route('admin.banners.index') }}"
           class="{{ request()->routeIs('admin.banners.*') ? 'active' : '' }}">
            <i class="bi bi-images"></i><span>Banner</span>
        </a>

        <div class="menu-title">TRANSAKSI</div>

        <a href="{{ route('admin.orders.index') }}"
           class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
            <i class="bi bi-receipt"></i><span>Pesanan</span>
        </a>

        <a href="{{ route('admin.payments.index') }}"
           class="{{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">
            <i class="bi bi-credit-card"></i><span>Pembayaran</span>
        </a>

        <a href="{{ route('admin.shipments.index') }}"
           class="{{ request()->routeIs('admin.shipments.*') ? 'active' : '' }}">
            <i class="bi bi-truck"></i><span>Pengiriman</span>
        </a>

        <a href="{{ route('admin.returns.index') }}"
           class="{{ request()->routeIs('admin.returns.*') ? 'active' : '' }}">
            <i class="bi bi-arrow-counterclockwise"></i><span>Retur</span>
        </a>

        <div class="menu-title">PENGELOLAAN</div>

        <a href="{{ route('admin.customers.index') }}"
           class="{{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">
            <i class="bi bi-people"></i><span>Pelanggan</span>
        </a>

        <a href="{{ route('admin.reviews.index') }}"
           class="{{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}">
            <i class="bi bi-star"></i><span>Ulasan</span>
        </a>

        <a href="{{ route('admin.inventory.index') }}"
           class="{{ request()->routeIs('admin.inventory.*') ? 'active' : '' }}">
            <i class="bi bi-boxes"></i><span>Stok</span>
        </a>

        <a href="{{ route('admin.notifications.index') }}"
           class="{{ request()->routeIs('admin.notifications.*') ? 'active' : '' }}">
            <i class="bi bi-bell"></i><span>Notifikasi</span>
        </a>

        <div class="menu-title">MARKETING</div>

        <a href="{{ route('admin.coupons.index') }}"
           class="{{ request()->routeIs('admin.coupons.*', 'admin.flash-sales.*') ? 'active' : '' }}">
            <i class="bi bi-ticket-perforated"></i><span>Kupon & Promo</span>
        </a>

        <div class="menu-title">AKUN</div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-link">
                <i class="bi bi-box-arrow-left"></i><span>Keluar</span>
            </button>
        </form>
    </nav>
</aside>

<main class="main">
    <div class="main-inner">

        <header class="topbar">
            <div>
                <h1>Dashboard Overview</h1>
                <p>Selamat datang di pusat pengelolaan VELORA.</p>
            </div>

            <div class="topbar-tools">
                <div class="live-date-card">
                    <div class="live-date-icon"><i class="bi bi-calendar-heart"></i></div>
                    <div class="live-date-copy">
                        <span id="live-date">Memuat tanggal...</span>
                        <strong id="live-clock">--:--:--</strong>
                    </div>
                    <span class="live-dot" title="Waktu berjalan"></span>
                </div>
                <div class="admin-label">
                    <i class="bi bi-person-circle"></i>
                    {{ auth()->user()->name }}
                </div>
            </div>
        </header>

        <section class="welcome">
            <h2>Welcome Back, {{ auth()->user()->name }}!</h2>
            <p>Pantau dan kelola seluruh aktivitas toko VELORA dari satu tempat.</p>
            <div class="welcome-tag">
                <i class="bi bi-stars"></i>
                VELORA ADMIN CONTROL CENTER
            </div>
        </section>

        <section class="quick-actions">
            <a href="{{ route('admin.products.index') }}" class="quick-action">
                <span class="quick-action-icon"><i class="bi bi-plus-circle"></i></span>
                <span><strong>Kelola Produk</strong><small>Perbarui katalog toko</small></span>
                <i class="bi bi-arrow-up-right quick-arrow"></i>
            </a>
            <a href="{{ route('admin.orders.index') }}" class="quick-action">
                <span class="quick-action-icon"><i class="bi bi-bag-check"></i></span>
                <span><strong>Lihat Pesanan</strong><small>Pantau transaksi masuk</small></span>
                <i class="bi bi-arrow-up-right quick-arrow"></i>
            </a>
            <a href="{{ route('admin.coupons.index') }}" class="quick-action">
                <span class="quick-action-icon"><i class="bi bi-stars"></i></span>
                <span><strong>Atur Promosi</strong><small>Kupon dan Flash Sale</small></span>
                <i class="bi bi-arrow-up-right quick-arrow"></i>
            </a>
        </section>

        <div class="section-caption">
            <span>RINGKASAN TOKO</span>
            <span><i class="bi bi-activity"></i> Data dashboard</span>
        </div>

        <section class="stats">
            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-box-seam"></i></div>
                <p>Total Produk</p>
                <h3>{{ number_format($totalProducts) }}</h3>
            </div>

            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-people"></i></div>
                <p>Total Pelanggan</p>
                <h3>{{ number_format($totalCustomers) }}</h3>
            </div>

            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-cart-check"></i></div>
                <p>Total Pesanan</p>
                <h3>{{ number_format($totalOrders) }}</h3>
            </div>

            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-cash-stack"></i></div>
                <p>Total Pendapatan</p>
                <h3>Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
            </div>

            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-clock-history"></i></div>
                <p>Pesanan Menunggu</p>
                <h3>{{ number_format($pendingOrders) }}</h3>
            </div>

            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-exclamation-triangle"></i></div>
                <p>Varian Stok Menipis</p>
                <h3>{{ number_format($lowStock) }}</h3>
            </div>
        </section>

        <section class="content-card">
            <div class="content-heading">
                <div>
                    <h3><i class="bi bi-receipt-cutoff me-2" style="color:#94194f"></i>Pesanan Terbaru</h3>
                    <p>Pantau transaksi terbaru yang masuk ke toko VELORA.</p>
                </div>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Nomor Pesanan</th>
                            <th>Pelanggan</th>
                            <th>Total</th>
                            <th>Status Pesanan</th>
                            <th>Status Pembayaran</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($recentOrders as $order)
                            <tr>
                                <td class="order-number">{{ $order->order_number }}</td>
                                <td>{{ $order->user?->name ?? $order->recipient_name }}</td>
                                <td>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                                <td>{{ $order->order_status }}</td>
                                <td>{{ $order->payment_status }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="empty">
                                    <i class="bi bi-inbox"></i>
                                    Belum ada pesanan masuk.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

    </div>
</main>

<script>
    // Jam dan tanggal mengikuti waktu lokal perangkat admin (zona Asia/Jakarta).
    (function () {
        const dateElement = document.getElementById('live-date');
        const clockElement = document.getElementById('live-clock');
        const options = { timeZone: 'Asia/Jakarta' };

        function updateVeloraClock() {
            const now = new Date();
            dateElement.textContent = new Intl.DateTimeFormat('id-ID', {
                ...options, weekday: 'long', day: 'numeric', month: 'long', year: 'numeric'
            }).format(now);
            clockElement.textContent = new Intl.DateTimeFormat('id-ID', {
                ...options, hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false
            }).format(now) + ' WIB';
        }

        updateVeloraClock();
        window.setInterval(updateVeloraClock, 1000);
    })();
</script>

</body>
</html>
