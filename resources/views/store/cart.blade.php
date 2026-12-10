
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja | VELORA</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --pink: #d9277e;
            --pink-dark: #a9145c;
            --pink-soft: #fff1f7;
            --text: #352b33;
            --muted: #81757e;
            --border: #eee2e9;
            --white: #ffffff;
            --font: 'DM Sans', sans-serif;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #fff8fb;
            color: var(--text);
            font-family: var(--font);
            font-size: 14px;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button, input {
            font: inherit;
        }

        /* HEADER */
        .topbar {
            padding: 10px 15px;
            background: #a9145c;
            color: white;
            text-align: center;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.5px;
        }

        .header {
            background: white;
            border-bottom: 1px solid var(--border);
        }

        .header-inner {
            max-width: 1240px;
            min-height: 92px;
            margin: auto;
            padding: 15px 25px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 11px;
            color: var(--pink-dark);
        }

        .logo-star {
            font-size: 35px;
        }

        .logo-name {
            display: block;
            font-family: 'Playfair Display', serif;
            font-size: 34px;
            font-weight: 700;
            letter-spacing: 1px;
            line-height: 1;
        }

        .logo-caption {
            display: block;
            margin-top: 7px;
            color: #927d89;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 3px;
        }

        .header-link {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 12px 17px;
            border: 1px solid #ead0dd;
            border-radius: 30px;
            color: var(--pink-dark);
            font-size: 13px;
            font-weight: 700;
            transition: .2s;
        }

        .header-link:hover {
            background: var(--pink-soft);
            border-color: #dca6c1;
        }

        /* PAGE */
        .page {
            min-height: calc(100vh - 130px);
            padding: 38px 24px 65px;
            background:
                radial-gradient(ellipse at 5% 5%, rgba(246, 202, 222, .4), transparent 36%),
                #fff6fa;
        }

        .container {
            max-width: 1240px;
            margin: auto;
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 22px;
            color: #8d8089;
            font-size: 12px;
        }

        .breadcrumb a:hover,
        .breadcrumb .current {
            color: var(--pink-dark);
        }

        .breadcrumb .current {
            font-weight: 700;
        }

        .heading-row {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 28px;
        }

        .heading-kicker {
            margin-bottom: 8px;
            color: var(--pink-dark);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.5px;
        }

        .page-title {
            margin: 0;
            color: #382b35;
            font-family: 'Playfair Display', serif;
            font-size: clamp(34px, 4vw, 42px);
            font-weight: 700;
            line-height: 1.2;
        }

        .page-description {
            margin: 10px 0 0;
            color: var(--muted);
            font-size: 15px;
            line-height: 1.6;
        }

        .back-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            flex-shrink: 0;
            padding: 12px 18px;
            border: 1px solid #e7c6d7;
            border-radius: 30px;
            background: white;
            color: var(--pink-dark);
            font-size: 13px;
            font-weight: 700;
            transition: .2s;
        }

        .back-button:hover {
            background: var(--pink-dark);
            border-color: var(--pink-dark);
            color: white;
            transform: translateY(-1px);
        }

        /* LAYOUT */
        .cart-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 355px;
            gap: 24px;
            align-items: start;
        }

        .panel {
            overflow: hidden;
            border: 1px solid var(--border);
            border-radius: 18px;
            background: white;
            box-shadow: 0 8px 26px rgba(91, 40, 66, .05);
        }

        .panel-header {
            min-height: 68px;
            padding: 18px 23px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid var(--border);
        }

        .panel-heading {
            display: flex;
            align-items: center;
            gap: 11px;
            margin: 0;
            font-size: 16px;
            font-weight: 800;
        }

        .panel-heading i {
            color: var(--pink);
            font-size: 19px;
        }

        .count-pill {
            min-width: 31px;
            height: 31px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 9px;
            border-radius: 30px;
            background: #fbe8f1;
            color: var(--pink-dark);
            font-size: 13px;
            font-weight: 800;
        }

        /* PRODUCT */
        .cart-item {
            display: grid;
            grid-template-columns: 118px minmax(0, 1fr) auto;
            align-items: center;
            gap: 20px;
            padding: 23px;
            border-bottom: 1px solid #f0e7ec;
        }

        .cart-item:last-child {
            border-bottom: 0;
        }

        .cart-item:hover {
            background: #fffafd;
        }

        .image-frame {
            width: 118px;
            height: 130px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border: 1px solid #f0dce6;
            border-radius: 14px;
            background: #fff6fa;
        }

        .product-image {
            width: 100%;
            height: 100%;
            padding: 6px;
            object-fit: contain;
        }

        .image-fallback {
            color: #d95b98;
            font-size: 32px;
        }

        .product-info {
            min-width: 0;
        }

        .product-name {
            margin: 0 0 7px;
            color: #382d36;
            font-size: 16px;
            line-height: 1.45;
            font-weight: 800;
        }

        .product-brand {
            margin-bottom: 7px;
            color: #bd3b7c;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        .product-detail {
            margin-bottom: 11px;
            color: #827680;
            font-size: 12px;
            line-height: 1.5;
        }

        .product-price {
            color: var(--pink-dark);
            font-size: 19px;
            font-weight: 800;
        }

        .quantity-form {
            margin-top: 12px;
        }

        .quantity-box {
            width: fit-content;
            height: 38px;
            display: inline-flex;
            align-items: center;
            overflow: hidden;
            border: 1px solid #e7cbd9;
            border-radius: 9px;
            background: #fff9fc;
        }

        .quantity-box button {
            width: 38px;
            height: 38px;
            border: 0;
            background: transparent;
            color: var(--pink-dark);
            font-size: 18px;
            font-weight: 700;
            cursor: pointer;
        }

        .quantity-box button:hover {
            background: #fbe7f1;
        }

        .quantity-box input {
            width: 40px;
            height: 38px;
            padding: 0;
            border: 0;
            outline: none;
            background: white;
            color: #44343f;
            text-align: center;
            font-size: 14px;
            font-weight: 800;
        }

        .remove-form {
            margin-top: 9px;
        }

        .remove-button {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 3px 0;
            border: 0;
            background: transparent;
            color: #8f828a;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
        }

        .remove-button:hover {
            color: #c51c68;
        }

        .item-total {
            align-self: center;
            color: #3b2b37;
            font-size: 15px;
            font-weight: 800;
            white-space: nowrap;
        }

        /* SUMMARY */
        .summary {
            position: sticky;
            top: 20px;
            padding: 24px;
        }

        .summary-label {
            margin-bottom: 8px;
            color: var(--pink-dark);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .summary-title {
            margin: 0 0 24px;
            color: #382b35;
            font-family: 'Playfair Display', serif;
            font-size: 25px;
            font-weight: 700;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
            margin: 16px 0;
            color: #81757e;
            font-size: 13px;
            line-height: 1.5;
        }

        .summary-row strong {
            color: #44343f;
            font-size: 13px;
            text-align: right;
        }

        .summary-rule {
            margin: 21px 0;
            border: 0;
            border-top: 1px solid var(--border);
        }

        .total-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .total-label {
            color: #493642;
            font-size: 14px;
            font-weight: 800;
        }

        .total-amount {
            color: var(--pink-dark);
            font-size: 23px;
            font-weight: 800;
            white-space: nowrap;
        }

        .checkout-button {
            width: 100%;
            min-height: 54px;
            margin-top: 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            border: 0;
            border-radius: 11px;
            background: linear-gradient(105deg, #d9277e, #a9145c);
            color: white;
            font-size: 13px;
            font-weight: 800;
            cursor: pointer;
            box-shadow: 0 8px 18px rgba(169,20,92,.17);
            transition: .2s;
        }

        .checkout-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 11px 22px rgba(169,20,92,.25);
        }

        .summary-back {
            display: block;
            margin-top: 17px;
            color: var(--pink-dark);
            text-align: center;
            font-size: 12px;
            font-weight: 700;
        }

        .summary-back:hover {
            text-decoration: underline;
        }

        .secure-box {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-top: 22px;
            padding: 14px;
            border-radius: 10px;
            background: #fff4f8;
            color: #81757e;
            font-size: 11px;
            line-height: 1.7;
        }

        .secure-box i {
            flex-shrink: 0;
            color: #b52b70;
            font-size: 16px;
        }

        /* BENEFITS */
        .benefits {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 13px;
            margin-top: 22px;
        }

        .benefit {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 16px;
            border: 1px solid var(--border);
            border-radius: 13px;
            background: white;
        }

        .benefit-icon {
            width: 38px;
            height: 38px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background: #fbe9f1;
            color: var(--pink-dark);
            font-size: 17px;
        }

        .benefit strong {
            display: block;
            margin-bottom: 4px;
            color: #483540;
            font-size: 12px;
            font-weight: 800;
        }

        .benefit span {
            display: block;
            color: #81757e;
            font-size: 11px;
            line-height: 1.5;
        }

        /* EMPTY CART */
        .empty-state {
            padding: 65px 25px;
            text-align: center;
        }

        .empty-icon {
            width: 85px;
            height: 85px;
            margin: 0 auto 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 24px;
            background: #fbe9f1;
            color: #c04483;
            font-size: 35px;
        }

        .empty-state h2 {
            margin: 0 0 12px;
            font-family: 'Playfair Display', serif;
            font-size: 26px;
        }

        .empty-state p {
            max-width: 400px;
            margin: 0 auto 24px;
            color: #81757e;
            font-size: 14px;
            line-height: 1.7;
        }

        .empty-button {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 14px 23px;
            border-radius: 30px;
            background: var(--pink-dark);
            color: white;
            font-size: 13px;
            font-weight: 800;
            transition: .2s;
        }

        .empty-button:hover {
            background: var(--pink);
        }

        /* RESPONSIVE */
        @media (max-width: 900px) {
            .cart-layout {
                grid-template-columns: 1fr;
            }

            .summary {
                position: static;
            }
        }

        @media (max-width: 600px) {
            body {
                font-size: 14px;
            }

            .header-inner {
                min-height: 78px;
                padding: 12px 16px;
            }

            .logo-name {
                font-size: 27px;
            }

            .logo-star {
                font-size: 29px;
            }

            .logo-caption {
                font-size: 8px;
                letter-spacing: 2px;
            }

            .header-link {
                padding: 10px 12px;
                font-size: 11px;
            }

            .page {
                padding: 25px 13px 45px;
            }

            .heading-row {
                align-items: flex-start;
                flex-direction: column;
            }

            .page-title {
                font-size: 35px;
            }

            .page-description {
                font-size: 13px;
            }

            .back-button {
                padding: 10px 15px;
                font-size: 12px;
            }

            .cart-item {
                grid-template-columns: 90px minmax(0, 1fr);
                gap: 13px;
                padding: 17px 13px;
            }

            .image-frame {
                width: 90px;
                height: 108px;
            }

            .product-name {
                font-size: 14px;
            }

            .product-brand,
            .product-detail {
                font-size: 11px;
            }

            .product-price {
                font-size: 17px;
            }

            .item-total {
                grid-column: 2;
                justify-self: start;
                margin-top: -3px;
                font-size: 13px;
            }

            .panel-header {
                padding: 16px;
            }

            .panel-heading {
                font-size: 14px;
            }

            .summary {
                padding: 21px 17px;
            }

            .benefits {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <div class="topbar">
        VELORA BEAUTY &nbsp; · &nbsp; BEAUTY & CARE
    </div>

    <header class="header">
        <div class="header-inner">
            <a href="{{ route('home') }}" class="logo">
                <span class="logo-star">✦</span>
                <span>
                    <span class="logo-name">VELORA</span>
                    <span class="logo-caption">BEAUTY &amp; CARE</span>
                </span>
            </a>

            <a href="{{ route('home') }}" class="header-link">
                <i class="bi bi-arrow-left"></i>
                Kembali Belanja
            </a>
        </div>
    </header>

    <main class="page">
        <div class="container">

            <div class="breadcrumb">
                <a href="{{ route('home') }}">Beranda</a>
                <i class="bi bi-chevron-right"></i>
                <span class="current">Keranjang Belanja</span>
            </div>

            <div class="heading-row">
                <div>
                    <div class="heading-kicker">KERANJANG BELANJA</div>
                    <h1 class="page-title">Keranjang Belanja</h1>
                    <p class="page-description">
                        Periksa produk pilihanmu sebelum melanjutkan pesanan.
                    </p>
                </div>

                <a href="{{ route('home') }}" class="back-button">
                    <i class="bi bi-arrow-left"></i>
                    Lanjut memilih produk
                </a>
            </div>

            @if(isset($cartItems) && $cartItems->count() > 0)

                <div class="cart-layout">

                    <section class="panel">
                        <div class="panel-header">
                            <h2 class="panel-heading">
                                <i class="bi bi-bag"></i>
                                Produk dalam keranjang
                            </h2>

                            <span class="count-pill">
                                {{ $cartItems->sum('quantity') }}
                            </span>
                        </div>

                        @foreach($cartItems as $item)
                            <article class="cart-item">

                                <div class="image-frame">
                                    @if(!empty($item->image))
                                        <img
                                            src="{{ asset('storage/' . ltrim($item->image, '/')) }}"
                                            alt="{{ $item->name }}"
                                            class="product-image"
                                            onerror="this.style.display='none'; this.nextElementSibling.style.display='block';"
                                        >
                                        <i class="bi bi-image image-fallback" style="display:none;"></i>
                                    @else
                                        <i class="bi bi-image image-fallback"></i>
                                    @endif
                                </div>

                                <div class="product-info">
                                    <h3 class="product-name">{{ $item->name }}</h3>

                                    @if(!empty($item->brand_name))
                                        <div class="product-brand">{{ $item->brand_name }}</div>
                                    @endif

                                    <div class="product-detail">
                                        {{ $item->variant_name ?? 'Varian reguler' }}
                                        @if(!empty($item->variant_sku))
                                            &nbsp;·&nbsp; SKU {{ $item->variant_sku }}
                                        @elseif(!empty($item->sku))
                                            &nbsp;·&nbsp; SKU {{ $item->sku }}
                                        @endif
                                    </div>

                                    <div class="product-price">
                                        Rp {{ number_format($item->unit_price, 0, ',', '.') }}
                                    </div>

                                    <form
                                        action="{{ route('cart.update', $item->cart_item_id) }}"
                                        method="POST"
                                        class="quantity-form"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <div class="quantity-box">
                                            <button type="button" onclick="changeQuantity(this, -1)" aria-label="Kurangi jumlah">−</button>

                                            <input
                                                type="number"
                                                name="quantity"
                                                value="{{ $item->quantity }}"
                                                min="1"
                                                max="{{ $item->stock }}"
                                                readonly
                                            >

                                            <button type="button" onclick="changeQuantity(this, 1)" aria-label="Tambah jumlah">+</button>
                                        </div>
                                    </form>

                                    <form
                                        action="{{ route('cart.remove', $item->cart_item_id) }}"
                                        method="POST"
                                        class="remove-form"
                                        onsubmit="return confirm('Hapus produk ini dari keranjang?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="remove-button">
                                            <i class="bi bi-trash3"></i>
                                            Hapus produk
                                        </button>
                                    </form>
                                </div>

                                <div class="item-total">
                                    Rp {{ number_format($item->unit_price * $item->quantity, 0, ',', '.') }}
                                </div>

                            </article>
                        @endforeach
                    </section>

                    <aside class="panel summary">
                        <div class="summary-label">RINGKASAN PESANAN</div>
                        <h2 class="summary-title">Detail Belanja</h2>

                        <div class="summary-row">
                            <span>Jumlah produk</span>
                            <strong>{{ $cartItems->sum('quantity') }} item</strong>
                        </div>

                        <div class="summary-row">
                            <span>Subtotal produk</span>
                            <strong>Rp {{ number_format($subtotal, 0, ',', '.') }}</strong>
                        </div>

                        <div class="summary-row">
                            <span>Ongkos kirim</span>
                            <strong>Dihitung saat checkout</strong>
                        </div>

                        <hr class="summary-rule">

                        <div class="total-row">
                            <span class="total-label">Total sementara</span>
                            <span class="total-amount">
                                Rp {{ number_format($subtotal, 0, ',', '.') }}
                            </span>
                        </div>

                        <a href="{{ route('checkout.index') }}">
                            <button type="button" class="checkout-button">
                                <i class="bi bi-lock-fill"></i>
                                Lanjut ke checkout
                                <i class="bi bi-arrow-right"></i>
                            </button>
                        </a>

                        <a href="{{ route('home') }}" class="summary-back">
                            <i class="bi bi-arrow-left"></i>
                            Lanjut belanja
                        </a>

                        <div class="secure-box">
                            <i class="bi bi-shield-check"></i>
                            <span>
                                Periksa kembali pesananmu. Ongkos kirim dan
                                detail pengiriman akan dihitung pada tahap checkout.
                            </span>
                        </div>
                    </aside>

                </div>

                <div class="benefits">
                    <div class="benefit">
                        <div class="benefit-icon">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <div>
                            <strong>Belanja nyaman</strong>
                            <span>Pesanan tersimpan di keranjang.</span>
                        </div>
                    </div>

                    <div class="benefit">
                        <div class="benefit-icon">
                            <i class="bi bi-box-seam"></i>
                        </div>
                        <div>
                            <strong>Produk pilihan</strong>
                            <span>Temukan kebutuhan beauty-mu.</span>
                        </div>
                    </div>

                    <div class="benefit">
                        <div class="benefit-icon">
                            <i class="bi bi-bag-check"></i>
                        </div>
                        <div>
                            <strong>Siap checkout</strong>
                            <span>Lanjutkan pesanan dengan mudah.</span>
                        </div>
                    </div>
                </div>

            @else

                <section class="panel">
                    <div class="empty-state">
                        <div class="empty-icon">
                            <i class="bi bi-bag"></i>
                        </div>

                        <h2>Keranjang masih kosong</h2>

                        <p>
                            Kamu belum menambahkan produk ke keranjang.
                            Yuk, lihat koleksi VELORA dan temukan produk favoritmu.
                        </p>

                        <a href="{{ route('home') }}" class="empty-button">
                            <i class="bi bi-arrow-left"></i>
                            Mulai belanja
                        </a>
                    </div>
                </section>

            @endif

        </div>
    </main>

    <script>
        function changeQuantity(button, amount) {
            const form = button.closest('.quantity-form');
            const input = form.querySelector('input[name="quantity"]');

            const current = parseInt(input.value, 10) || 1;
            const min = parseInt(input.min, 10) || 1;
            const max = parseInt(input.max, 10) || 999999;

            const next = Math.min(max, Math.max(min, current + amount));

            if (next === current) {
                return;
            }

            input.value = next;
            form.submit();
        }
    </script>

</body>
</html>
