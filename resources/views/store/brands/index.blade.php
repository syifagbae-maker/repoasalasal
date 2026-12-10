
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Our Brands - VELORA</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background:#fff7fb; font-family:'DM Sans',sans-serif; color:#392b34; }
        .topbar { background:#d90070; color:white; text-align:center; padding:9px; font-size:12px; font-weight:700; }
        .navbar { background:white; padding:20px 0; border-bottom:1px solid #f4dce8; }
        .logo { font-family:'Playfair Display',serif; color:#ad1765; font-size:32px; font-weight:700; text-decoration:none; }
        .nav-link { color:#382b34; font-weight:700; }
        .hero { background:linear-gradient(120deg,#ffe0ef,#fff1f7,#f9d1e5); border-radius:24px; padding:50px 35px; margin-top:30px; }
        .hero h1 { font-family:'Playfair Display',serif; color:#a51460; font-size:48px; font-weight:700; }
        .eyebrow { color:#d51b77; font-size:12px; letter-spacing:3px; font-weight:800; }
        .brand-card { display:block; background:white; padding:28px 20px; border-radius:20px; border:1px solid #f3dce7; text-align:center; text-decoration:none; color:#392b34; height:100%; transition:.2s; }
        .brand-card:hover { transform:translateY(-5px); box-shadow:0 12px 28px #d72b771c; color:#a51460; }
        .brand-logo { height:115px; display:flex; align-items:center; justify-content:center; margin-bottom:15px; }
        .brand-logo img { max-width:100%; max-height:105px; object-fit:contain; }
        .brand-placeholder { width:95px; height:95px; border-radius:50%; background:#fff0f7; display:flex; align-items:center; justify-content:center; color:#d12b7d; font-family:'Playfair Display',serif; font-size:28px; font-weight:700; }
        footer { background:#401b32; color:#f9dce9; padding:30px 0; margin-top:65px; }
    </style>
</head>
<body>

<div class="topbar">✦ VELORA BEAUTY & CARE · BEAUTY STARTS WITH YOU ✦</div>

<nav class="navbar">
    <div class="container d-flex justify-content-between align-items-center flex-wrap gap-3">
        <a href="{{ route('home') }}" class="logo">✦ VELORA</a>
        <div class="d-flex gap-3 flex-wrap">
            <a href="{{ route('home') }}" class="nav-link">Beranda</a>
            <a href="{{ route('categories.show', 2) }}" class="nav-link">Makeup</a>
            <a href="{{ route('categories.show', 1) }}" class="nav-link">Skincare</a>
        </div>
    </div>
</nav>

<main class="container">
    <section class="hero">
        <div class="eyebrow">BEAUTY BRANDS COLLECTION</div>
        <h1>Discover Your Favorite Brands</h1>
        <p class="text-secondary mt-3 mb-0">Kenali brand kecantikan pilihan dan temukan produk favoritmu di VELORA.</p>
    </section>

    <section class="mt-5">
        <div class="eyebrow">OUR COLLECTION</div>
        <h2 class="mt-2" style="font-family:'Playfair Display',serif;font-weight:700">Explore Our Brands</h2>

        <div class="row g-4 mt-2">
            @forelse($brands as $brand)
                <div class="col-6 col-md-4 col-lg-3">
                    <a href="{{ route('brands.show', $brand->slug) }}" class="brand-card">
                        <div class="brand-logo">
                            @if($brand->logo)
                                <img src="{{ asset('storage/' . ltrim($brand->logo, '/')) }}"
                                     alt="{{ $brand->name }}"
                                     onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                                <div class="brand-placeholder" style="display:none">
                                    {{ strtoupper(substr($brand->name,0,1)) }}
                                </div>
                            @else
                                <div class="brand-placeholder">{{ strtoupper(substr($brand->name,0,1)) }}</div>
                            @endif
                        </div>
                        <h5 class="fw-bold mb-1">{{ $brand->name }}</h5>
                        <p class="small text-secondary mb-2">{{ $brand->description }}</p>
                        <span class="small fw-bold" style="color:#c01669">{{ $brand->product_count }} Produk</span>
                        <div class="mt-3 small fw-bold">Lihat Koleksi →</div>
                    </a>
                </div>
            @empty
                <div class="col-12 text-center bg-white rounded-4 p-5">
                    Belum ada brand aktif.
                </div>
            @endforelse
        </div>
    </section>
</main>

<footer>
    <div class="container"><strong>✦ VELORA BEAUTY & CARE</strong></div>
</footer>

</body>
</html>
