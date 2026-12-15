<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name }} — VELORA</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800;900&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --pink: #ff168f;
            --hot: #f00078;
            --magenta: #c90068;
            --deep: #8f164f;
            --ink: #30202b;
            --muted: #806d7a;
            --line: #f6cddd;
            --blush: #fff0f7;
            --white: #fff;
            --shadow: 0 18px 55px rgba(196, 0, 99, .12);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'DM Sans', sans-serif;
            color: var(--ink);
            min-height: 100vh;
            background:
                radial-gradient(circle at 8% 15%, rgba(255, 22, 143, .13), transparent 25rem),
                radial-gradient(circle at 92% 38%, rgba(255, 111, 181, .16), transparent 27rem),
                linear-gradient(145deg, #fff7fb 0%, #ffedf5 48%, #fff8fc 100%);
        }

        a { color: inherit; text-decoration: none; }
        button, input, select { font: inherit; }

        .announcement {
            color: #fff;
            text-align: center;
            padding: 10px 14px;
            font-size: 11px;
            font-weight: 900;
            letter-spacing: 1.25px;
            background: linear-gradient(90deg, #b90060, #ff168f 48%, #c90068);
            box-shadow: 0 5px 20px rgba(201, 0, 104, .2);
        }

        .site-header {
            background: rgba(255, 255, 255, .94);
            border-bottom: 1px solid #f8d8e6;
            box-shadow: 0 8px 28px rgba(123, 42, 81, .06);
            position: relative;
            z-index: 5;
        }

        .header-inner {
            max-width: 1320px;
            margin: auto;
            padding: 17px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 24px;
        }

        .logo {
            color: var(--hot);
            font: 800 34px 'Playfair Display', serif;
            letter-spacing: 2px;
            line-height: 1;
            white-space: nowrap;
            text-shadow: 0 4px 18px rgba(255, 22, 143, .12);
        }

        .logo small {
            display: block;
            margin-top: 6px;
            text-align: center;
            color: #a65c81;
            font: 900 8px 'DM Sans', sans-serif;
            letter-spacing: 4px;
        }

        .header-links {
            display: flex;
            align-items: center;
            gap: 24px;
            font-size: 12px;
            font-weight: 800;
        }

        .header-links a { transition: color .2s, transform .2s; }
        .header-links a:hover { color: var(--hot); transform: translateY(-1px); }
        .header-links i { color: var(--hot); margin-right: 5px; }

        .main-nav {
            border-top: 1px solid #fff0f6;
            background: #fffafd;
        }

        .nav-inner {
            max-width: 1320px;
            margin: auto;
            padding: 13px 25px;
            display: flex;
            justify-content: center;
            gap: 38px;
            flex-wrap: wrap;
        }

        .nav-inner a {
            font-size: 11px;
            font-weight: 900;
            letter-spacing: 1px;
            transition: color .2s;
        }

        .nav-inner a:hover { color: var(--hot); }

        .breadcrumb {
            max-width: 1240px;
            margin: 27px auto 18px;
            padding: 0 20px;
            color: #8b7885;
            font-size: 12px;
        }

        .breadcrumb a { color: var(--hot); font-weight: 900; }
        .breadcrumb .separator { margin: 0 9px; color: #d8a4bc; }

        .page-wrap {
            max-width: 1320px;
            margin: auto;
            padding: 0 28px;
        }

        .product-card {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, .95fr);
            gap: clamp(25px, 4vw, 54px);
            padding: clamp(18px, 3vw, 34px);
            background: rgba(255, 255, 255, .94);
            border: 1px solid #f8d5e5;
            border-radius: 27px;
            box-shadow: var(--shadow);
            overflow: hidden;
            position: relative;
        }

        .product-card::before {
            content: "";
            position: absolute;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: rgba(255, 22, 143, .055);
            top: -190px;
            right: -100px;
            pointer-events: none;
        }

        .gallery, .product-info { min-width: 0; position: relative; }

        .main-image {
            height: clamp(360px, 40vw, 520px);
            border-radius: 22px;
            border: 1px solid #f8d6e6;
            background:
                radial-gradient(circle at 50% 40%, #fff 0%, #fff5fa 48%, #ffe4f0 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }

        .main-image::after {
            content: "";
            position: absolute;
            inset: 12px;
            border: 1px solid rgba(255, 22, 143, .13);
            border-radius: 15px;
            pointer-events: none;
        }

        .main-image img {
            width: 60%;
            height: 60%;
            max-width: 320px;
            max-height: 320px;
            padding: 8px;
            object-fit: contain;
            position: relative;
            z-index: 1;
            mix-blend-mode: multiply;
        }

        .image-badge {
            position: absolute;
            z-index: 2;
            top: 19px;
            left: 19px;
            padding: 9px 15px;
            border-radius: 30px;
            color: white;
            background: linear-gradient(100deg, #ff168f, #c90068);
            box-shadow: 0 7px 20px rgba(201, 0, 104, .25);
            font-size: 10px;
            font-weight: 900;
            letter-spacing: .8px;
        }

        .gallery-caption {
            margin: 13px 3px 0;
            display: flex;
            align-items: center;
            gap: 8px;
            color: #9a7a8b;
            font-size: 11px;
            font-weight: 700;
        }

        .gallery-caption i { color: var(--hot); font-size: 14px; }

        .product-info { padding: 10px 3px 4px; }

        .brand-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--hot);
            font-size: 11px;
            font-weight: 900;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 13px;
        }

        .brand-label::before {
            content: "";
            width: 23px;
            height: 2px;
            border-radius: 2px;
            background: var(--pink);
        }

        h1 {
            color: #30202b;
            font-size: clamp(27px, 3vw, 39px);
            line-height: 1.16;
            font-weight: 900;
            letter-spacing: -.9px;
            margin-bottom: 13px;
        }

        .rating-line {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            color: #d99a25;
            font-size: 13px;
            font-weight: 900;
        }

        .rating-line .rating-copy {
            color: #927e8b;
            font-size: 11px;
            font-weight: 700;
        }

        .price-panel {
            margin: 23px 0 19px;
            padding: 20px 22px;
            border: 1px solid #ffc4df;
            border-radius: 18px;
            background: linear-gradient(115deg, #fff0f7, #ffe0ef 58%, #fff2f8);
            box-shadow: inset 0 1px 0 #fff, 0 9px 25px rgba(240, 0, 120, .07);
        }

        .price-caption {
            color: #a65c81;
            font-size: 10px;
            font-weight: 900;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        .price-row { display: flex; align-items: center; flex-wrap: wrap; gap: 9px; }

        .price {
            color: #e50078;
            font-size: clamp(26px, 3vw, 34px);
            font-weight: 900;
            letter-spacing: -.7px;
        }

        .old-price {
            color: #a9929f;
            font-size: 13px;
            text-decoration: line-through;
            font-weight: 700;
        }

        .discount {
            padding: 5px 9px;
            border-radius: 7px;
            color: white;
            background: linear-gradient(100deg, #ff168f, #c90068);
            font-size: 9px;
            font-weight: 900;
            letter-spacing: .6px;
        }

        .stock {
            margin-top: 9px;
            color: #31845b;
            font-size: 11px;
            font-weight: 800;
        }

        .stock i { margin-right: 5px; }

        .short-desc {
            color: #786775;
            font-size: 13px;
            line-height: 1.9;
            margin: 18px 0 19px;
        }

        .product-meta {
            border-top: 1px solid #f5e3ec;
            margin-top: 4px;
        }

        .meta-row {
            display: grid;
            grid-template-columns: 112px 1fr;
            gap: 12px;
            padding: 12px 0;
            border-bottom: 1px solid #f5e3ec;
            font-size: 12px;
        }

        .meta-row strong { color: #4a3543; font-weight: 900; }
        .meta-row span { color: #826f7b; font-weight: 600; }

        .buy-form { margin-top: 20px; }

        .field-label {
            display: block;
            color: #44313e;
            font-size: 12px;
            font-weight: 900;
            margin-bottom: 9px;
        }

        .variant-select {
            width: 100%;
            min-height: 48px;
            padding: 0 15px;
            border: 1px solid #f0bfd5;
            border-radius: 12px;
            outline: none;
            background: #fffafd;
            color: #513c49;
            font-size: 12px;
            font-weight: 800;
            transition: border-color .2s, box-shadow .2s;
        }

        .variant-select:focus {
            border-color: var(--pink);
            box-shadow: 0 0 0 4px rgba(255, 22, 143, .1);
        }

        .quantity-block { margin-top: 18px; }

        .quantity-control {
            display: inline-flex;
            align-items: center;
            overflow: hidden;
            border: 1px solid #f0bfd5;
            border-radius: 12px;
            background: white;
        }

        .quantity-control button {
            width: 43px;
            height: 43px;
            border: 0;
            color: #d90070;
            background: #fff0f7;
            font-size: 21px;
            font-weight: 700;
            cursor: pointer;
            transition: background .2s;
        }

        .quantity-control button:hover { background: #ffd6e9; }

        .quantity-control input {
            width: 52px;
            height: 43px;
            border: 0;
            outline: 0;
            text-align: center;
            color: #44313e;
            font-weight: 900;
            background: white;
        }

        .action-buttons {
            display: grid;
            grid-template-columns: 1.2fr 1fr;
            gap: 11px;
            margin-top: 22px;
        }

        .btn {
            min-height: 51px;
            border-radius: 13px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 12px 15px;
            font-size: 11px;
            font-weight: 900;
            letter-spacing: .5px;
            cursor: pointer;
            transition: transform .2s, box-shadow .2s, background .2s;
        }

        .btn:hover { transform: translateY(-3px); }

        .btn-primary {
            color: white;
            border: 0;
            background: linear-gradient(100deg, #ff168f, #e00078 55%, #bd005f);
            box-shadow: 0 9px 22px rgba(224, 0, 120, .25);
        }

        .btn-primary:hover { box-shadow: 0 13px 28px rgba(224, 0, 120, .32); }

        .btn-outline {
            color: #d50070;
            border: 1px solid #ef9fc4;
            background: white;
        }

        .btn-outline:hover { background: #fff0f7; }

        .trust-row {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
            margin-top: 20px;
        }

        .trust-item {
            display: flex;
            align-items: center;
            gap: 7px;
            color: #8a7180;
            font-size: 10px;
            font-weight: 800;
        }

        .trust-item i { color: var(--hot); font-size: 16px; }

        .details-panel {
            margin-top: 25px;
            padding: clamp(21px, 3vw, 32px);
            background: rgba(255, 255, 255, .95);
            border: 1px solid #f7d4e4;
            border-radius: 23px;
            box-shadow: 0 12px 35px rgba(196, 0, 99, .07);
        }

        .section-kicker {
            color: var(--hot);
            font-size: 10px;
            font-weight: 900;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 7px;
        }

        .details-panel h2, .related-section h2 {
            color: #382633;
            font-size: 24px;
            font-weight: 900;
            letter-spacing: -.5px;
        }

        .details-panel h3 {
            color: #4a3543;
            font-size: 15px;
            font-weight: 900;
            margin: 22px 0 8px;
        }

        .details-panel p {
            color: #7d6a77;
            font-size: 13px;
            line-height: 1.95;
            white-space: pre-line;
        }

        .related-section {
            max-width: 1320px;
            margin: 42px auto 58px;
            padding: 0 20px;
        }

        .related-heading {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 18px;
        }

        .related-heading a {
            color: var(--hot);
            font-size: 11px;
            font-weight: 900;
        }

        .related-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 15px;
        }

        .related-card {
            overflow: hidden;
            border: 1px solid #f6d2e2;
            border-radius: 17px;
            background: white;
            box-shadow: 0 7px 22px rgba(130, 43, 83, .07);
            transition: transform .2s, box-shadow .2s;
        }

        .related-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 14px 30px rgba(201, 0, 104, .13);
        }

        .related-image {
            height: 175px;
            padding: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(145deg, #fff5fa, #ffe5f1);
        }

        .related-image img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            mix-blend-mode: multiply;
        }

        .related-placeholder {
            color: #e22b88;
            font-size: 35px;
        }

        .related-info { padding: 14px; }
        .related-info small {
            color: #c34b88;
            font-size: 9px;
            font-weight: 900;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .related-info h3 {
            min-height: 38px;
            margin: 6px 0 9px;
            color: #3d2c38;
            font-size: 12px;
            line-height: 1.55;
            font-weight: 900;
        }

        .related-info b { color: #e00078; font-size: 13px; }

        footer {
            padding: 27px 20px;
            color: #ffe6f1;
            text-align: center;
            font-size: 11px;
            background: linear-gradient(105deg, #8f164f, #c90068 50%, #8f164f);
        }

        /* HEADER DISELARASKAN DENGAN HALAMAN HOME VELORA */
        .announcement {
            min-height: 36px;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
            gap: 18px;
            padding: 7px 14px;
            background: linear-gradient(90deg, #df8bad, #e9a3bd, #d984aa);
            color: #fff;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .45px;
        }
        .site-header {
            position: sticky;
            top: 0;
            z-index: 50;
            background: rgba(255, 250, 253, .97);
            backdrop-filter: blur(14px);
            box-shadow: 0 4px 18px rgba(94, 49, 73, .06);
            border-bottom: 1px solid #f2e2ea;
        }
        .header-main {
            max-width: 1460px;
            min-height: 78px;
            margin: auto;
            padding: 12px 34px;
            display: grid;
            grid-template-columns: 230px minmax(220px, 1fr) auto;
            align-items: center;
            gap: 28px;
        }
        .logo {
            color: #c93681;
            font: 700 36px 'Playfair Display', serif;
            letter-spacing: 2px;
            line-height: 1;
            text-shadow: none;
        }
        .logo small {
            display: block;
            margin-top: 5px;
            text-align: center;
            color: #a66b89;
            font: 800 8px 'DM Sans', sans-serif;
            letter-spacing: 4px;
        }
        .header-search { position: relative; width: 100%; }
        .header-search input {
            width: 100%; height: 44px; padding: 0 48px 0 20px;
            border: 1px solid #edcada; border-radius: 28px; outline: none;
            background: #fff; color: #594b55; font-size: 12px;
            box-shadow: 0 2px 7px rgba(119, 68, 94, .035);
        }
        .header-search input:focus { border-color: #df81ad; box-shadow: 0 0 0 3px rgba(217,67,142,.09); }
        .header-search input::placeholder { color: #a497a0; }
        .header-search button {
            position: absolute; right: 8px; top: 6px; width: 32px; height: 32px;
            border: 0; border-radius: 50%; background: transparent; color: var(--pink);
            font-size: 20px; cursor: pointer;
        }
        .header-links {
            display: flex; align-items: center; justify-content: flex-end;
            gap: 20px; font-size: 12px; font-weight: 800; white-space: nowrap;
        }
        .header-links a { display: inline-flex; align-items: center; gap: 6px; transition: .2s; }
        .header-links a:hover { color: var(--hot); transform: translateY(-1px); }
        .header-links i { color: #c93681; margin: 0; font-size: 15px; }
        .header-logout { display: inline-flex; }
        .header-logout button { border: 0; background: transparent; color: #9b5278; font-size: 12px; font-weight: 800; cursor: pointer; }
        .header-logout button:hover { color: var(--hot); }
        .main-nav { background: #fff9fc; border-top: 1px solid #f7eaf0; }
        .nav-inner {
            max-width: 1460px; min-height: 47px; margin: auto; padding: 0 34px;
            display: flex; justify-content: center; align-items: center;
            gap: clamp(18px, 3vw, 43px); overflow-x: auto;
        }
        .nav-inner a {
            position: relative; padding: 15px 0; color: #3e333c;
            font-size: 12px; font-weight: 900; letter-spacing: .65px; white-space: nowrap;
        }
        .nav-inner a::after {
            content: ''; position: absolute; left: 0; right: 100%; bottom: 8px;
            height: 2px; background: var(--pink); transition: .2s;
        }
        .nav-inner a:hover, .nav-inner a.active { color: var(--hot); }
        .nav-inner a:hover::after, .nav-inner a.active::after { right: 0; }
        @media (max-width: 900px) {
            .header-main { grid-template-columns: 1fr auto; gap: 12px 18px; padding: 13px 20px; }
            .header-search { grid-column: 1 / -1; grid-row: 2; }
            .header-links { gap: 14px; }
            .nav-inner { justify-content: flex-start; }
        }
        @media (max-width: 600px) {
            .announcement { gap: 8px; font-size: 8px; }
            .header-main { padding: 12px 15px; grid-template-columns: 1fr; }
            .logo { font-size: 29px; justify-self: start; }
            .logo small { text-align: left; padding-left: 8px; }
            .header-links { grid-row: 2; justify-content: space-between; gap: 8px; font-size: 10px; }
            .header-search { grid-row: 3; }
            .nav-inner { padding: 0 16px; gap: 23px; min-height: 43px; }
            .nav-inner a { font-size: 11px; }
            .product-card { grid-template-columns: 1fr; }
        }

        @media (max-width: 900px) {
            .product-card { grid-template-columns: 1fr; }
            .main-image { height: min(68vw, 500px); }
            .related-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        }

        @media (max-width: 600px) {
            .header-inner { padding: 14px 16px; align-items: flex-start; }
            .logo { font-size: 27px; }
            .header-links { gap: 11px; font-size: 10px; flex-wrap: wrap; justify-content: flex-end; }
            .header-links i { margin-right: 2px; }
            .nav-inner { justify-content: flex-start; flex-wrap: nowrap; overflow-x: auto; gap: 23px; padding: 13px 17px; }
            .nav-inner a { white-space: nowrap; }
            .breadcrumb { margin: 19px auto 14px; }
            .product-card { padding: 14px; gap: 22px; border-radius: 20px; }
            .main-image { height: 310px; border-radius: 16px; }
            .main-image img {
                width: 65%;
                height: 65%;
                max-width: 230px;
                max-height: 230px;
                padding: 8px;
            }
            h1 { font-size: 27px; }
            .price-panel { padding: 17px; }
            .action-buttons { grid-template-columns: 1fr; }
            .trust-row { grid-template-columns: 1fr; gap: 10px; }
            .details-panel { margin-top: 17px; padding: 21px; }
            .related-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 11px; }
            .related-image { height: 145px; }
            .related-heading { align-items: flex-start; }
            .related-section { margin-top: 32px; }
        }
    </style>
</head>
<body>
    <div class="announcement">
        <span>✓ 100% Original</span><span>|</span>
        <span>♧ Gratis Ongkir Min. Belanja Rp199.000</span><span>|</span>
        <span>◇ Banyak Promo</span><span>|</span>
        <span>✧ Beauty Rewards</span>
    </div>

    <header class="site-header">
        <div class="header-main">
            <a href="{{ route('home') }}" class="logo">✦ VELORA<small>BEAUTY & CARE</small></a>

            <form class="header-search" action="{{ route('home') }}" method="GET">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari produk, brand, atau kategori..." aria-label="Cari produk">
                <button type="submit" aria-label="Cari">⌕</button>
            </form>

            <div class="header-links">
                @guest
                    <a href="{{ route('login') }}"><i class="bi bi-person"></i><span>Masuk / Daftar</span></a>
                    <a href="{{ route('login') }}"><i class="bi bi-heart"></i><span>Wishlist</span></a>
                    <a href="{{ route('login') }}"><i class="bi bi-bag"></i><span>Keranjang</span></a>
                @else
                    <a href="{{ route('home') }}"><i class="bi bi-person-circle"></i><span>{{ Auth::user()->name }}</span></a>
                    <a href="{{ route('wishlist.index') }}"><i class="bi bi-heart"></i><span>Wishlist</span></a>
                    <a href="{{ route('cart.index') }}"><i class="bi bi-bag"></i><span>Keranjang</span></a>
                    <form class="header-logout" action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit">Keluar</button>
                    </form>
                @endguest
            </div>
        </div>

        <nav class="main-nav">
            <div class="nav-inner">
                <a href="{{ route('home') }}">HOME</a>
                <a href="{{ route('home') }}#kategori">SKINCARE</a>
                <a href="{{ route('home') }}#kategori">MAKEUP</a>
                <a href="{{ \Illuminate\Support\Facades\Route::has('brands.index') ? route('brands.index') : route('home') }}">BRANDS</a>
                <a href="{{ route('home') }}#promo">PROMO</a>
            </div>
        </nav>
    </header>

    <div class="breadcrumb">
        <a href="{{ route('home') }}">Beranda</a>
        <span class="separator">/</span>
        <span>{{ $product->category_name ?? 'Beauty & Care' }}</span>
        <span class="separator">/</span>
        <strong>{{ $product->name }}</strong>
    </div>

    <main class="page-wrap">
        <section class="product-card">
            <div class="gallery">
                <div class="main-image">
                    <span class="image-badge"><i class="bi bi-stars"></i> VELORA BEAUTY PICK</span>

                    @php
                        // Gambar utama wajib berasal dari product_images melalui StoreController.
                        $image = $product->gallery_image ?? null;

                        if ($image) {
                            $image = str_replace('\\', '/', $image);
                            $image = preg_replace(
                                '#^(public/|storage/|app/public/)#i',
                                '',
                                ltrim($image, '/')
                            );

                            $imageUrl = preg_match('/^https?:\/\//i', $image)
                                ? $image
                                : asset('storage/' . $image);
                        } else {
                            $imageUrl = null;
                        }
                    @endphp

                    @if($imageUrl)
                        <img
                            src="{{ $imageUrl }}"
                            alt="{{ $product->name }}"
                            onerror="this.style.display='none';"
                        >
                    @else
                        <div class="related-placeholder">
                            <i class="bi bi-image"></i>
                            <span>Foto produk belum tersedia</span>
                        </div>
                    @endif
                </div>

                <div class="gallery-caption">
                    <i class="bi bi-camera"></i>
                    <span>Produk pilihan untuk beauty routine kamu</span>
                </div>
            </div>

            <div class="product-info">
                <div class="brand-label">{{ $product->brand_name ?? 'VELORA BEAUTY' }}</div>
                <h1>{{ $product->name }}</h1>

                <div class="rating-line">
                    <span aria-label="Produk pilihan">★★★★★</span>
                    <span class="rating-copy">Beauty favorite · VELORA selection</span>
                </div>

                <div class="price-panel">
                    <div class="price-caption">Harga spesial untukmu</div>
                    <div class="price-row">
                        <span class="price">Rp {{ number_format($product->discount_price ?: $product->price, 0, ',', '.') }}</span>

                        @if($product->discount_price)
                            <span class="old-price">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                            @if($product->price > 0)
                                <span class="discount">PROMO</span>
                            @endif
                        @endif
                    </div>
                    <div class="stock"><i class="bi bi-check-circle-fill"></i>Produk tersedia di VELORA</div>
                </div>

                <p class="short-desc">
                    {{ $product->description ?: 'Temukan pilihan beauty essentials dari VELORA untuk melengkapi rutinitas perawatan dan kecantikanmu.' }}
                </p>

                <div class="product-meta">
                    <div class="meta-row">
                        <strong><i class="bi bi-award"></i> Brand</strong>
                        <span>{{ $product->brand_name ?? 'VELORA BEAUTY' }}</span>
                    </div>
                    <div class="meta-row">
                        <strong><i class="bi bi-grid"></i> Kategori</strong>
                        <span>{{ $product->category_name ?? 'Beauty & Care' }}</span>
                    </div>
                    @if(!empty($product->sku))
                        <div class="meta-row">
                            <strong><i class="bi bi-upc"></i> SKU</strong>
                            <span>{{ $product->sku }}</span>
                        </div>
                    @endif
                </div>

                @if($variants->count())
                    <form method="POST" action="{{ route('cart.store') }}" id="add-to-cart-form" class="buy-form">
                        @csrf

                        <div>
                            <label class="field-label" for="product_variant_id">Pilih varian produk</label>
                            <select
                                id="product_variant_id"
                                name="product_variant_id"
                                class="variant-select"
                                required
                            >
                                @foreach($variants as $variant)
                                    <option
                                        value="{{ $variant->id }}"
                                        {{ $variant->stock !== null && $variant->stock < 1 ? 'disabled' : '' }}
                                    >
                                        {{ $variant->variant_name }} — Rp {{ number_format($variant->price, 0, ',', '.') }}
                                        (Stok: {{ $variant->stock ?? 'Tersedia' }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="quantity-block">
                            <label class="field-label" for="quantity">Jumlah produk</label>
                            <div class="quantity-control">
                                <button type="button" id="minus" aria-label="Kurangi jumlah">−</button>
                                <input id="quantity" name="quantity" type="number" value="1" min="1" max="99" required>
                                <button type="button" id="plus" aria-label="Tambah jumlah">+</button>
                            </div>
                        </div>

                        <div class="action-buttons">
                            <button class="btn btn-primary" type="submit">
                                <i class="bi bi-bag-plus"></i> TAMBAH KE KERANJANG
                            </button>
                            <a class="btn btn-outline" href="{{ auth()->check() ? route('cart.index') : route('login') }}">
                                <i class="bi bi-bag-heart"></i> LIHAT KERANJANG
                            </a>
                        </div>
                    </form>
                @else
                    <div class="price-panel" style="color:#a92f6b;font-size:13px">
                        Varian produk belum tersedia. Silakan hubungi admin toko.
                    </div>
                @endif

                <div class="trust-row">
                    <div class="trust-item"><i class="bi bi-shield-check"></i><span>Belanja aman</span></div>
                    <div class="trust-item"><i class="bi bi-box-seam"></i><span>Produk pilihan</span></div>
                    <div class="trust-item"><i class="bi bi-heart"></i><span>Beauty with love</span></div>
                </div>
            </div>
        </section>

        <section class="details-panel">
            <div class="section-kicker">Get to know your beauty</div>
            <h2>Detail Produk</h2>

            <h3><i class="bi bi-stars" style="color:#ff168f"></i> Tentang produk</h3>
            <p>{{ $product->description ?: 'Informasi lengkap produk akan segera tersedia.' }}</p>

            @if(!empty($product->ingredients))
                <h3><i class="bi bi-flower1" style="color:#ff168f"></i> Ingredients / Kandungan</h3>
                <p>{{ $product->ingredients }}</p>
            @endif

            @if(!empty($product->how_to_use))
                <h3><i class="bi bi-droplet-half" style="color:#ff168f"></i> Cara Pemakaian</h3>
                <p>{{ $product->how_to_use }}</p>
            @endif
        </section>
    </main>

    @if($relatedProducts->count())
        <section class="related-section">
            <div class="related-heading">
                <div>
                    <div class="section-kicker">Picked for your routine</div>
                    <h2>Produk Serupa</h2>
                </div>
                <a href="{{ route('home') }}">Jelajahi produk <i class="bi bi-arrow-right"></i></a>
            </div>

            <div class="related-grid">
                @foreach($relatedProducts as $related)
                    <a href="{{ route('products.show', $related->id) }}" class="related-card">
                        <div class="related-image">
                            @php
                                // Produk serupa juga wajib memakai gambar dari product_images.
                                $relatedImage = $related->gallery_image ?? null;

                                if ($relatedImage) {
                                    $relatedImage = str_replace('\\', '/', $relatedImage);
                                    $relatedImage = preg_replace(
                                        '#^(public/|storage/|app/public/)#i',
                                        '',
                                        ltrim($relatedImage, '/')
                                    );

                                    $relatedImageUrl = preg_match('/^https?:\/\//i', $relatedImage)
                                        ? $relatedImage
                                        : asset('storage/' . $relatedImage);
                                } else {
                                    $relatedImageUrl = null;
                                }
                            @endphp

                            @if($relatedImageUrl)
                                <img
                                    src="{{ $relatedImageUrl }}"
                                    alt="{{ $related->name }}"
                                    loading="lazy"
                                    onerror="this.style.display='none';"
                                >
                            @else
                                <div class="related-placeholder">
                                    <i class="bi bi-image"></i>
                                </div>
                            @endif
                        </div>

                        <div class="related-info">
                            <small>{{ $related->brand_name ?? 'VELORA BEAUTY' }}</small>
                            <h3>{{ $related->name }}</h3>
                            <b>Rp {{ number_format($related->discount_price ?: $related->price, 0, ',', '.') }}</b>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    <footer>
        © {{ date('Y') }} VELORA Beauty & Care. Discover your beauty, define your confidence.
    </footer>

    <script>
        const quantity = document.getElementById('quantity');
        const minus = document.getElementById('minus');
        const plus = document.getElementById('plus');

        if (quantity && minus && plus) {
            minus.addEventListener('click', () => {
                const min = Number(quantity.min || 1);
                quantity.value = Math.max(min, Number(quantity.value || 1) - 1);
            });

            plus.addEventListener('click', () => {
                const max = Number(quantity.max || 99);
                quantity.value = Math.min(max, Number(quantity.value || 1) + 1);
            });

            quantity.addEventListener('change', () => {
                const min = Number(quantity.min || 1);
                const max = Number(quantity.max || 99);
                quantity.value = Math.min(max, Math.max(min, Number(quantity.value || 1)));
            });
        }
    </script>
</body>
</html>
