<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $brand->name }} | VELORA Beauty & Care</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        :root{--ink:#30232b;--muted:#817681;--wine:#392334;--rose:#e60078;--blush:#fff0f7;--cream:#fffafd;--line:#f3dce8;--pink:#e60078;--pink-dark:#c90068}
        *{box-sizing:border-box}
        body{margin:0;background:var(--cream);color:var(--ink);font-family:'DM Sans',sans-serif}
        a{text-decoration:none}
        .announcement{background:var(--pink);color:#fff;text-align:center;padding:10px 12px;font-size:11px;font-weight:800;letter-spacing:1px}
        .site-nav{background:#fff;border-bottom:1px solid #f2e7ed;padding:14px 0 12px}
        .navbar-top{display:grid;grid-template-columns:230px minmax(250px,1fr) auto;gap:25px;align-items:center}
        .logo{display:flex;align-items:center;gap:8px;font-family:'DM Sans',sans-serif;color:var(--pink);font-size:30px;font-weight:800;letter-spacing:2px}
        .logo-symbol{font-size:32px;line-height:1}
        .logo small{display:block;text-align:center;font-size:8px;letter-spacing:4px;font-weight:700;margin-top:3px}
        .main-search{position:relative;width:100%}
        .main-search input{width:100%;height:46px;border:2px solid #f3c4db;border-radius:30px;padding:0 52px 0 20px;font-size:13px;background:#fffafd;outline:none}
        .main-search input:focus{border-color:var(--pink);box-shadow:0 0 0 3px #e6007812}
        .main-search button{position:absolute;right:5px;top:4px;width:36px;height:36px;border:0;border-radius:50%;background:var(--pink);color:#fff}
        .user-actions{display:flex;align-items:center;justify-content:flex-end;gap:16px;white-space:nowrap}
        .user-actions a,.user-actions button{color:#332a32;text-decoration:none;font-size:12px;font-weight:700}
        .user-actions i{color:var(--pink);font-size:15px;margin-right:5px}
        .user-actions a:hover,.user-actions button:hover{color:var(--pink)}
        .logout-form{display:inline;margin:0}
        .logout-form button{border:0;background:none;padding:0}
        .category-nav{display:flex;justify-content:center;align-items:center;gap:44px;padding-top:22px}
        .category-nav a{color:#383039;text-decoration:none;font-size:12px;font-weight:800}
        .category-nav a:hover,.category-nav a.active{color:var(--pink)}
        .breadcrumb-line{font-size:12px;color:var(--muted);padding:22px 0}
        .breadcrumb-line a{color:var(--rose)}
        .brand-hero{position:relative;overflow:hidden;border-radius:26px;background:linear-gradient(112deg,#ffe5f1 0%,#fff1f7 48%,#ffd9eb 100%);min-height:260px;padding:42px 48px;display:flex;align-items:center;justify-content:space-between;gap:30px}
        .brand-hero:after{content:"";position:absolute;width:330px;height:330px;border:1px solid #ffffff9c;border-radius:50%;right:8%;top:-130px;box-shadow:0 0 0 32px #ffffff25,0 0 0 65px #ffffff18}
        .hero-copy{position:relative;z-index:1;max-width:650px}
        .eyebrow{font-size:10px;letter-spacing:3px;text-transform:uppercase;color:var(--rose);font-weight:700}
        h1,h2,h3{font-family:'Playfair Display',serif}
        h1{font-size:clamp(42px,6vw,66px);margin:12px 0 10px;color:var(--wine)}
        .brand-description{font-size:14px;color:#76636e;max-width:520px;line-height:1.8;margin:0}
        .brand-stat{position:relative;z-index:1;min-width:150px;text-align:center;border-left:1px solid #ffffffa8;padding-left:35px}
        .brand-stat strong{display:block;font-family:'Playfair Display',serif;font-size:42px;color:var(--wine);line-height:1.1}
        .brand-stat span{font-size:11px;letter-spacing:1px;color:#806a76;text-transform:uppercase}
        .toolbar{display:flex;justify-content:space-between;align-items:center;gap:18px;margin:45px 0 22px;flex-wrap:wrap}
        .section-kicker{font-size:10px;letter-spacing:3px;color:var(--rose);font-weight:700;text-transform:uppercase;margin-bottom:8px}
        .section-title{font-size:34px;margin:0;color:var(--ink)}
        .search-sort{display:flex;gap:10px;flex-wrap:wrap}
        .search-box{position:relative;width:min(320px,78vw)}
        .search-box input,.sort-select{height:46px;border:1px solid var(--line);border-radius:24px;background:white;padding:0 18px;font-size:12px;color:var(--ink);outline:none}
        .search-box input{width:100%;padding-right:42px}
        .search-box input:focus,.sort-select:focus{border-color:#d79bb6;box-shadow:0 0 0 3px #b94e7c14}
        .search-box span{position:absolute;right:17px;top:11px;color:var(--rose);font-size:17px}
        .category-tabs{display:flex;gap:8px;flex-wrap:wrap;margin:0 0 28px}
        .category-tab{border:1px solid var(--line);border-radius:22px;padding:8px 15px;background:#fff;color:#796b73;font-size:11px;font-weight:700;cursor:pointer}
        .category-tab.active,.category-tab:hover{background:var(--pink);border-color:var(--pink);color:#fff}
        .product-grid{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:16px}
        .product-item{min-width:0}
        .product-card{height:100%;background:#fff;border:1px solid #f4d7e5;border-radius:18px;overflow:hidden;transition:transform .25s,box-shadow .25s;position:relative;box-shadow:0 5px 18px rgba(230,0,120,.06)}
        .product-card:hover{transform:translateY(-5px);box-shadow:0 14px 28px rgba(110,35,75,.14);border-color:#e7b9d0}
        .product-photo{height:225px;background:linear-gradient(180deg,#fffafd,#fff3f8);display:flex;align-items:center;justify-content:center;overflow:hidden;position:relative;padding:15px}
        .product-photo img{display:block;width:100%;height:100%;object-fit:contain;mix-blend-mode:multiply;transition:transform .35s}
        .product-card:hover .product-photo img{transform:scale(1.045)}
        .photo-placeholder{font-size:32px;color:#c987a6}
        .product-info{padding:14px 14px 16px;min-height:148px}
        .product-brand{font-size:9px;letter-spacing:1.5px;text-transform:uppercase;color:#d12b83;font-weight:700;margin-bottom:6px}
        .product-name{font-family:'DM Sans',sans-serif;font-size:14px;font-weight:700;line-height:1.45;min-height:40px;color:#30232b;margin:0 0 10px}
        .price-row{display:flex;align-items:center;gap:7px;flex-wrap:wrap;margin-bottom:12px}
        .price{font-size:15px;font-weight:800;color:#c90069}
        .old-price{font-size:10px;color:#a99da4;text-decoration:line-through}
        .discount{position:absolute;top:12px;left:12px;background:#e6007e;color:#fff;border-radius:5px;padding:6px 9px;font-size:9px;font-weight:800;z-index:2}
        .product-link{display:block;text-align:center;margin-top:8px;border:0;border-radius:24px;padding:11px 12px;background:linear-gradient(90deg,#f43ca0,#d00070);color:#fff;font-size:10px;font-weight:800;letter-spacing:.3px;text-transform:uppercase;box-shadow:0 4px 10px rgba(208,0,112,.16)}
        .empty-state{padding:65px 20px;text-align:center;background:#fff;border:1px dashed #e6ccd8;border-radius:20px;color:var(--muted)}
        .empty-state h3{font-size:25px;color:var(--ink)}
        .pagination{justify-content:center;margin-top:35px}
        .page-link{color:var(--wine);border-color:var(--line);font-size:12px}
        .page-item.active .page-link{background:var(--pink);border-color:var(--pink)}
        footer{margin-top:80px;background:#e60078;color:#fff;padding:25px 0;font-size:12px}
        @media(max-width:1050px){.product-grid{grid-template-columns:repeat(4,minmax(0,1fr))}.navbar-top{grid-template-columns:190px 1fr}.user-actions{grid-column:1/-1;justify-content:center}.category-nav{gap:25px}}
        @media(max-width:767px){.navbar-top{display:flex;flex-direction:column;align-items:stretch;gap:14px}.logo{align-self:flex-start}.user-actions{justify-content:space-between;flex-wrap:wrap;gap:9px}.user-actions a,.user-actions button{font-size:10px}.category-nav{justify-content:flex-start;overflow-x:auto;white-space:nowrap;gap:23px;padding:18px 4px 5px}.brand-hero{padding:30px 25px;min-height:unset;display:block}.brand-stat{border-left:0;border-top:1px solid #ffffffa8;text-align:left;padding:18px 0 0;margin-top:22px}.brand-stat strong{font-size:32px}.product-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}.product-photo{height:165px}.product-info{padding:11px;min-height:140px}.product-name{font-size:12px}.price{font-size:13px}.toolbar{margin-top:35px}.section-title{font-size:29px}}
    </style>
</head>
<body>
<div class="announcement">✦ 100% Original &nbsp; | &nbsp; ♧ Gratis Ongkir Min. Belanja Rp199.000 &nbsp; | &nbsp; ◇ Banyak Promo &nbsp; | &nbsp; ✧ Beauty Rewards</div>
<header class="site-nav">
    <div class="container">
        <div class="navbar-top">
            <a href="{{ route('home') }}" class="logo">
                <span class="logo-symbol">✦</span>
                <span>VELORA<small>BEAUTY &amp; CARE</small></span>
            </a>
            <form action="{{ route('home') }}" method="GET" class="main-search">
                <input type="search" name="search" placeholder="Cari produk, brand, atau kategori..." autocomplete="off">
                <button type="submit" aria-label="Cari">⌕</button>
            </form>
            <div class="user-actions">
                @auth
                    <a href="{{ route('home') }}"><i>♙</i>{{ auth()->user()->name }}</a>
                    <a href="{{ route('wishlist.index') }}"><i>♡</i>Wishlist</a>
                    <a href="{{ route('cart.index') }}"><i>🛒</i>Keranjang</a>
                    <form action="{{ route('logout') }}" method="POST" class="logout-form">@csrf<button type="submit">Keluar</button></form>
                @else
                    <a href="{{ route('login') }}">Masuk</a>
                    <a href="{{ route('register') }}">Daftar</a>
                @endauth
            </div>
        </div>
        <nav class="category-nav">
            <a href="{{ route('home') }}">Beranda</a>
            <a href="{{ route('brands.index') }}" class="active">Brands</a>
            <a href="{{ url('/#kategori') }}">Makeup</a>
            <a href="{{ url('/#kategori') }}">Skincare</a>
            <a href="{{ url('/#kategori') }}">Haircare</a>
            <a href="{{ url('/#kategori') }}">Bodycare</a>
            <a href="{{ url('/#featured') }}">Best Sellers</a>
            <a href="{{ url('/#promo') }}">Promo</a>
        </nav>
    </div>
</header>

<main class="container pb-4">
    <div class="breadcrumb-line"><a href="{{ url('/') }}">Beranda</a> / <a href="{{ route('brands.index') }}">Brands</a> / {{ $brand->name }}</div>

    @php
        $brandLogo = $brand->logo ?? null;
        $brandLogoUrl = $brandLogo
            ? (preg_match('/^https?:\/\//i', $brandLogo) ? $brandLogo : asset('storage/' . ltrim(preg_replace('#^(public/|storage/)#', '', $brandLogo), '/')))
            : null;
    @endphp

    <section class="brand-hero">
        <div class="hero-copy">
            <div class="eyebrow">Discover the collection</div>
            <h1>{{ $brand->name }}</h1>
            <p class="brand-description">{{ $brand->description ?: 'Temukan rangkaian produk pilihan dari ' . $brand->name . ' untuk melengkapi rutinitas kecantikanmu.' }}</p>
        </div>
        <div class="brand-stat">
            <strong>{{ $products->total() }}</strong>
            <span>Produk tersedia</span>
        </div>
    </section>

    <section class="toolbar">
        <div>
            <div class="section-kicker">Shop the brand</div>
            <h2 class="section-title">Koleksi {{ $brand->name }}</h2>
        </div>
        <div class="search-sort">
            <div class="search-box"><input id="productSearch" type="search" placeholder="Cari produk..." autocomplete="off"><span>⌕</span></div>
            <select id="productSort" class="sort-select" aria-label="Urutkan produk">
                <option value="default">Urutkan: Default</option>
                <option value="name">Nama A–Z</option>
                <option value="price-asc">Harga terendah</option>
                <option value="price-desc">Harga tertinggi</option>
            </select>
        </div>
    </section>

    @php
        $categoryNames = $products->getCollection()
            ->pluck('category_name')->filter()->unique()->values();
    @endphp
    <div class="category-tabs" id="categoryTabs">
        <button class="category-tab active" type="button" data-category="all">Semua Produk</button>
        @foreach($categoryNames as $categoryName)
            <button class="category-tab" type="button" data-category="{{ strtolower($categoryName) }}">{{ $categoryName }}</button>
        @endforeach
    </div>

    <div class="product-grid" id="productGrid">
        @forelse($products as $product)
          @php
    // Ambil gambar utama dari relasi product_images.
    $productImages = $product->images ?? collect();
    $primaryImage = $productImages->firstWhere('is_primary', true);
    $selectedImage = $primaryImage ?? $productImages->first();
    $image = trim((string) ($selectedImage->image ?? ''));

    if ($image !== '' && preg_match('/^https?:\/\//i', $image)) {
        $imageUrl = $image;
    } elseif ($image !== '') {
        $image = str_replace('\\', '/', $image);
        $image = ltrim($image, '/');
        $image = preg_replace('#^(public/|storage/|app/public/)#i', '', $image);
        $imageUrl = asset('storage/' . $image);
    } else {
        $imageUrl = null;
    }

    $finalPrice = $product->discount_price ?: $product->price;
@endphp
            <div class="product-item"
                 data-name="{{ strtolower($product->name ?? '') }}"
                 data-category="{{ strtolower($product->category_name ?? '') }}"
                 data-price="{{ $finalPrice }}">
                <article class="product-card">
                    <a href="{{ route('products.show', ['id' => $product->id]) }}" class="text-decoration-none">
                        <div class="product-photo">
                            @if($imageUrl)
                                <img
                                    src="{{ $imageUrl }}"
                                    alt="{{ $product->name }}"
                                    loading="lazy"
                                    onerror="this.onerror=null; this.style.display='none'; this.parentElement.querySelector('.photo-placeholder').style.display='block';"
                                >
                            @endif

                            <span class="photo-placeholder"
                                  style="{{ $imageUrl ? 'display:none' : 'display:block' }}">
                                ♡
                            </span>
                            @if(!empty($product->discount_price) && $product->discount_price < $product->price)
                                <span class="discount">PROMO</span>
                            @endif
                        </div>
                        <div class="product-info">
                            <div class="product-brand">{{ $brand->name }}</div>
                            <h3 class="product-name">{{ $product->name }}</h3>
                            <div class="price-row">
                                <span class="price">Rp {{ number_format($finalPrice, 0, ',', '.') }}</span>
                                @if(!empty($product->discount_price) && $product->discount_price < $product->price)
                                    <span class="old-price">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                @endif
                            </div>
                            <span class="product-link">Lihat Produk</span>
                        </div>
                    </a>
                </article>
            </div>
        @empty
            <div class="empty-state"><div class="eyebrow mb-2">Collection</div><h3>Produk belum tersedia</h3><p class="mb-0">Produk dari brand ini akan tampil di sini setelah ditambahkan melalui admin.</p></div>
        @endforelse
        <div class="empty-state d-none" id="noProductResult"><h3>Produk tidak ditemukan</h3><p class="mb-0">Coba kata kunci atau kategori lainnya.</p></div>
    </div>

    @if($products->hasPages())
        <div class="mt-4">{{ $products->links('pagination::bootstrap-5') }}</div>
    @endif
</main>

<footer><div class="container d-flex justify-content-between flex-wrap gap-2"><strong>✦ VELORA BEAUTY & CARE</strong><span>© {{ date('Y') }} VELORA. All rights reserved.</span></div></footer>

<script>
(() => {
    const search = document.getElementById('productSearch');
    const sort = document.getElementById('productSort');
    const grid = document.getElementById('productGrid');
    const cards = [...document.querySelectorAll('.product-item')];
    const tabs = [...document.querySelectorAll('.category-tab')];
    const empty = document.getElementById('noProductResult');
    let category = 'all';

    function filterProducts() {
        const keyword = search.value.trim().toLowerCase();
        let shown = 0;
        cards.forEach(card => {
            const matches = card.dataset.name.includes(keyword) &&
                (category === 'all' || card.dataset.category === category);
            card.classList.toggle('d-none', !matches);
            if (matches) shown++;
        });
        empty.classList.toggle('d-none', shown > 0);
    }

    search.addEventListener('input', filterProducts);
    tabs.forEach(tab => tab.addEventListener('click', () => {
        category = tab.dataset.category;
        tabs.forEach(item => item.classList.toggle('active', item === tab));
        filterProducts();
    }));
    sort.addEventListener('change', () => {
        const visibleCards = cards.filter(card => !card.classList.contains('d-none'));
        visibleCards.sort((a,b) => {
            if (sort.value === 'name') return a.dataset.name.localeCompare(b.dataset.name);
            if (sort.value === 'price-asc') return Number(a.dataset.price) - Number(b.dataset.price);
            if (sort.value === 'price-desc') return Number(b.dataset.price) - Number(a.dataset.price);
            return 0;
        }).forEach(card => grid.insertBefore(card, empty));
    });
})();
</script>
</body>
</html>
