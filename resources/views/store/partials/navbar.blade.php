{{-- VELORA shared navbar: gunakan di seluruh halaman storefront --}}
<style>
.velora-announcement{min-height:38px;padding:8px 14px;display:flex;justify-content:center;align-items:center;gap:23px;background:linear-gradient(90deg,#c91669,#ed368d 48%,#c91669);color:#fff;font-size:11px;font-weight:900;letter-spacing:.45px}
.velora-announcement span{white-space:nowrap}
.velora-site-header{position:sticky;top:0;z-index:50;background:rgba(255,250,253,.97);backdrop-filter:blur(14px);box-shadow:0 7px 24px rgba(105,43,76,.075);border-bottom:1px solid #f1dce6}
.velora-header-main{width:100%;max-width:1320px;min-height:84px;margin:auto;padding:12px 28px;display:grid;grid-template-columns:225px minmax(250px,1fr) auto;align-items:center;gap:30px}
.velora-logo{display:inline-block;color:#c51168;font-family:'Playfair Display',Georgia,serif;font-size:35px;font-weight:700;letter-spacing:2.5px;line-height:1;text-decoration:none;white-space:nowrap;text-shadow:0 3px 12px rgba(197,46,125,.08)}
.velora-logo small{display:block;margin-top:5px;text-align:center;color:#bd4d83;font-family:'Nunito Sans',Arial,sans-serif;font-size:8px;font-weight:800;letter-spacing:4px}
.velora-search{position:relative;width:100%}
.velora-search input{display:block;width:100%;height:46px;padding:0 54px 0 20px;border:1px solid #efb8d2;border-radius:28px;outline:none;background:#fff9fc;color:#594b55;font:14px 'Nunito Sans',Arial,sans-serif;box-shadow:0 2px 7px rgba(119,68,94,.035);transition:.2s ease}
.velora-search input::placeholder{color:#a497a0}
.velora-search input:focus{border-color:#e52c83;background:#fff;box-shadow:0 0 0 4px rgba(229,44,131,.12)}
.velora-search button{position:absolute;top:5px;right:6px;display:grid;place-items:center;width:34px;height:34px;border:0;border-radius:50%;background:linear-gradient(135deg,#f34b9c,#c9156a);color:#fff;font-size:21px;font-weight:900;cursor:pointer;box-shadow:0 4px 10px rgba(201,21,106,.24);transition:.2s ease}
.velora-search button:hover{background:linear-gradient(135deg,#c9156a,#9e0d51);transform:scale(1.06)}
.velora-header-actions{display:flex;align-items:center;gap:18px;color:#302630;font:800 12px 'Nunito Sans',Arial,sans-serif;white-space:nowrap}
.velora-header-actions a{display:inline-flex;align-items:center;gap:7px;color:inherit;text-decoration:none;transition:.2s ease}
.velora-header-actions a:hover,.velora-logout button:hover{color:#e51d7b;transform:translateY(-1px)}
.velora-action-icon{color:#d91c75;font-size:20px;line-height:1}
.velora-logout{display:inline-flex;align-items:center}
.velora-logout button{padding:0;border:0;background:transparent;color:#9b5278;font:800 13px 'Nunito Sans',Arial,sans-serif;cursor:pointer;transition:.2s ease}
.velora-main-nav{border-top:1px solid #f7eaf0;background:linear-gradient(180deg,#fff,#fff9fc)}
.velora-nav-inner{width:100%;max-width:1320px;min-height:50px;margin:auto;padding:0 28px;display:flex;justify-content:center;align-items:center;gap:clamp(22px,3.5vw,48px);overflow-x:auto}
.velora-nav-inner a{position:relative;padding:15px 2px 14px;color:#3e333c;font:900 13px 'Nunito Sans',Arial,sans-serif;text-decoration:none;white-space:nowrap;transition:.2s ease}
.velora-nav-inner a:after{position:absolute;right:100%;bottom:6px;left:0;height:3px;border-radius:5px;background:linear-gradient(90deg,#f34b9c,#bd0e62);content:"";transition:.2s ease}
.velora-nav-inner a:hover,.velora-nav-inner a.active{color:#d51670}
.velora-nav-inner a:hover:after,.velora-nav-inner a.active:after{right:0}
@media(max-width:1050px){.velora-header-main{grid-template-columns:185px minmax(180px,1fr) auto;gap:17px;padding-left:20px;padding-right:20px}.velora-header-actions{gap:14px}.velora-header-actions .velora-action-label{display:none}.velora-nav-inner{gap:25px;justify-content:flex-start}}
@media(max-width:720px){.velora-announcement{gap:10px;font-size:9px;overflow:hidden}.velora-announcement span:nth-child(n+3){display:none}.velora-header-main{grid-template-columns:1fr auto;gap:12px;padding:12px 15px}.velora-logo{font-size:29px}.velora-search{grid-column:1/-1;grid-row:2}.velora-header-actions{grid-column:2;grid-row:1;gap:12px}.velora-main-nav .velora-nav-inner{min-height:43px;padding:0 15px;gap:23px}.velora-nav-inner a{font-size:12px}}
</style>

<div class="velora-announcement">
    <span>✓ 100% Original</span><span>|</span>
    <span>♧ Gratis Ongkir Min. Belanja Rp199.000</span><span>|</span>
    <span>◇ Banyak Promo</span><span>|</span>
    <span>✧ Beauty Rewards</span>
</div>
<header class="velora-site-header">
    <div class="velora-header-main">
        <a href="{{ route('home') }}" class="velora-logo">✦ VELORA<small>BEAUTY &amp; CARE</small></a>
        <form class="velora-search" action="{{ route('home') }}" method="GET">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari produk, brand, atau kategori...">
            <button type="submit" aria-label="Cari">⌕</button>
        </form>
        <div class="velora-header-actions">
            @guest
                <a href="{{ route('login') }}"><span class="velora-action-icon">♙</span><span class="velora-action-label">Masuk / Daftar</span></a>
                <a href="{{ route('login') }}"><span class="velora-action-icon">♡</span><span class="velora-action-label">Wishlist</span></a>
                <a href="{{ route('login') }}"><span class="velora-action-icon">🛒</span><span class="velora-action-label">Keranjang</span></a>
            @else
                <a href="{{ route('home') }}"><span class="velora-action-icon">♙</span><span class="velora-action-label">{{ Auth::user()->name }}</span></a>
                <a href="{{ route('home') }}#featured"><span class="velora-action-icon">♡</span><span class="velora-action-label">Wishlist</span></a>
                <a href="{{ route('cart.index') }}"><span class="velora-action-icon">🛒</span><span class="velora-action-label">Keranjang</span></a>
                <form class="velora-logout" action="{{ route('logout') }}" method="POST">@csrf<button type="submit">Keluar</button></form>
            @endguest
        </div>
    </div>
    <nav class="velora-main-nav" aria-label="Navigasi utama">
        <div class="velora-nav-inner">
            <a href="{{ route('brands.index') }}" class="{{ request()->routeIs('brands.*') ? 'active' : '' }}">Brands</a>
            <a href="{{ route('home') }}#kategori">Makeup</a>
            <a href="{{ route('home') }}#kategori">Skincare</a>
            <a href="{{ route('haircare') }}" class="{{ request()->routeIs('haircare') ? 'active' : '' }}">Haircare</a>
            <a href="{{ route('bodycare') }}" class="{{ request()->routeIs('bodycare') ? 'active' : '' }}">Bodycare</a>
            <a href="{{ route('bestsellers') }}" class="{{ request()->routeIs('bestsellers') ? 'active' : '' }}">Best Sellers</a>
            <a href="{{ route('promo') }}" class="{{ request()->routeIs('promo') ? 'active' : '' }}">Promo</a>
        </div>
    </nav>
</header>
