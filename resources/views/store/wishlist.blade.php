<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wishlist | VELORA Beauty & Care</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <style>
        :root{--pink:#e72e78;--pink-dark:#c91e65;--pink-soft:#fff1f6;--ink:#302630;--muted:#887b84;--line:#f1e5eb;--white:#fff}
        *{box-sizing:border-box}body{margin:0;background:#fff;color:var(--ink);font-family:'DM Sans',sans-serif}
        a{color:inherit;text-decoration:none}.announcement{height:36px;background:linear-gradient(90deg,#d90d70,#f12e87);color:#fff;display:flex;align-items:center;justify-content:center;gap:25px;font-size:11px;font-weight:800;letter-spacing:.04em}
        .header{background:#fff;border-bottom:1px solid var(--line);box-shadow:0 3px 14px rgba(58,25,43,.04)}.header-main{max-width:1320px;margin:auto;min-height:86px;padding:14px 24px;display:grid;grid-template-columns:220px 1fr auto;gap:28px;align-items:center}
        .logo{font-family:'Playfair Display',serif;font-size:34px;font-weight:700;letter-spacing:.04em;color:#d51d70;line-height:1}.logo small{display:block;text-align:center;font:700 9px 'DM Sans',sans-serif;letter-spacing:.36em;color:#a77a90;margin-top:5px}
        .search{height:46px;border:1px solid #f1b9d1;border-radius:30px;background:#fff8fb;display:flex;align-items:center;padding:0 8px 0 20px}.search input{border:0;outline:0;background:transparent;width:100%;font:13px 'DM Sans',sans-serif}.search button{border:0;border-radius:50%;width:34px;height:34px;background:var(--pink);color:white;font-size:20px;cursor:pointer}
        .actions{display:flex;gap:20px;align-items:center;font-size:12px;font-weight:700}.actions a{display:flex;gap:7px;align-items:center}.actions .active{color:var(--pink)}.action-icon{font-size:19px}
        .nav{border-top:1px solid #f8eff3}.nav-inner{max-width:1320px;margin:auto;min-height:48px;padding:0 24px;display:flex;align-items:center;justify-content:center;gap:clamp(22px,4vw,55px);font-size:13px;font-weight:800}.nav a{height:48px;display:flex;align-items:center;position:relative}.nav a:hover,.nav a.active{color:var(--pink)}.nav a.active:after{content:'';position:absolute;bottom:0;left:0;right:0;height:3px;border-radius:5px;background:var(--pink)}
        main{max-width:1320px;margin:0 auto;padding:42px 24px 76px}.eyebrow{font-size:10px;letter-spacing:.32em;color:#b36d8b;font-weight:800;text-transform:uppercase}.heading-row{display:flex;justify-content:space-between;align-items:end;gap:20px;margin:9px 0 27px}.heading-row h1{font:700 clamp(32px,4vw,43px) 'Playfair Display',serif;margin:0;color:#30232d}.heading-row p{margin:8px 0 0;color:var(--muted);font-size:13px}.count{border:1px solid #f2d9e4;background:#fff7fa;color:#bd2869;padding:10px 15px;border-radius:30px;font-size:12px;font-weight:800;white-space:nowrap}
        .wishlist-tools{display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;padding:15px 18px;border:1px solid var(--line);border-radius:14px;background:linear-gradient(100deg,#fff8fb,#fff)}.wishlist-tools strong{font-size:13px}.wishlist-tools span{font-size:12px;color:var(--muted)}.sort{border:1px solid var(--line);border-radius:22px;padding:9px 13px;background:white;color:#64535e;font:12px 'DM Sans',sans-serif}
        .grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:19px}.card{border:1px solid #eee5ea;border-radius:15px;background:#fff;overflow:hidden;transition:.25s;position:relative}.card:hover{transform:translateY(-4px);box-shadow:0 13px 28px rgba(130,52,89,.11);border-color:#efbfd3}.photo{height:245px;background:linear-gradient(145deg,#fff8fb,#fff);padding:17px;display:flex;align-items:center;justify-content:center;position:relative}.photo img{width:100%;height:100%;object-fit:contain;mix-blend-mode:multiply}.remove{position:absolute;right:13px;top:13px;width:34px;height:34px;border:1px solid #f0dce5;border-radius:50%;background:#fff;color:var(--pink);font-size:19px;display:grid;place-items:center}.saved{position:absolute;left:13px;top:14px;background:#fff;color:#c32b6b;border:1px solid #f4dce7;border-radius:20px;padding:6px 10px;font-size:9px;font-weight:800;letter-spacing:.08em}.info{padding:15px 16px 17px}.brand{font-size:9px;color:#c0447c;font-weight:800;letter-spacing:.2em;text-transform:uppercase;margin-bottom:7px}.name{font-size:14px;line-height:1.45;font-weight:700;min-height:41px}.price-line{display:flex;align-items:center;gap:8px;margin:12px 0 14px}.price{font-size:16px;font-weight:800;color:#c51c68}.old-price{font-size:11px;color:#aa9da5;text-decoration:line-through}.cta{display:flex;align-items:center;justify-content:center;width:100%;height:42px;border-radius:24px;background:linear-gradient(90deg,#f13c91,#d90a70);color:#fff;font-size:10px;font-weight:800;letter-spacing:.08em;box-shadow:0 5px 12px rgba(224,31,117,.16)}.cta:hover{filter:brightness(.96)}
        .empty{border:1px dashed #edc6d8;border-radius:20px;background:linear-gradient(135deg,#fff8fb,#fff);padding:65px 20px;text-align:center}.empty-icon{width:76px;height:76px;border-radius:50%;display:grid;place-items:center;margin:0 auto 18px;background:#ffe8f1;color:#d82b78;font-size:36px}.empty h2{font:700 27px 'Playfair Display',serif;margin:0 0 9px}.empty p{font-size:13px;color:var(--muted);margin:0 auto 22px;max-width:440px;line-height:1.7}.shop{display:inline-flex;align-items:center;justify-content:center;background:var(--pink);color:#fff;border-radius:25px;padding:13px 25px;font-size:11px;font-weight:800;letter-spacing:.08em}
        .footer{background:#fff8fb;border-top:1px solid var(--line);padding:24px;text-align:center;color:#9b8491;font-size:11px}
        .remove-form{position:absolute;right:13px;top:13px;margin:0;z-index:3}
        .remove{position:static;cursor:pointer}
        .photo-placeholder{width:100%;height:100%;display:grid;place-items:center;color:#d59ab5;font-size:42px}

/* Ukuran kartu Wishlist dibuat ringkas seperti kartu produk Beranda */
        .grid{grid-template-columns:repeat(auto-fill,minmax(210px,230px));justify-content:start;gap:18px}
        .card{width:100%;max-width:230px;border-radius:12px}
        .photo{height:215px;padding:12px}
        .info{padding:13px 14px 15px}
        .name{font-size:13px;min-height:38px}
        .price-line{margin:10px 0 12px}
        .price{font-size:15px}
        .cta{height:39px}

        @media(max-width:1000px){.grid{grid-template-columns:repeat(auto-fill,minmax(205px,230px))}.header-main{grid-template-columns:180px 1fr auto;gap:16px}.actions{gap:12px}}
        @media(max-width:720px){.announcement{gap:9px;font-size:9px}.announcement span:nth-child(2),.announcement span:nth-child(4){display:none}.header-main{grid-template-columns:1fr auto;padding:14px 16px;gap:12px}.logo{font-size:28px}.search{grid-column:1/-1;grid-row:2}.actions{gap:12px}.actions .action-label{display:none}.nav-inner{justify-content:flex-start;overflow-x:auto;gap:25px;padding:0 16px;white-space:nowrap}.nav-inner::-webkit-scrollbar{display:none}main{padding:30px 16px 55px}.heading-row{align-items:start}.heading-row h1{font-size:34px}.count{font-size:10px;padding:8px 10px}.wishlist-tools{padding:12px;gap:8px}.wishlist-tools span{display:none}.grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}.card{max-width:none}.photo{height:175px;padding:10px}.info{padding:12px}.name{font-size:12px;min-height:36px}.price{font-size:14px}.cta{height:39px;font-size:9px}}
    </style>
</head>
<body>
    <div class="announcement"><span>✦ 100% Original</span><span>|</span><span>♧ Gratis Ongkir Min. Belanja Rp199.000</span><span>|</span><span>◇ Banyak Promo</span><span>|</span><span>✧ Beauty Rewards</span></div>
    <header class="header">
        <div class="header-main">
            <a href="{{ route('home') }}" class="logo">✦ VELORA<small>BEAUTY & CARE</small></a>
            <form class="search" action="{{ route('home') }}" method="GET"><input type="text" name="search" placeholder="Cari produk, brand, atau kategori..."><button type="submit" aria-label="Cari">⌕</button></form>
            <div class="actions">
                <a href="{{ route('home') }}"><span class="action-icon">♙</span><span class="action-label">{{ Auth::user()->name ?? 'Akun' }}</span></a>
                <a href="{{ route('wishlist.index') }}" class="active"><span class="action-icon">♥</span><span class="action-label">Wishlist</span></a>
                <a href="{{ route('cart.index') }}"><span class="action-icon">🛒</span><span class="action-label">Keranjang</span></a>
            </div>
        </div>
        <nav class="nav"><div class="nav-inner">
            <a href="{{ route('home') }}">Beranda</a>
            @if(\Illuminate\Support\Facades\Route::has('brands.index'))<a href="{{ route('brands.index') }}">Brands</a>@endif
            <a href="{{ route('home') }}#kategori">Makeup</a><a href="{{ route('home') }}#kategori">Skincare</a><a href="{{ route('home') }}#kategori">Haircare</a><a href="{{ route('home') }}#kategori">Bodycare</a><a href="{{ route('home') }}#featured">Best Sellers</a><a href="{{ route('home') }}#flash-sale">Promo</a>
        </div></nav>
    </header>

    <main>
        <div class="eyebrow">YOUR BEAUTY COLLECTION</div>
        <div class="heading-row">
            <div><h1>Wishlist Saya</h1><p>Simpan produk favoritmu, dan kembali kapan saja saat kamu siap.</p></div>
            <div class="count">♡ {{ isset($wishlistItems) ? $wishlistItems->count() : 0 }} PRODUK</div>
        </div>

        @if(isset($wishlistItems) && $wishlistItems->isNotEmpty())
            <div class="wishlist-tools"><div><strong>Beauty picks pilihanmu</strong><br><span>Semua produk yang kamu simpan ada di sini.</span></div><span>Disimpan untuk nanti ♡</span></div>
            <div class="grid">
                @foreach($wishlistItems as $item)
                    @if($item->product)
                        @php
                            // Controller mengirim record Wishlist, produk diambil melalui relasi product.
                            $product = $item->product;

                            // Ambil gambar utama dari tabel product_images.
// Jika tidak ada gambar utama, gunakan gambar pertama.
                            $primaryImage = $product->images->firstWhere('is_primary', true);
                            $productImage = $primaryImage ?? $product->images->first();
                            $image = trim((string) ($productImage->image ?? ''));

                            if ($image !== '' && preg_match('/^https?:\\/\\//i', $image)) {
                                $imageUrl = $image;
                            } elseif ($image !== '') {
                                $image = str_replace('\\\\', '/', $image);
                                $image = ltrim($image, '/');
                                $image = preg_replace('#^(public/|storage/|app/public/)#i', '', $image);
                                $imageUrl = asset('storage/' . $image);
                            } else {
                                $imageUrl = null;
                            }

                            $finalPrice = $product->discount_price ?: $product->price;
                        @endphp
                        <article class="card">
                            <div class="photo">
                                <span class="saved">SAVED FOR YOU</span>

                                @if($imageUrl)
                                    <img
                                        src="{{ $imageUrl }}"
                                        alt="{{ $product->name }}"
                                        loading="lazy"
                                        onerror="this.onerror=null;this.style.display='none';this.parentElement.querySelector('.photo-placeholder').style.display='grid';"
                                    >
                                @endif

                                <div class="photo-placeholder" style="{{ $imageUrl ? 'display:none;' : 'display:grid;' }}">✧</div>

                                <form action="{{ route('wishlist.destroy', $item->id) }}" method="POST" class="remove-form">
                                    @csrf
                                    @method('DELETE')
                                    <button class="remove" type="submit" title="Hapus dari Wishlist" aria-label="Hapus {{ $product->name }} dari Wishlist">♥</button>
                                </form>
                            </div>

                            <div class="info">
                                <div class="brand">{{ $product->brand->name ?? 'VELORA BEAUTY' }}</div>
                                <div class="name">{{ $product->name }}</div>

                                <div class="price-line">
                                    <span class="price">Rp {{ number_format($finalPrice, 0, ',', '.') }}</span>
                                    @if($product->discount_price && $product->discount_price < $product->price)
                                        <span class="old-price">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                    @endif
                                </div>

                                <a class="cta" href="{{ route('products.show', $product->id) }}">LIHAT PRODUK</a>
                            </div>
                        </article>
                    @endif
                @endforeach
            </div>
        @else
            <section class="empty">
                <div class="empty-icon">♡</div>
                <h2>Belum ada produk favorit</h2>
                <p>Yuk, temukan skincare dan makeup favoritmu. Tekan ikon hati pada produk yang kamu suka, lalu simpan di wishlist ini.</p>
                <a class="shop" href="{{ route('home') }}">JELAJAHI PRODUK</a>
            </section>
        @endif
    </main>
    <footer class="footer">© {{ date('Y') }} VELORA Beauty & Care · Discover your beauty, define your confidence.</footer>
</body>
</html>
