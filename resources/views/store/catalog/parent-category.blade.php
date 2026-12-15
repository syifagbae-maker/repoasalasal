<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f8dce9">
    <title>{{ $pageTitle }} | VELORA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@400;500;600;700;800;900&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <style>
        :root{--pink:#ec1685;--deep:#b90062;--mid:#f05aa6;--pale:#fff0f7;--ink:#302630;--muted:#786b75;--line:#f2c9df;--shadow:0 10px 28px rgba(185,0,98,.12)}
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:'Nunito Sans',sans-serif;color:var(--ink);background:radial-gradient(ellipse at 5% 10%,rgba(255,211,231,.55),transparent 30%),linear-gradient(180deg,#fff7fa,#fbedf4 55%,#fff8fb);min-height:100vh}
        a{text-decoration:none;color:inherit}
        .announcement{height:34px;display:flex;align-items:center;justify-content:center;background:linear-gradient(90deg,#c90068,#ef258f 48%,#c90068);color:white;font-size:10px;font-weight:900;letter-spacing:1.2px;box-shadow:0 3px 12px rgba(185,0,98,.15)}
        .header{background:rgba(255,250,253,.96);border-bottom:1px solid #f2e2ea;box-shadow:0 4px 16px rgba(94,49,73,.05)}
        .header-inner{max-width:1400px;margin:auto;min-height:76px;padding:12px 28px;display:flex;align-items:center;justify-content:space-between;gap:25px}
        .logo{display:inline-flex;align-items:center;gap:10px;font-family:'Playfair Display',serif;font-size:35px;letter-spacing:2.5px;font-weight:700;line-height:1;color:#c00068;text-shadow:0 2px 0 #fff,0 5px 15px rgba(192,0,104,.12)}
        .logo-mark{display:inline-flex;align-items:center;justify-content:center;width:38px;height:38px;border-radius:13px 13px 13px 4px;background:linear-gradient(145deg,#ff4ca7,#b90062);color:#fff;font-family:'Nunito Sans',sans-serif;font-size:22px;box-shadow:0 6px 15px rgba(185,0,98,.24);transform:rotate(-5deg)}
        .logo-word{background:linear-gradient(100deg,#f02b91 0%,#bd005f 55%,#8f064d 100%);-webkit-background-clip:text;background-clip:text;color:transparent}
        .logo-tagline{display:block;font-family:'Nunito Sans',sans-serif;font-size:8px;letter-spacing:3.3px;color:#b54a80;font-weight:900;text-align:right;margin-top:5px}
        .nav{display:flex;align-items:center;gap:28px;flex-wrap:wrap}
        .nav a{font-size:13px;font-weight:900;color:#493943;transition:.2s}.nav a:hover,.nav a.active{color:#e50078}
        .container{max-width:1400px;margin:auto;padding:0 26px}
        .page-top{padding:34px 0 20px;display:flex;align-items:end;justify-content:space-between;gap:18px;border-bottom:1px solid #efdce6}
        .eyebrow{font-size:10px;letter-spacing:2.4px;text-transform:uppercase;color:#d00070;font-weight:1000;margin-bottom:5px}
        h1{font-family:'Playfair Display',serif;font-size:36px;line-height:1.15;color:#b90062;font-weight:700;text-shadow:0 2px 0 #fff4}
        .intro{font-size:13px;color:var(--muted);font-weight:600;margin-top:7px}
        .count{font-size:12px;color:#8d7885;font-weight:800;white-space:nowrap;padding-bottom:4px}
        .subcats{display:flex;flex-wrap:wrap;gap:8px;padding:17px 0 20px}
        .chip{border:1px solid #f0a9ce;background:linear-gradient(135deg,#fff,#ffe8f3);border-radius:22px;padding:8px 16px;color:#b90062;font-size:11px;font-weight:1000;box-shadow:0 4px 11px rgba(195,0,104,.08)}
        .chip:hover{background:#f9dce9;border-color:#df8db4}
        .section-head{display:flex;align-items:center;justify-content:space-between;margin:12px 0 16px}
        .section-head h2{font-size:18px;font-weight:900;color:#392d37}
        .section-head span{font-size:11px;color:#9a8491;font-weight:700}
        .products{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:16px;padding-bottom:34px}
        .product-card{position:relative;min-width:0;background:#fff;border:1px solid #f1cfe0;border-radius:15px;overflow:hidden;box-shadow:0 6px 18px rgba(166,25,96,.07);transition:.22s}
        .product-card:hover{transform:translateY(-5px);box-shadow:0 14px 28px rgba(166,25,96,.16);border-color:#e879ad}
        .product-visual{height:230px;position:relative;padding:13px;background:linear-gradient(145deg,#fff8fb,#f8eaf1);display:flex;align-items:center;justify-content:center;border-bottom:1px solid #f7e8ef}
        .product-visual img{width:100%;height:100%;object-fit:contain;mix-blend-mode:multiply;transition:.3s}
        .product-card:hover .product-visual img{transform:scale(1.045)}
        .product-badge{position:absolute;top:11px;left:10px;background:#d83c88;color:#fff;border-radius:20px;padding:5px 9px;font-size:9px;font-weight:900;letter-spacing:.3px}
        .product-info{padding:14px 13px 16px;text-align:center;display:flex;flex-direction:column;align-items:center}
        .product-brand{font-size:10px;color:#a25c80;text-transform:uppercase;letter-spacing:1px;font-weight:900;margin-bottom:6px}
        .product-name{font-size:13px;font-weight:900;line-height:1.45;color:#3c303a;min-height:38px;max-width:100%;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
        .price-line{display:flex;align-items:center;justify-content:center;gap:7px;flex-wrap:wrap;margin-top:9px}
        .price{font-size:15px;font-weight:1000;color:#c00068}
        .old-price{font-size:10px;color:#a99da5;text-decoration:line-through}
        .product-cta{display:block;width:84%;max-width:190px;text-align:center;margin:13px auto 0;border:1px solid #e6007e;color:#c00068;border-radius:22px;padding:10px 12px;font-size:10px;font-weight:1000;letter-spacing:.8px;transition:.2s;background:linear-gradient(135deg,#fff7fb,#ffe6f2);box-shadow:0 4px 10px rgba(195,0,104,.07)}
        .product-cta:hover{background:linear-gradient(100deg,#f02b91,#b90062);color:#fff;box-shadow:0 7px 16px rgba(202,0,105,.25);transform:translateY(-1px)}
        .empty{grid-column:1/-1;background:linear-gradient(120deg,#fff,#fff3f8);border:1px dashed #e8bfd2;border-radius:14px;padding:42px 20px;text-align:center;color:#987b8b}
        .empty-icon{font-size:35px;color:#d65b99;margin-bottom:8px}.empty strong{display:block;color:#69475a;font-size:16px;margin-bottom:5px}
        .pagination{padding:10px 0 35px}
        footer{margin-top:20px;background:linear-gradient(115deg,#55394e,#493244 65%,#65435a);color:#fff;padding:27px}
        .footer-inner{max-width:1350px;margin:auto;display:flex;justify-content:space-between;gap:15px;flex-wrap:wrap;font-size:11px;color:#e8d5e0}
        @media(max-width:1100px){.products{grid-template-columns:repeat(4,minmax(0,1fr))}}
        @media(max-width:760px){.header-inner{padding:13px 16px;display:block}.logo{display:flex;justify-content:center;text-align:left;font-size:30px}.logo-mark{width:34px;height:34px;font-size:20px}.logo-tagline{text-align:right;font-size:7px}.nav{justify-content:center;gap:18px;margin-top:12px}.nav a{font-size:11px}.container{padding:0 15px}.page-top{padding-top:25px}h1{font-size:29px}.products{grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}.product-visual{height:180px}.product-info{padding:11px 8px 14px}.product-name{font-size:12px;min-height:35px}.price{font-size:13px}.product-cta{width:88%;padding:8px 6px}.count{font-size:10px}}

        /* VELORA signature: strong pink, clear logo, polished typography */
        body{
            background:
                radial-gradient(ellipse at 0% 0%,rgba(255,65,157,.18),transparent 34%),
                radial-gradient(ellipse at 100% 38%,rgba(244,91,166,.16),transparent 36%),
                linear-gradient(145deg,#fff0f7 0%,#ffe2ef 48%,#fff5fa 100%);
            background-attachment:fixed;
        }
        .announcement{
            background:linear-gradient(90deg,#b9005e 0%,#f00083 50%,#b9005e 100%);
            box-shadow:0 4px 15px rgba(185,0,98,.22);
        }
        .header{
            background:rgba(255,248,252,.98);
            border-bottom:1px solid #f2b8d3;
            box-shadow:0 7px 22px rgba(185,0,98,.10);
        }
        .logo{
            gap:11px;
            font-size:38px;
            letter-spacing:2px;
            color:#e60078;
            text-shadow:0 3px 12px rgba(185,0,98,.15);
        }
        .logo-mark{
            width:43px;height:43px;
            background:linear-gradient(145deg,#ff4ca7,#ec007b 55%,#a90059);
            border:1px solid #ffb5d7;
            box-shadow:0 7px 18px rgba(185,0,98,.30);
            color:#fff;
        }
        /* Solid color prevents the VELORA wordmark from disappearing in some browsers */
        .logo-word{
            color:#d90070 !important;
            background:none !important;
            -webkit-background-clip:border-box !important;
            background-clip:border-box !important;
            -webkit-text-fill-color:#d90070 !important;
            text-shadow:0 2px 0 #fff,0 4px 10px rgba(185,0,98,.12);
        }
        .logo-tagline{color:#c00068;font-weight:1000;letter-spacing:3.5px}
        .nav a{
            font-family:'Nunito Sans',sans-serif;
            font-size:13px;
            font-weight:1000;
            letter-spacing:.2px;
        }
        .nav a:hover,.nav a.active{color:#e60078}
        .eyebrow{color:#d00070;font-weight:1000}
        h1{color:#b90062;text-shadow:0 2px 0 rgba(255,255,255,.75)}
        .chip{
            color:#a90059;
            background:linear-gradient(135deg,#fff8fc,#ffd9eb);
            border:1px solid #ec91bd;
            font-family:'Nunito Sans',sans-serif;
            font-size:12px;
            font-weight:1000;
            letter-spacing:.2px;
            box-shadow:0 5px 13px rgba(195,0,104,.11);
            transition:all .2s ease;
        }
        .chip:hover{
            color:#fff;
            background:linear-gradient(110deg,#f52c91,#b90062);
            border-color:#b90062;
            transform:translateY(-2px);
        }
        .product-card{
            border:1px solid #efc0d8;
            box-shadow:0 7px 20px rgba(166,25,96,.09);
        }
        .product-visual{
            background:linear-gradient(145deg,#fff2f8,#ffe4f0);
        }
        .product-cta{
            width:84%;
            max-width:190px;
            margin:14px auto 0;
            padding:11px 14px;
            border:1px solid #c90068;
            border-radius:24px;
            color:#fff;
            background:linear-gradient(110deg,#f52c91 0%,#d90070 58%,#a90059 100%);
            font-family:'Nunito Sans',sans-serif;
            font-size:11px;
            font-weight:1000;
            letter-spacing:1px;
            text-transform:uppercase;
            box-shadow:0 6px 15px rgba(195,0,104,.20);
        }
        .product-cta:hover{
            color:#fff;
            background:linear-gradient(110deg,#c90068,#92004c);
            box-shadow:0 9px 19px rgba(202,0,105,.30);
            transform:translateY(-2px);
        }
        footer{
            background:linear-gradient(110deg,#9e0756 0%,#d41478 52%,#850044 100%);
            box-shadow:0 -8px 24px rgba(169,0,89,.12);
        }
        @media(max-width:760px){
            .logo{font-size:32px}
            .logo-mark{width:36px;height:36px}
        }

    </style>
</head>
<body>
    <div class="announcement">✦ VELORA BEAUTY & CARE · BEAUTY STARTS WITH YOU ✦</div>
    <header class="header">
        <div class="header-inner">
            <a href="{{ route('home') }}" class="logo" aria-label="VELORA Home"><span class="logo-mark">V</span><span><span class="logo-word">VELORA</span><small class="logo-tagline">BEAUTY & CARE</small></span></a>
            <nav class="nav">
                <a href="{{ route('brands.index') }}">Brands</a>
                <a href="{{ route('haircare') }}" class="{{ request()->routeIs('haircare') ? 'active' : '' }}">Haircare</a>
                <a href="{{ route('bodycare') }}" class="{{ request()->routeIs('bodycare') ? 'active' : '' }}">Bodycare</a>
                <a href="{{ route('bestsellers') }}">Best Sellers</a>
                <a href="{{ route('cart.index') }}">♧ Keranjang</a>
            </nav>
        </div>
    </header>

    <main class="container">
        <section class="page-top">
            <div>
                <div class="eyebrow">VELORA BEAUTY COLLECTION</div>
                <h1>{{ $pageTitle }}</h1>
                <p class="intro">Temukan produk pilihan untuk perawatan dan kebutuhan harianmu.</p>
            </div>
            <div class="count">{{ $products->total() }} produk</div>
        </section>

        @if($subcategories->isNotEmpty())
            <div class="subcats">
                @foreach($subcategories as $subcategory)
                    <span class="chip">{{ $subcategory->name }}</span>
                @endforeach
            </div>
        @endif

        <section>
            <div class="section-head">
                <h2>Produk {{ $pageTitle }}</h2>
                <span>Koleksi pilihan VELORA</span>
            </div>

            <div class="products">
                @forelse($products as $product)
                    <article class="product-card">
                        <a href="{{ route('products.show', $product->id) }}">
                            <div class="product-visual">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . ltrim($product->image, '/')) }}" alt="{{ $product->name }}"
                                         onerror="this.style.display='none';this.nextElementSibling.style.display='block';">
                                    <div class="empty-icon" style="display:none">♡</div>
                                @else
                                    <div class="empty-icon">♡</div>
                                @endif
                                @if($product->is_featured)
                                    <span class="product-badge">FEATURED</span>
                                @endif
                            </div>
                            <div class="product-info">
                                <div class="product-brand">{{ $product->brand_name ?? 'VELORA' }}</div>
                                <div class="product-name">{{ $product->name }}</div>
                                <div class="price-line">
                                    @if($product->discount_price && $product->discount_price < $product->price)
                                        <span class="price">Rp{{ number_format($product->discount_price,0,',','.') }}</span>
                                        <span class="old-price">Rp{{ number_format($product->price,0,',','.') }}</span>
                                    @else
                                        <span class="price">Rp{{ number_format($product->price,0,',','.') }}</span>
                                    @endif
                                </div>
                                <span class="product-cta">LIHAT PRODUK</span>
                            </div>
                        </a>
                    </article>
                @empty
                    <div class="empty">
                        <div class="empty-icon">♡</div>
                        <strong>Produk {{ $pageTitle }} belum tersedia</strong>
                        <p>Produk yang ditambahkan melalui Admin akan tampil di sini setelah disimpan dan diaktifkan.</p>
                    </div>
                @endforelse
            </div>
            <div class="pagination">{{ $products->links() }}</div>
        </section>
    </main>

    <footer><div class="footer-inner"><strong>✦ VELORA BEAUTY & CARE</strong><span>Love yourself, every day.</span></div></footer>
</body>
</html>
