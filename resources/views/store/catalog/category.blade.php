
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $category->name }} - VELORA</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background:#fff7fb; font-family:'DM Sans',sans-serif; color:#392b34; }
        .topbar { background:#d90070; color:white; text-align:center; padding:9px; font-size:12px; font-weight:700; }
        .navbar { background:white; padding:20px 0; border-bottom:1px solid #f4dce8; }
        .logo { font-family:'Playfair Display',serif; color:#ad1765; font-size:32px; font-weight:700; text-decoration:none; }
        .nav-link { color:#382b34; font-weight:700; }
        .nav-link:hover, .nav-link.active { color:#e51b80; }
        .hero { background:linear-gradient(120deg,#ffe0ef,#fff1f7 55%,#f9d1e5); border-radius:24px; padding:45px; margin-top:30px; }
        .hero h1 { font-family:'Playfair Display',serif; font-size:clamp(34px,5vw,52px); color:#a51460; font-weight:700; }
        .eyebrow { color:#d51b77; font-size:12px; letter-spacing:3px; font-weight:800; }
        .product-card { background:white; border:1px solid #f4dce8; border-radius:18px; overflow:hidden; height:100%; transition:.2s; }
        .product-card:hover { transform:translateY(-5px); box-shadow:0 12px 28px #d72b771c; }
        .product-image { height:225px; background:#fff0f7; display:flex; align-items:center; justify-content:center; overflow:hidden; }
        .product-image img { width:100%; height:100%; object-fit:cover; }
        .product-placeholder { color:#d77ba8; font-size:48px; }
        .product-info { padding:17px; }
        .product-name { font-weight:700; color:#392b34; min-height:44px; }
        .brand-name { font-size:12px; color:#a77c91; }
        .price { color:#c01669; font-weight:800; font-size:18px; }
        .old-price { color:#a99aa2; text-decoration:line-through; font-size:12px; }
        .btn-pink { background:linear-gradient(135deg,#ed2784,#a51460); color:white; border:0; border-radius:30px; padding:10px 18px; font-weight:700; }
        .btn-pink:hover { color:white; opacity:.9; }
        .section-title { font-family:'Playfair Display',serif; font-weight:700; }
        .filter-link { display:inline-block; padding:8px 16px; background:white; border:1px solid #f0d5e2; border-radius:30px; text-decoration:none; color:#9e386c; font-size:13px; font-weight:700; margin:4px; }
        .filter-link:hover { background:#fce1ef; color:#a51460; }
        footer { background:#401b32; color:#f9dce9; padding:30px 0; margin-top:65px; }
    </style>
</head>
<body>

<div class="topbar">✦ VELORA BEAUTY & CARE · BEAUTY STARTS WITH YOU ✦</div>

<nav class="navbar">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <a href="{{ route('home') }}" class="logo">✦ VELORA</a>
            <div class="d-flex flex-wrap gap-3 align-items-center">
                <a class="nav-link" href="{{ route('brands.index') }}">Brands</a>
                @foreach($categories as $cat)
                    @if(in_array($cat->id, [1,2]))
                        <a class="nav-link {{ $cat->id == $category->id ? 'active' : '' }}"
                           href="{{ route('categories.show', $cat->id) }}">
                            {{ $cat->name }}
                        </a>
                    @endif
                @endforeach
                <a class="nav-link" href="{{ route('cart.index') }}"><i class="bi bi-bag"></i> Keranjang</a>
            </div>
        </div>
    </div>
</nav>

<main class="container">
    <section class="hero">
        <div class="eyebrow">DISCOVER YOUR BEAUTY</div>
        <h1>{{ $category->name }}</h1>
        <p class="mt-3 mb-0 text-secondary">
            Temukan pilihan {{ strtolower($category->name) }} favoritmu dari VELORA.
            Rawat diri dan tampil percaya diri setiap hari.
        </p>
    </section>

    <section class="mt-5">
        <div class="eyebrow">EXPLORE COLLECTION</div>
        <h2 class="section-title mt-2">Belanja berdasarkan kategori</h2>
        <div class="mt-3">
            @foreach($categories as $cat)
                @if(in_array($cat->id, [1,2]))
                    <a class="filter-link" href="{{ route('categories.show', $cat->id) }}">
                        {{ $cat->name }}
                    </a>
                @endif
            @endforeach
        </div>
    </section>

    <section class="mt-5">
        <div class="d-flex justify-content-between align-items-end flex-wrap gap-2 mb-4">
            <div>
                <div class="eyebrow">VELORA SELECTION</div>
                <h2 class="section-title mt-2 mb-0">Pilihan {{ $category->name }}</h2>
            </div>
            <span class="text-secondary small">{{ $products->total() }} produk ditemukan</span>
        </div>

        <div class="row g-4">
            @forelse($products as $product)
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="product-card">
                        <a href="{{ route('products.show', $product->id) }}" class="text-decoration-none">
                            <div class="product-image">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . ltrim($product->image, '/')) }}"
                                         alt="{{ $product->name }}"
                                         onerror="this.style.display='none';this.nextElementSibling.style.display='block';">
                                    <div class="product-placeholder" style="display:none"><i class="bi bi-image"></i></div>
                                @else
                                    <div class="product-placeholder"><i class="bi bi-image"></i></div>
                                @endif
                            </div>
                            <div class="product-info">
                                <div class="brand-name">{{ $product->brand_name ?? 'VELORA' }}</div>
                                <div class="product-name mt-1">{{ $product->name }}</div>
                                <div class="mt-2">
                                    @if($product->discount_price && $product->discount_price < $product->price)
                                        <div class="old-price">Rp{{ number_format($product->price,0,',','.') }}</div>
                                        <div class="price">Rp{{ number_format($product->discount_price,0,',','.') }}</div>
                                    @else
                                        <div class="price">Rp{{ number_format($product->price,0,',','.') }}</div>
                                    @endif
                                </div>
                            </div>
                        </a>
                        <div class="px-3 pb-3">
                            <a href="{{ route('products.show', $product->id) }}" class="btn btn-pink w-100">
                                Lihat Produk
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="bg-white rounded-4 p-5 text-center border">
                        <i class="bi bi-bag-heart" style="font-size:45px;color:#d86b9f"></i>
                        <h4 class="mt-3">Produk belum tersedia</h4>
                        <p class="text-secondary">Produk kategori ini akan segera hadir di VELORA.</p>
                    </div>
                </div>
            @endforelse
        </div>

        <div class="mt-4">{{ $products->links() }}</div>
    </section>
</main>

<footer>
    <div class="container d-flex justify-content-between flex-wrap gap-2">
        <strong>✦ VELORA BEAUTY & CARE</strong>
        <span class="small">Love yourself, every day.</span>
    </div>
</footer>

</body>
</html>
