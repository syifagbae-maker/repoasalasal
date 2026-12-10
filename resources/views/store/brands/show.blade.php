
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $brand->name }} - VELORA</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background:#fff7fb; font-family:'DM Sans',sans-serif; color:#392b34; }
        .navbar { background:white; padding:20px 0; border-bottom:1px solid #f4dce8; }
        .logo { font-family:'Playfair Display',serif; color:#ad1765; font-size:32px; font-weight:700; text-decoration:none; }
        .hero { background:linear-gradient(120deg,#ffe0ef,#fff1f7,#f9d1e5); border-radius:24px; padding:40px; margin-top:30px; }
        .hero h1 { font-family:'Playfair Display',serif; color:#a51460; font-size:45px; font-weight:700; }
        .eyebrow { color:#d51b77; font-size:12px; letter-spacing:3px; font-weight:800; }
        .product-card { background:white; border:1px solid #f4dce8; border-radius:18px; overflow:hidden; height:100%; transition:.2s; }
        .product-card:hover { transform:translateY(-5px); box-shadow:0 12px 28px #d72b771c; }
        .product-image { height:225px; background:#fff0f7; display:flex; align-items:center; justify-content:center; overflow:hidden; }
        .product-image img { width:100%; height:100%; object-fit:cover; }
        .product-info { padding:17px; }
        .price { color:#c01669; font-weight:800; font-size:18px; }
        .btn-pink { background:linear-gradient(135deg,#ed2784,#a51460); color:white; border:0; border-radius:30px; padding:10px 18px; font-weight:700; }
        .btn-pink:hover { color:white; opacity:.9; }
        footer { background:#401b32; color:#f9dce9; padding:30px 0; margin-top:65px; }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="container d-flex justify-content-between align-items-center flex-wrap gap-3">
        <a href="{{ route('home') }}" class="logo">✦ VELORA</a>
        <a href="{{ route('brands.index') }}" class="text-decoration-none fw-bold" style="color:#a51460">
            ← Semua Brands
        </a>
    </div>
</nav>

<main class="container">
    <section class="hero">
        <div class="eyebrow">BEAUTY BRAND COLLECTION</div>
        <div class="d-flex align-items-center flex-wrap gap-4 mt-3">
            @if($brand->logo)
                <img src="{{ asset('storage/' . ltrim($brand->logo, '/')) }}"
                     alt="{{ $brand->name }}"
                     style="width:100px;height:100px;object-fit:contain;background:white;border-radius:18px;padding:10px">
            @endif
            <div>
                <h1>{{ $brand->name }}</h1>
                <p class="text-secondary mb-0">{{ $brand->description }}</p>
            </div>
        </div>
    </section>

    <section class="mt-5">
        <div class="eyebrow">SHOP THE BRAND</div>
        <h2 class="mt-2 mb-4" style="font-family:'Playfair Display',serif;font-weight:700">
            Produk {{ $brand->name }}
        </h2>

        <div class="row g-4">
            @forelse($products as $product)
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="product-card">
                        <a href="{{ route('products.show', $product->id) }}" class="text-decoration-none text-dark">
                            <div class="product-image">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . ltrim($product->image, '/')) }}"
                                         alt="{{ $product->name }}"
                                         onerror="this.style.display='none';this.nextElementSibling.style.display='block';">
                                    <div class="text-secondary" style="display:none;font-size:40px">
                                        <i class="bi bi-image"></i>
                                    </div>
                                @else
                                    <div class="text-secondary" style="font-size:40px">♡</div>
                                @endif
                            </div>
                            <div class="product-info">
                                <div class="small text-secondary">{{ $brand->name }}</div>
                                <div class="fw-bold mt-1" style="min-height:44px">{{ $product->name }}</div>
                                <div class="mt-2">
                                    @if($product->discount_price && $product->discount_price < $product->price)
                                        <div class="small text-secondary text-decoration-line-through">
                                            Rp{{ number_format($product->price,0,',','.') }}
                                        </div>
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
                <div class="col-12 bg-white rounded-4 p-5 text-center border">
                    <h4>Produk belum tersedia</h4>
                    <p class="text-secondary">Belum ada produk aktif dari brand ini.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-4">{{ $products->links() }}</div>
    </section>
</main>

<footer>
    <div class="container"><strong>✦ VELORA BEAUTY & CARE</strong></div>
</footer>

</body>
</html>
