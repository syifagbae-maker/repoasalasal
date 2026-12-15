
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Discover Brands | VELORA</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        :root {
            --pink: #e60078;
            --pink-dark: #c90068;
            --pink-light: #fff0f7;
            --pink-pale: #fffafd;
            --plum: #30232d;
            --muted: #817681;
            --line: #f2dce7;
            --white: #fff;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--pink-pale);
            color: var(--plum);
            font-family: 'DM Sans', sans-serif;
        }

        a {
            text-decoration: none;
        }

        /* ANNOUNCEMENT */
        .announcement {
            min-height: 36px;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            background: var(--pink);
            color: white;
            padding: 8px 12px;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .8px;
            text-align: center;
        }

        /* NAVBAR */
        .main-navbar {
            position: relative;
            z-index: 20;
            background: #fff;
            border-bottom: 1px solid #f2e7ed;
            box-shadow: 0 5px 18px #e6007808;
        }

        .navbar-top {
            min-height: 82px;
            display: grid;
            grid-template-columns: 230px minmax(250px, 1fr) auto;
            gap: 28px;
            align-items: center;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--pink);
        }

        .logo:hover {
            color: var(--pink-dark);
        }

        .logo-symbol {
            font-size: 34px;
            line-height: 1;
        }

        .logo-text {
            display: block;
            font-size: 30px;
            font-weight: 800;
            letter-spacing: 2px;
            line-height: 1;
        }

        .logo small {
            display: block;
            font-size: 8px;
            letter-spacing: 4px;
            text-align: center;
            font-weight: 700;
            margin-top: 5px;
        }

        .search-form {
            position: relative;
            width: 100%;
        }

        .search-form input {
            width: 100%;
            height: 46px;
            border: 2px solid #f3c4db;
            border-radius: 30px;
            padding: 0 55px 0 20px;
            font-size: 13px;
            outline: none;
            background: #fffafd;
        }

        .search-form input:focus {
            border-color: var(--pink);
            box-shadow: 0 0 0 3px #e6007812;
        }

        .search-form button {
            position: absolute;
            right: 5px;
            top: 5px;
            width: 36px;
            height: 36px;
            border: 0;
            border-radius: 50%;
            background: var(--pink);
            color: white;
        }

        .user-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 16px;
            white-space: nowrap;
        }

        .user-actions a,
        .user-actions button {
            color: #332a32;
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
        }

        .user-actions i {
            color: var(--pink);
            font-size: 15px;
            margin-right: 5px;
        }

        .user-actions a:hover,
        .user-actions button:hover {
            color: var(--pink);
        }

        .logout-form {
            display: inline;
            margin: 0;
        }

        .logout-form button {
            border: 0;
            background: none;
            padding: 0;
            color: var(--pink);
            font-weight: 700;
        }

        /* NAVBAR KATEGORI */
        .category-navbar {
            min-height: 53px;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 43px;
        }

        .category-navbar a {
            text-decoration: none;
            color: #383039;
            font-size: 12px;
            font-weight: 800;
            transition: .2s;
            padding: 8px 0;
        }

        .category-navbar a:hover,
        .category-navbar a.active {
            color: var(--pink);
        }

        /* HERO */
        .hero {
            padding: 48px 0 45px;
            background: linear-gradient(
                120deg,
                #fff0f7 0%,
                #fffafd 58%,
                #ffe5f1 100%
            );
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1.15fr .85fr;
            gap: 40px;
            align-items: center;
        }

        .kicker {
            font-size: 10px;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: var(--pink);
            font-weight: 800;
        }

        .hero h1 {
            font: 700 clamp(40px, 5vw, 64px)/1.08 'Playfair Display', serif;
            color: var(--pink-dark);
            max-width: 650px;
            margin: 18px 0;
        }

        .hero p {
            font-size: 14px;
            line-height: 1.9;
            color: var(--muted);
            max-width: 540px;
        }

        .hero-art {
            min-height: 270px;
            border-radius: 24px 90px 24px 24px;
            background: linear-gradient(
                145deg,
                #ffd8e9,
                #fff0f7 58%,
                #f4c5dc
            );
            box-shadow: 0 14px 35px #e6007815;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .hero-art::before,
        .hero-art::after {
            content: '';
            position: absolute;
            border: 1px solid #ffffffb8;
            width: 210px;
            height: 210px;
            border-radius: 50%;
        }

        .hero-art::after {
            width: 280px;
            height: 280px;
        }

        .art-word {
            font: italic 42px 'Playfair Display', serif;
            color: #c90068;
            z-index: 1;
            text-align: center;
        }

        .art-word small {
            display: block;
            font: 800 9px 'DM Sans', sans-serif;
            letter-spacing: 4px;
            text-transform: uppercase;
            margin-top: 12px;
        }

        /* SEARCH BRAND */
        .search-area {
            max-width: 650px;
            margin-top: 27px;
        }

        .searchbox {
            position: relative;
        }

        .searchbox input {
            height: 53px;
            width: 100%;
            border: 1px solid #f3c4db;
            border-radius: 30px;
            background: white;
            padding: 0 50px 0 21px;
            font-size: 13px;
            box-shadow: 0 7px 22px #e600780b;
        }

        .searchbox input:focus {
            border-color: var(--pink);
            box-shadow: 0 0 0 3px #e6007817;
        }

        .search-icon {
            position: absolute;
            right: 19px;
            top: 14px;
            font-size: 20px;
            color: var(--pink);
            pointer-events: none;
        }

        /* CATALOG */
        .catalog {
            padding: 38px 0 80px;
        }

        .catalog-head {
            display: flex;
            justify-content: space-between;
            align-items: end;
            border-bottom: 1px solid var(--line);
            padding-bottom: 19px;
            margin-bottom: 24px;
        }

        .catalog-head h2 {
            font: 600 34px 'Playfair Display', serif;
            margin: 7px 0 0;
            color: var(--plum);
        }

        .count {
            font-size: 12px;
            color: var(--muted);
        }

        /* FILTER */
        .filterbar {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 30px;
        }

        .filter-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: 1px solid #f1d6e3;
            background: #fff;
            padding: 11px 18px;
            font-size: 10px;
            letter-spacing: .7px;
            text-transform: uppercase;
            font-weight: 800;
            color: #71636d;
            border-radius: 30px;
            transition: .2s;
            cursor: pointer;
        }

        .filter-btn i {
            font-size: 12px;
        }

        .filter-btn.active,
        .filter-btn:hover {
            background: var(--pink);
            border-color: var(--pink);
            color: white;
            box-shadow: 0 5px 14px #e6007820;
        }

        /* BRAND GRID */
        .brand-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 22px;
        }

        .brand-item {
            min-width: 0;
        }

        /* BRAND CARD */
        .brand-card {
            display: flex;
            flex-direction: column;
            height: 100%;
            min-height: 320px;
            text-decoration: none;
            color: inherit;
            background: #fff;
            border: 1px solid #f2d7e5;
            border-radius: 22px;
            padding: 23px;
            transition: .25s;
            position: relative;
            overflow: hidden;
            box-shadow: 0 8px 24px #b92c6c0a;
        }

        .brand-card::before {
            content: '';
            position: absolute;
            width: 155px;
            height: 155px;
            border-radius: 50%;
            background: #fff0f7;
            right: -80px;
            top: -85px;
            transition: .3s;
        }

        .brand-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 18px 38px #b92c6c20;
            border-color: #ed9fc5;
            color: inherit;
        }

        .brand-card:hover::before {
            transform: scale(1.4);
        }

        .card-top {
            display: flex;
            align-items: center;
            gap: 16px;
            padding-bottom: 19px;
            border-bottom: 1px solid #f7e8ef;
            position: relative;
            z-index: 1;
        }

        .brand-logo {
            width: 82px;
            height: 82px;
            flex: 0 0 82px;
            background: linear-gradient(145deg, #fff1f7, #fff);
            border: 1px solid #f8e1ec;
            border-radius: 17px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            padding: 8px;
        }

        .brand-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            padding: 5px;
        }

        .initial {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            font: 600 35px 'Playfair Display', serif;
            color: var(--pink);
        }

        .brand-heading {
            min-width: 0;
        }

        .brand-label {
            display: block;
            color: #c76a93;
            font-size: 8px;
            font-weight: 800;
            letter-spacing: 2px;
            margin-bottom: 5px;
        }

        .brand-name {
            font: 600 24px/1.2 'Playfair Display', serif;
            margin: 0 0 8px;
            color: var(--plum);
            overflow-wrap: anywhere;
        }

        .product-count {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 10px;
            color: var(--pink-dark);
            font-weight: 800;
            letter-spacing: .6px;
            text-transform: uppercase;
        }

        .product-count i {
            font-size: 12px;
        }

        .brand-desc {
            font-size: 12px;
            line-height: 1.8;
            color: var(--muted);
            margin: 18px 0;
            min-height: 43px;
        }

        .category-tags {
            display: flex;
            gap: 7px;
            flex-wrap: wrap;
            margin-top: auto;
        }

        .category-tag {
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: .6px;
            padding: 7px 11px;
            background: #fff3f8;
            color: #bd3979;
            border: 1px solid #f8e0eb;
            border-radius: 30px;
            font-weight: 800;
        }

        .more-tag {
            background: white;
            color: #8b7883;
        }

        .card-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px solid #f7e8ef;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: #554650;
        }

        .arrow {
            display: grid;
            place-items: center;
            width: 37px;
            height: 37px;
            border-radius: 50%;
            background: #fff0f7;
            color: var(--pink);
            font-size: 15px;
            transition: .2s;
        }

        .brand-card:hover .arrow {
            background: var(--pink);
            color: white;
            transform: translate(2px, -2px);
        }

        .brand-card:focus-visible,
        .filter-btn:focus-visible {
            outline: 3px solid #e6007840;
            outline-offset: 3px;
        }

        /* EMPTY */
        .empty {
            grid-column: 1 / -1;
            text-align: center;
            padding: 55px 20px;
            border: 1px dashed #edbfd5;
            border-radius: 18px;
            color: var(--muted);
            background: #fff7fb;
        }

        .empty i {
            display: block;
            color: var(--pink);
            font-size: 32px;
            margin-bottom: 15px;
        }

        /* FOOTER */
        footer {
            background: linear-gradient(90deg, #c90068, #e60078);
            color: #fff;
            padding: 25px 0;
            font-size: 11px;
            letter-spacing: .5px;
        }

        /* RESPONSIVE */
        @media(max-width: 1100px) {
            .navbar-top {
                grid-template-columns: 190px 1fr;
            }

            .user-actions {
                grid-column: 1 / -1;
                justify-content: center;
                padding-bottom: 8px;
            }

            .category-navbar {
                gap: 25px;
            }

            .brand-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media(max-width: 767px) {
            .announcement {
                font-size: 9px;
                letter-spacing: .4px;
            }

            .navbar-top {
                display: flex;
                flex-direction: column;
                align-items: stretch;
                gap: 15px;
                padding: 15px 0;
            }

            .logo {
                align-self: flex-start;
            }

            .user-actions {
                width: 100%;
                justify-content: space-between;
                gap: 9px;
                flex-wrap: wrap;
                padding: 0;
            }

            .user-actions a,
            .user-actions button {
                font-size: 10px;
            }

            .category-navbar {
                justify-content: flex-start;
                overflow-x: auto;
                white-space: nowrap;
                gap: 24px;
                padding: 12px 5px;
                min-height: 48px;
            }

            .hero {
                padding: 38px 0 34px;
            }

            .hero-grid {
                grid-template-columns: 1fr;
                gap: 25px;
            }

            .hero h1 {
                font-size: clamp(36px, 10vw, 48px);
            }

            .hero-art {
                min-height: 190px;
                border-radius: 20px;
            }

            .catalog {
                padding-top: 28px;
            }

            .catalog-head {
                align-items: flex-start;
                gap: 10px;
                flex-direction: column;
            }

            .filterbar {
                flex-wrap: nowrap;
                overflow-x: auto;
                padding: 2px 2px 12px;
                scrollbar-width: thin;
            }

            .filter-btn {
                flex: 0 0 auto;
            }

            .brand-grid {
                grid-template-columns: 1fr;
                gap: 16px;
            }

            .brand-card {
                min-height: 280px;
                padding: 19px;
            }

            .brand-logo {
                width: 72px;
                height: 72px;
                flex-basis: 72px;
            }

            .brand-name {
                font-size: 22px;
            }

            .brand-desc {
                min-height: unset;
            }
        }
    </style>
</head>

<body>

    {{-- ANNOUNCEMENT BAR --}}
    <div class="announcement">
        <span><i class="fa-solid fa-check"></i> 100% Original</span>
        <span>|</span>
        <span><i class="fa-solid fa-truck-fast"></i> Gratis Ongkir Min. Belanja Rp199.000</span>
        <span>|</span>
        <span><i class="fa-regular fa-gem"></i> Banyak Promo</span>
        <span>|</span>
        <span><i class="fa-solid fa-sparkles"></i> Beauty Rewards</span>
    </div>

    {{-- NAVBAR UTAMA --}}
    <header class="main-navbar">
        <div class="container">

            <div class="navbar-top">

                <a href="{{ route('home') }}" class="logo">
                    <span class="logo-symbol">✦</span>
                    <span>
                        <span class="logo-text">VELORA</span>
                        <small>BEAUTY & CARE</small>
                    </span>
                </a>

                <form action="{{ route('home') }}" method="GET" class="search-form">
                    <input
                        type="search"
                        name="search"
                        placeholder="Cari produk, brand, atau kategori..."
                        autocomplete="off"
                    >
                    <button type="submit" aria-label="Cari">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </button>
                </form>

                <div class="user-actions">
                    @auth
                        <a href="{{ route('home') }}">
                            <i class="fa-solid fa-user"></i>
                            {{ auth()->user()->name }}
                        </a>

                        <a href="{{ route('wishlist.index') }}">
                            <i class="fa-regular fa-heart"></i>
                            Wishlist
                        </a>

                        <a href="{{ route('cart.index') }}">
                            <i class="fa-solid fa-cart-shopping"></i>
                            Keranjang
                        </a>

                        <form action="{{ route('logout') }}" method="POST" class="logout-form">
                            @csrf
                            <button type="submit">Keluar</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}">
                            <i class="fa-solid fa-user"></i>
                            Masuk
                        </a>

                        <a href="{{ route('register') }}">Daftar</a>
                    @endauth
                </div>

            </div>

            {{-- NAVBAR KATEGORI --}}
            <nav class="category-navbar">
                <a href="{{ route('home') }}">Beranda</a>

                <a href="{{ route('brands.index') }}" class="active">
                    Brands
                </a>

                <a href="{{ url('/#kategori') }}">Makeup</a>
                <a href="{{ url('/#kategori') }}">Skincare</a>
                <a href="{{ url('/#kategori') }}">Haircare</a>
                <a href="{{ url('/#kategori') }}">Bodycare</a>
                <a href="{{ url('/#featured') }}">Best Sellers</a>
                <a href="{{ url('/#promo') }}">Promo</a>
            </nav>

        </div>
    </header>

    {{-- HERO BRANDS --}}
    <header class="hero">
        <div class="container hero-grid">

            <div>
                <div class="kicker">The VELORA Directory</div>

                <h1>
                    Beauty begins with the brands you love.
                </h1>

                <p>
                    Kenali brand pilihanmu dan jelajahi seluruh koleksinya.
                    Dari perawatan kulit hingga makeup, temukan semua
                    kebutuhan kecantikan dalam satu destinasi.
                </p>

                <div class="search-area">
                    <div class="searchbox">
                        <input
                            id="brandSearch"
                            class="form-control"
                            type="search"
                            placeholder="Cari brand atau kategori..."
                            autocomplete="off"
                        >
                        <span class="search-icon">⌕</span>
                    </div>
                </div>
            </div>

            <div class="hero-art">
                <div class="art-word">
                    The beauty<br>
                    selection
                    <small>Curated for you</small>
                </div>
            </div>

        </div>
    </header>

    {{-- BRAND CATALOG --}}
    <main class="container catalog">

        <div class="catalog-head">
            <div>
                <div class="kicker">Browse the directory</div>
                <h2>Our Brands</h2>
            </div>

            <div class="count">
                <strong id="visibleCount">{{ $brands->count() }}</strong>
                brand ditemukan
            </div>
        </div>

        {{-- FILTER KATEGORI --}}
        <div class="filterbar" id="filters" aria-label="Filter kategori brand">

            <button class="filter-btn active" type="button"
                    data-filter="all" aria-pressed="true">
                <i class="fa-solid fa-border-all"></i>
                Semua kategori
            </button>

            <button class="filter-btn" type="button"
                    data-filter="makeup" aria-pressed="false">
                <i class="fa-solid fa-wand-magic-sparkles"></i>
                Makeup
            </button>

            <button class="filter-btn" type="button"
                    data-filter="skincare" aria-pressed="false">
                <i class="fa-solid fa-droplet"></i>
                Skincare
            </button>

            <button class="filter-btn" type="button"
                    data-filter="haircare" aria-pressed="false">
                <i class="fa-solid fa-wind"></i>
                Haircare
            </button>

            <button class="filter-btn" type="button"
                    data-filter="bodycare" aria-pressed="false">
                <i class="fa-solid fa-spa"></i>
                Bodycare
            </button>

        </div>

        {{-- BRAND GRID --}}
        <div class="brand-grid" id="brandGrid">

            @forelse($brands as $brand)

                @php
                    $brandCategories = collect(
                        explode('|', (string) ($brand->category_names ?? ''))
                    )
                    ->map(fn ($name) => trim($name))
                    ->filter()
                    ->unique()
                    ->values();

                    /*
                     * Normalisasi kategori agar kategori produk
                     * dapat masuk ke filter utama.
                     */
                    $categoryText = strtolower(
                        $brandCategories->implode(' ')
                    );

                    $categoryGroups = collect();

                    if (preg_match(
                        '/make.?up|cosmetic|lipstick|foundation|powder|mascara/',
                        $categoryText
                    )) {
                        $categoryGroups->push('makeup');
                    }

                    if (preg_match(
                        '/skin.?care|face|serum wajah|moistur|cleanser|toner|sunscreen/',
                        $categoryText
                    )) {
                        $categoryGroups->push('skincare');
                    }

                    if (preg_match(
                        '/hair|rambut|shampoo|conditioner/',
                        $categoryText
                    )) {
                        $categoryGroups->push('haircare');
                    }

                    if (preg_match(
                        '/body|fragrance|perfume|parfum|lotion|mist|wash/',
                        $categoryText
                    )) {
                        $categoryGroups->push('bodycare');
                    }

                    $logo = $brand->logo ?? null;

                    $logoUrl = null;

                    if ($logo) {
                        $logoUrl = preg_match('/^https?:\/\//i', $logo)
                            ? $logo
                            : asset(
                                'storage/' .
                                ltrim(
                                    preg_replace(
                                        '#^(public/|storage/)#',
                                        '',
                                        $logo
                                    ),
                                    '/'
                                )
                            );
                    }

                    $searchText = strtolower(
                        ($brand->name ?? '') . ' ' .
                        ($brand->description ?? '') . ' ' .
                        $brandCategories->implode(' ') . ' ' .
                        $categoryGroups->implode(' ')
                    );

                    $initial = strtoupper(
                        substr($brand->name ?? 'B', 0, 1)
                    );
                @endphp

                <div
                    class="brand-item"
                    data-name="{{ $searchText }}"
                    data-categories="{{ $categoryGroups->unique()->implode('|') }}"
                >

                    <a
                        class="brand-card"
                        href="{{ route('brands.show', $brand->slug) }}"
                    >

                        {{-- LOGO DAN IDENTITAS BRAND --}}
                        <div class="card-top">

                            <div class="brand-logo">

                                @if($logoUrl)
                                    <img
                                        src="{{ $logoUrl }}"
                                        alt="Logo {{ $brand->name }}"
                                        onerror="this.style.display='none';this.nextElementSibling.style.display='flex'"
                                    >

                                    <span class="initial" style="display:none">
                                        {{ $initial }}
                                    </span>
                                @else
                                    <span class="initial">
                                        {{ $initial }}
                                    </span>
                                @endif

                            </div>

                            <div class="brand-heading">

                                <span class="brand-label">
                                    VELORA BRAND
                                </span>

                                <h3 class="brand-name">
                                    {{ $brand->name }}
                                </h3>

                                <div class="product-count">
                                    <i class="fa-solid fa-box-open"></i>
                                    {{ number_format($brand->product_count ?? 0) }}
                                    produk tersedia
                                </div>

                            </div>

                        </div>

                        {{-- DESKRIPSI --}}
                        <p class="brand-desc">
                            {{ $brand->description ?: 'Temukan produk pilihan dan koleksi terbaik dari '.$brand->name.'.' }}
                        </p>

                        {{-- KATEGORI BRAND --}}
                        <div class="category-tags">

                            @forelse($brandCategories->take(3) as $categoryName)

                                <span class="category-tag">
                                    {{ $categoryName }}
                                </span>

                            @empty

                                <span class="category-tag">
                                    Beauty
                                </span>

                            @endforelse

                            @if($brandCategories->count() > 3)
                                <span class="category-tag more-tag">
                                    +{{ $brandCategories->count() - 3 }}
                                </span>
                            @endif

                        </div>

                        {{-- TOMBOL JELAJAHI --}}
                        <div class="card-bottom">

                            <span>Jelajahi koleksi</span>

                            <span class="arrow">
                                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                            </span>

                        </div>

                    </a>

                </div>

            @empty

                <div class="empty">
                    <i class="fa-solid fa-store"></i>
                    <strong>Belum ada brand tersedia.</strong>
                    <p class="mb-0 mt-2">
                        Brand yang ditambahkan melalui admin akan muncul di sini.
                    </p>
                </div>

            @endforelse

            {{-- HASIL PENCARIAN KOSONG --}}
            <div class="empty d-none" id="noResult">
                <i class="fa-solid fa-magnifying-glass"></i>
                <strong>Brand tidak ditemukan.</strong>
                <p class="mb-0 mt-2">
                    Coba kata kunci atau kategori lain.
                </p>
            </div>

        </div>

    </main>

    {{-- FOOTER --}}
    <footer>
        <div class="container d-flex justify-content-between flex-wrap gap-2">
            <strong>✦ VELORA — BEAUTY & CARE</strong>
            <span>© {{ date('Y') }} VELORA. All rights reserved.</span>
        </div>
    </footer>

    {{-- FILTER DAN PENCARIAN BRAND --}}
    <script>
        (() => {
            const search = document.getElementById('brandSearch');

            const buttons = [
                ...document.querySelectorAll('.filter-btn')
            ];

            const cards = [
                ...document.querySelectorAll('.brand-item')
            ];

            const count = document.getElementById('visibleCount');
            const empty = document.getElementById('noResult');

            let active = 'all';

            function filterBrands() {

                const query = (search?.value || '')
                    .trim()
                    .toLowerCase();

                let visible = 0;

                cards.forEach(card => {

                    const searchable = (
                        card.dataset.name || ''
                    ).toLowerCase();

                    const categories = (
                        card.dataset.categories || ''
                    )
                    .split('|')
                    .filter(Boolean);

                    const matchesText = searchable.includes(query);

                    const matchesCategory =
                        active === 'all' ||
                        categories.includes(active);

                    const show = matchesText && matchesCategory;

                    card.classList.toggle('d-none', !show);

                    if (show) {
                        visible++;
                    }

                });

                if (count) {
                    count.textContent = visible;
                }

                if (empty) {
                    empty.classList.toggle(
                        'd-none',
                        visible !== 0 || cards.length === 0
                    );
                }
            }

            // Pencarian brand
            search?.addEventListener('input', filterBrands);

            // Filter kategori
            buttons.forEach(button => {

                button.addEventListener('click', () => {

                    active = button.dataset.filter || 'all';

                    buttons.forEach(item => {

                        const selected = item === button;

                        item.classList.toggle(
                            'active',
                            selected
                        );

                        item.setAttribute(
                            'aria-pressed',
                            selected ? 'true' : 'false'
                        );

                    });

                    filterBrands();

                });

            });

            // Tampilkan jumlah brand saat halaman dibuka
            filterBrands();

        })();
    </script>

</body>
</html>
