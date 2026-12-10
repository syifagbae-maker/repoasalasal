
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Produk | VELORA</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
            color: #171217;
            background:
                radial-gradient(circle at top left, #f8dce8, transparent 38%),
                linear-gradient(135deg, #fff0f5, #f9e5ed, #fceff4);
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 245px;
            min-height: 100vh;
            height: 100vh;
            overflow-y: auto;
            flex-shrink: 0;
            position: sticky;
            top: 0;
            background: linear-gradient(180deg, #8e1748, #681b3b);
            color: white;
            padding: 28px 18px;
            scrollbar-width: thin;
            scrollbar-color: #d58aa9 transparent;
        }

        .brand {
            font-size: 25px;
            font-weight: 800;
            letter-spacing: 3px;
            padding: 0 12px 35px;
        }

        .menu-label {
            color: #f2cbd9;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
            padding: 15px 12px 10px;
        }

        .menu {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #f9eaf0;
            text-decoration: none;
            padding: 11px 12px;
            border-radius: 9px;
            margin-bottom: 5px;
            font-weight: 600;
            transition: .2s;
        }

        .menu i {
            width: 18px;
            text-align: center;
            font-size: 15px;
            flex-shrink: 0;
        }

        .menu:hover {
            background: rgba(255,255,255,.12);
            color: white;
        }

        .menu.active {
            background: white;
            color: #8e1748;
            font-weight: 800;
        }

        .main {
            flex: 1;
            min-width: 0;
        }

        .topbar {
            height: 72px;
            background: rgba(255,255,255,.96);
            border-bottom: 1px solid #f0d9e3;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 35px;
        }

        .topbar strong {
            font-size: 14px;
            font-weight: 800;
        }

        .user-name {
            font-weight: 700;
            color: #34232c;
        }

        .content {
            padding: 35px;
            max-width: 1500px;
            margin: auto;
        }

        .heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        h1 {
            font-size: 25px;
            margin: 0 0 6px;
            font-weight: 800;
            color: #171217;
        }

        .subtitle {
            color: #66545e;
            font-weight: 500;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: linear-gradient(135deg, #a83f6c, #831b49);
            color: white;
            border: none;
            border-radius: 9px;
            padding: 12px 19px;
            font: inherit;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 0 5px 14px rgba(132,23,72,.18);
            transition: .2s;
        }

        .btn:hover {
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(132,23,72,.24);
        }

        .panel {
            background: #fff;
            border: 1px solid #f0dce5;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 8px 28px rgba(94,35,59,.07);
            width: 100%;
            min-width: 0;
        }

        .filters {
            display: flex;
            gap: 10px;
            margin-bottom: 22px;
            flex-wrap: wrap;
        }

        input, select {
            height: 44px;
            border: 1px solid #e8d8e0;
            border-radius: 8px;
            padding: 0 13px;
            font: inherit;
            font-weight: 500;
            color: #171217;
            background: #fffafd;
            outline: none;
        }

        input {
            flex: 1;
            min-width: 180px;
        }

        input:focus, select:focus {
            border-color: #a83f6c;
            box-shadow: 0 0 0 3px rgba(168,63,108,.10);
        }

        .filter-btn {
            background: #f6e1ea;
            color: #831b49;
            border: 1px solid #efcfdd;
            border-radius: 8px;
            padding: 0 19px;
            font: inherit;
            font-weight: 700;
            cursor: pointer;
        }

        .table-wrap {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th {
            text-align: left;
            background: #fff2f6;
            color: #38212c;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .4px;
            padding: 15px 13px;
            border-bottom: 1px solid #f0dce5;
        }

        td {
            padding: 16px 13px;
            border-bottom: 1px solid #f3eaf0;
            color: #211a1f;
            font-weight: 500;
            vertical-align: middle;
        }

        tbody tr:hover {
            background: #fffafd;
        }

        .product-photo {
            width: 65px;
            height: 65px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid #f0dce5;
            background: #fff0f5;
            display: block;
        }

        .no-photo {
            width: 65px;
            height: 65px;
            border-radius: 10px;
            background: #fff0f5;
            color: #a83f6c;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #f0dce5;
        }

        .no-photo i {
            font-size: 24px;
        }

        .product-name {
            font-weight: 700;
            color: #171217;
        }

        .muted {
            color: #76636d;
            font-size: 11px;
            font-weight: 500;
        }

        .status {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
        }

        .active-status {
            color: #176b42;
            background: #e5f5eb;
        }

        .inactive-status {
            color: #92551a;
            background: #fff0d9;
        }

        .empty {
            text-align: center;
            padding: 55px 15px;
            color: #66545e;
            font-weight: 600;
        }

        .empty i {
            display: block;
            font-size: 35px;
            color: #c47b9b;
            margin-bottom: 12px;
        }

        .pagination {
            padding-top: 22px;
        }

        .pagination nav > div:first-child {
            display: none;
        }

        .pagination nav > div:last-child {
            display: flex;
            justify-content: flex-end;
        }

        .pagination a,
        .pagination span {
            font-weight: 600;
        }

        @media(max-width: 600px) {
            .sidebar {
                width: 76px;
                padding: 22px 9px;
            }

            .brand {
                font-size: 12px;
                padding: 0 0 30px;
                text-align: center;
            }

            .menu {
                justify-content: center;
                padding: 12px 5px;
                font-size: 0;
            }

            .menu i {
                font-size: 18px;
            }

            .menu-label {
                font-size: 0;
                padding: 8px;
            }

            .content {
                padding: 22px 15px;
            }

            .topbar {
                padding: 0 15px;
            }

            .heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .panel {
                padding: 15px;
            }

            .filters {
                flex-direction: column;
            }

            .filters input,
            .filters select,
            .filters button {
                width: 100%;
                min-height: 42px;
            }
        }
    </style>
</head>

<body>
<div class="layout">

    <aside class="sidebar">

        <div class="brand">VELORA.</div>

        <div class="menu-label">MAIN MENU</div>

        <a href="{{ route('admin.dashboard') }}" class="menu">
            <i class="bi bi-grid"></i>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('admin.products.index') }}" class="menu active">
            <i class="bi bi-box-seam"></i>
            <span>Manajemen Produk</span>
        </a>

        <a href="{{ route('admin.categories.index') }}" class="menu">
            <i class="bi bi-tags"></i>
            <span>Kategori</span>
        </a>

        <a href="#" class="menu">
            <i class="bi bi-bookmark"></i>
            <span>Brand</span>
        </a>

        <a href="#" class="menu">
            <i class="bi bi-images"></i>
            <span>Banner</span>
        </a>

        <div class="menu-label">TRANSAKSI</div>

        <a href="#" class="menu">
            <i class="bi bi-receipt"></i>
            <span>Pesanan</span>
        </a>

        <a href="#" class="menu">
            <i class="bi bi-credit-card"></i>
            <span>Pembayaran</span>
        </a>

        <a href="#" class="menu">
            <i class="bi bi-truck"></i>
            <span>Pengiriman</span>
        </a>

        <a href="#" class="menu">
            <i class="bi bi-arrow-counterclockwise"></i>
            <span>Retur</span>
        </a>

        <div class="menu-label">PENGELOLAAN</div>

        <a href="#" class="menu">
            <i class="bi bi-people"></i>
            <span>Pelanggan</span>
        </a>

        <a href="#" class="menu">
            <i class="bi bi-star"></i>
            <span>Ulasan</span>
        </a>

        <a href="#" class="menu">
            <i class="bi bi-boxes"></i>
            <span>Stok</span>
        </a>

        <a href="#" class="menu">
            <i class="bi bi-bell"></i>
            <span>Notifikasi</span>
        </a>

        <div class="menu-label">PENGATURAN</div>

        <a href="#" class="menu">
            <i class="bi bi-person-gear"></i>
            <span>Pengguna</span>
        </a>

        <a href="#" class="menu">
            <i class="bi bi-shield-lock"></i>
            <span>Role & Hak Akses</span>
        </a>

        <a href="#" class="menu">
            <i class="bi bi-clock-history"></i>
            <span>Log Aktivitas</span>
        </a>

    </aside>

    <main class="main">

        <header class="topbar">
            <strong>Manajemen Toko</strong>
            <span class="user-name">{{ auth()->user()->name }}</span>
        </header>

        <section class="content">

            <div class="heading">
                <div>
                    <h1>Manajemen Produk</h1>
                    <div class="subtitle">
                        Kelola katalog produk kecantikan VELORA.
                    </div>
                </div>

                <a href="{{ route('admin.products.create') }}" class="btn">
                    <i class="bi bi-plus-lg"></i>
                    Tambah Produk
                </a>
            </div>

            <div class="panel">

                @if(session('success'))
                    <div style="background:#e5f5eb;color:#176b42;padding:13px 15px;border-radius:8px;margin-bottom:18px;font-weight:600;">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div style="background:#fde8e8;color:#a32132;padding:13px 15px;border-radius:8px;margin-bottom:18px;font-weight:600;">
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form method="GET"
                      action="{{ route('admin.products.index') }}"
                      class="filters">

                    <input
                        type="text"
                        name="search"
                        placeholder="Cari nama produk atau SKU..."
                        value="{{ request('search') }}"
                    >

                    <select name="category">
                        <option value="">Semua Kategori</option>

                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                @selected(request('category') == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>

                    <select name="status">
                        <option value="">Semua Status</option>

                        <option value="1" @selected(request('status') === '1')>
                            Aktif
                        </option>

                        <option value="0" @selected(request('status') === '0')>
                            Nonaktif
                        </option>
                    </select>

                    <button type="submit" class="filter-btn">
                        <i class="bi bi-funnel"></i>
                        Filter
                    </button>
                </form>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>FOTO</th>
                                <th>PRODUK</th>
                                <th>SKU</th>
                                <th>KATEGORI</th>
                                <th>BRAND</th>
                                <th>HARGA</th>
                                <th>STATUS</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($products as $product)
                                <tr>
                                    <td>
                                        @php
                                            $primaryImage = $product->images->firstWhere('is_primary', true)
                                                ?? $product->images->first();
                                        @endphp

                                        @if($primaryImage && $primaryImage->image)
                                            <img
                                                src="{{ asset('storage/' . $primaryImage->image) }}"
                                                alt="{{ $product->name }}"
                                                class="product-photo"
                                                loading="lazy"
                                            >
                                        @else
                                            <div class="no-photo">
                                                <i class="bi bi-image"></i>
                                            </div>
                                        @endif
                                    </td>

                                    <td>
                                        <div class="product-name">
                                            {{ $product->name }}
                                        </div>

                                        <div class="muted">
                                            ID: {{ $product->id }}
                                        </div>
                                    </td>

                                    <td>{{ $product->sku ?? '-' }}</td>

                                    <td>
                                        {{ $product->category?->name ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $product->brand?->name ?? '-' }}
                                    </td>

                                    <td>
                                        Rp {{ number_format($product->price, 0, ',', '.') }}
                                    </td>

                                    <td>
                                        @if($product->is_active)
                                            <span class="status active-status">
                                                Aktif
                                            </span>
                                        @else
                                            <span class="status inactive-status">
                                                Nonaktif
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7">
                                        <div class="empty">
                                            <i class="bi bi-box-seam"></i>
                                            Belum ada produk yang tersedia.
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="pagination">
                    {{ $products->links() }}
                </div>

            </div>
        </section>
    </main>
</div>
</body>
</html>
