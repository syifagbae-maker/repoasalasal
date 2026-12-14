<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#fff2f7">
    <title>Promo & Penawaran Spesial — VELORA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@400;500;600;700;800;900&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <style>
        /* Navbar disamakan dengan homepage VELORA */
        .site-header{position:sticky;top:0;z-index:50;background:rgba(255,255,255,.97);backdrop-filter:blur(14px);box-shadow:0 2px 12px rgba(50,25,40,.07);border-bottom:1px solid #f3e9ee}
        .header-main{max-width:1320px;margin:auto;min-height:76px;padding:12px 22px;display:grid;grid-template-columns:220px minmax(260px,1fr) auto;align-items:center;gap:28px}
        .logo{font-family:'Playfair Display',serif;font-size:35px;letter-spacing:2px;color:#30242e;font-weight:700;line-height:1;white-space:nowrap}
        .logo small{display:block;text-align:center;font-family:'Nunito Sans',sans-serif;font-size:8px;letter-spacing:4px;color:#ad7a91;font-weight:800;margin-top:5px}
        .search{position:relative;min-width:0}
        .search input{width:100%;height:43px;border:1px solid #e8c9d8;border-radius:28px;background:#fff;padding:0 48px 0 20px;font-size:14px;color:#594b55;outline:none}
        .search input:focus{border-color:#d9438e;box-shadow:0 0 0 3px rgba(217,67,142,.09)}
        .search input::placeholder{color:#a497a0}
        .search button{position:absolute;right:8px;top:5px;width:33px;height:33px;border:0;border-radius:50%;background:linear-gradient(100deg,#df3e8b,#c62c7b);color:#fff;font-size:20px}
        .header-actions{display:flex;align-items:center;gap:20px;font-size:13px;font-weight:800;white-space:nowrap}
        .header-actions a{display:flex;align-items:center;gap:7px;transition:.2s}
        .header-actions a:hover,.header-logout button:hover{color:#e51d7b}
        .action-icon{font-size:22px;line-height:1;color:#d93688}
        .header-logout{display:inline-flex;align-items:center}
        .header-logout button{border:0;background:transparent;color:#9b5278;font-size:13px;font-weight:800;cursor:pointer}
        .main-nav{background:#fff;border-top:0}
        .nav-inner{max-width:1320px;margin:auto;padding:0 22px;min-height:52px;display:flex;justify-content:center;align-items:center;gap:clamp(18px,2.6vw,36px);overflow-x:auto}
        .nav-inner a{font-size:13px;font-weight:900;white-space:nowrap;color:#332c32;padding:15px 0;position:relative}
        .nav-inner a:after{content:"";position:absolute;left:0;right:100%;bottom:8px;height:2px;background:#e72e78;transition:.2s}
        .nav-inner a:hover,.nav-inner a.active{color:#d93688}
        .nav-inner a:hover:after,.nav-inner a.active:after{right:0}
        @media(max-width:1000px){.header-main{grid-template-columns:180px minmax(180px,1fr) auto;gap:16px;padding:12px 18px}.header-actions{gap:12px}.header-actions .action-label{display:none}}
        @media(max-width:650px){.header-main{grid-template-columns:1fr auto;gap:12px;padding:12px 15px}.logo{font-size:29px}.search{grid-column:1/-1;grid-row:2}.header-actions{grid-column:2;grid-row:1;gap:12px}.nav-inner{justify-content:flex-start;padding:0 15px;gap:22px;min-height:43px}.nav-inner a{font-size:12px}}
        :root{--pink:#d9438e;--deep:#c52e7d;--mid:#e879ad;--pale:#fff2f7;--rose:#f8dce9;--ink:#302630;--muted:#786b75;--line:#f0dce6;--shadow:0 8px 26px rgba(113,58,88,.08)}
        *{box-sizing:border-box;margin:0;padding:0}html{scroll-behavior:smooth}body{font-family:'Nunito Sans',sans-serif;color:var(--ink);background:radial-gradient(ellipse at 5% 10%,rgba(255,211,231,.55),transparent 28%),linear-gradient(180deg,#fff8fb,#fff 55%,#fff5f9);font-size:14px}a{text-decoration:none;color:inherit}
        .announcement{height:38px;display:flex;align-items:center;justify-content:center;gap:23px;background:linear-gradient(90deg,#df8bad,#e9a3bd,#d984aa);color:white;font-size:11px;font-weight:900;letter-spacing:.5px;text-align:center;padding:0 12px}
        .wrap{max-width:1240px;margin:auto;padding:0 24px}.hero{margin:28px auto 0;min-height:300px;border-radius:22px;overflow:hidden;position:relative;background:linear-gradient(100deg,rgba(255,226,239,.98) 0%,rgba(255,229,241,.9) 48%,rgba(255,226,239,.12) 100%),url('https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?auto=format&fit=crop&w=1800&q=90') center right/cover;box-shadow:var(--shadow);display:flex;align-items:center}.hero-copy{padding:46px 7%;max-width:650px}.eyebrow{font-size:11px;letter-spacing:2px;text-transform:uppercase;color:#a84d7e;font-weight:900;margin-bottom:12px}.hero h1{font-family:'Playfair Display',serif;font-size:clamp(35px,5vw,58px);line-height:1.08;color:#bd246f;margin-bottom:14px}.hero p{font-size:15px;line-height:1.7;color:#594653;font-weight:700;max-width:440px}.hero-pill{display:inline-block;margin-top:20px;background:linear-gradient(100deg,#df3e8b,#c62c7b);color:#fff;padding:12px 23px;border-radius:30px;font-size:12px;font-weight:900;letter-spacing:.5px}
        .section{padding:42px 0 0}.heading{text-align:center;margin-bottom:22px}.heading .eyebrow{margin-bottom:5px}.heading h2{font-size:28px;font-weight:900;color:#342934}.heading p{color:var(--muted);margin-top:6px}
        .deal-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:18px}.deal{min-height:220px;border:1px solid var(--line);border-radius:17px;overflow:hidden;position:relative;padding:24px;display:flex;align-items:flex-end;box-shadow:0 5px 18px rgba(106,60,86,.05);isolation:isolate}.deal:before{content:"";position:absolute;inset:0;background:linear-gradient(90deg,rgba(255,239,247,.97),rgba(255,239,247,.76) 58%,rgba(255,239,247,.05));z-index:-1}.deal:after{content:"";position:absolute;inset:0;background-size:cover;background-position:center;z-index:-2;transition:transform .4s}.deal:hover:after{transform:scale(1.05)}.deal:nth-child(1):after{background-image:url('https://images.unsplash.com/photo-1596462502278-27bfdc403348?auto=format&fit=crop&w=900&q=85')}.deal:nth-child(2):after{background-image:url('https://images.unsplash.com/photo-1601049541289-9b1b7bbbfe19?auto=format&fit=crop&w=900&q=85')}.deal:nth-child(3):after{background-image:url('https://images.unsplash.com/photo-1556229010-6c3f2c9ca5f8?auto=format&fit=crop&w=900&q=85')}.deal-copy{max-width:75%}.deal-label{display:inline-block;background:#fff;color:var(--deep);padding:5px 10px;border-radius:20px;font-size:10px;font-weight:900;letter-spacing:.7px}.deal h3{font-size:25px;line-height:1.15;color:#b92d70;margin:10px 0 5px;font-weight:900}.deal p{font-size:12px;color:#5d4c57;font-weight:800;line-height:1.5}.deal a{display:inline-block;margin-top:13px;color:var(--deep);font-size:12px;font-weight:900;border-bottom:1px solid var(--pink)}
        .benefit{margin-top:38px;background:#fff3f8;border:1px solid #f4dce8;border-radius:16px;padding:22px;display:grid;grid-template-columns:repeat(3,1fr);gap:15px}.benefit-item{text-align:center}.benefit-item strong{display:block;color:#9f3b70;font-size:14px;font-weight:900}.benefit-item span{display:block;color:var(--muted);font-size:11px;margin-top:4px}
        .terms{max-width:800px;margin:35px auto 0;padding:20px 22px;border:1px dashed #e8bfd2;border-radius:13px;background:rgba(255,255,255,.75)}.terms h3{font-size:14px;color:#9f3b70;margin-bottom:8px}.terms ul{padding-left:18px;color:#756873;font-size:12px;line-height:1.8}
        .footer{margin-top:48px;background:#fff7fb;border-top:1px solid #f1dfe8;padding:23px 20px;text-align:center;color:#8b7482;font-size:11px}.footer strong{font-family:'Playfair Display',serif;font-size:18px;letter-spacing:2px;color:#c93681;display:block;margin-bottom:5px}
        @media(max-width:800px){.deal-grid{grid-template-columns:1fr 1fr}.deal:last-child{grid-column:1/-1}.hero{min-height:270px;background-position:center right 35%}.hero-copy{padding:35px 6%;max-width:75%}}
        @media(max-width:560px){.header-main{min-height:66px;padding:10px 16px}.logo{font-size:28px}.back-link{font-size:11px;padding:8px 11px}.nav-inner{justify-content:flex-start;padding:0 16px}.wrap{padding:0 15px}.hero{margin-top:16px;min-height:260px;border-radius:15px;background-position:center right 30%}.hero-copy{max-width:88%;padding:30px 22px}.hero h1{font-size:35px}.hero p{font-size:13px}.deal-grid{grid-template-columns:1fr;gap:12px}.deal,.deal:last-child{grid-column:auto;min-height:190px}.deal-copy{max-width:75%}.benefit{grid-template-columns:1fr;gap:18px;padding:20px}.section{padding-top:32px}.heading h2{font-size:24px}}
        /* VELORA: pink lebih pekat, mengikuti warna navbar homepage */
        .announcement{
            background:linear-gradient(90deg,#e6007e 0%,#d90072 50%,#e6007e 100%) !important;
            color:#fff !important;
        }
        .logo{color:#d41478 !important;}
        .logo small{color:#bd4b88 !important;}
        .action-icon{color:#e6007e !important;}
        .search button{background:linear-gradient(100deg,#ed168b,#cf006d) !important;}
        .nav-inner a:after{background:#e6007e !important;}
        .nav-inner a:hover,.nav-inner a.active{color:#e6007e !important;}
        .search input:focus{border-color:#e6007e !important;box-shadow:0 0 0 3px rgba(230,0,126,.12) !important;}
    </style>
</head>
<body>
    @include('store.partials.navbar')

    <main class="wrap">
        <section class="hero">
            <div class="hero-copy">
                <div class="eyebrow">A little treat for your beauty routine</div>
                <h1>Special Deals,<br>Extra Glow!</h1>
                <p>Temukan penawaran spesial pilihan VELORA dan lengkapi rutinitas kecantikanmu dengan harga yang lebih menyenangkan.</p>
                <a href="#promo" class="hero-pill">LIHAT PROMO SEKARANG ↓</a>
            </div>
        </section>

        <section class="section" id="promo">
            <div class="heading">
                <div class="eyebrow">Don't miss the moment</div>
                <h2>Promo Spesial VELORA</h2>
                <p>Penawaran pilihan untuk menemani hari cantikmu.</p>
            </div>
            <div class="deal-grid">
                <article class="deal">
                    <div class="deal-copy">
                        <span class="deal-label">MAKEUP FAVORITES</span>
                        <h3>Beauty Picks</h3>
                        <p>Temukan makeup favorit untuk tampil percaya diri setiap hari.</p>
                        <a href="{{ route('home') }}#featured">Jelajahi produk →</a>
                    </div>
                </article>
                <article class="deal">
                    <div class="deal-copy">
                        <span class="deal-label">BODY CARE MOMENT</span>
                        <h3>Glow & Care</h3>
                        <p>Waktunya beri perhatian ekstra untuk kulitmu.</p>
                        <a href="{{ route('home') }}#featured">Jelajahi produk →</a>
                    </div>
                </article>
                <article class="deal">
                    <div class="deal-copy">
                        <span class="deal-label">SKINCARE ROUTINE</span>
                        <h3>Daily Glow</h3>
                        <p>Lengkapi skincare routine dan rawat kulit setiap hari.</p>
                        <a href="{{ route('home') }}#featured">Jelajahi produk →</a>
                    </div>
                </article>
            </div>
        </section>

        <section class="benefit" aria-label="Keuntungan berbelanja">
            <div class="benefit-item"><strong>♡ Beauty for Everyone</strong><span>Pilihan produk untuk kebutuhan kecantikanmu.</span></div>
            <div class="benefit-item"><strong>✦ Special Offers</strong><span>Nikmati penawaran spesial dari VELORA.</span></div>
            <div class="benefit-item"><strong>❀ Shop with Love</strong><span>Temukan produk favorit dengan nyaman.</span></div>
        </section>

        <section class="terms">
            <h3>Informasi Promo</h3>
            <ul>
                <li>Promo dan penawaran dapat berubah sewaktu-waktu.</li>
                <li>Ketersediaan produk mengikuti stok yang tersedia.</li>
                <li>Periksa detail harga dan promo pada halaman produk sebelum melakukan pembelian.</li>
            </ul>
        </section>
    </main>

    <footer class="footer"><strong>VELORA</strong>Beauty, Care & Confidence<br>© {{ date('Y') }} VELORA. All rights reserved.</footer>
</body>
</html>
