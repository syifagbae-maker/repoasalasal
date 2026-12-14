<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Best Sellers | VELORA Beauty</title>

    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Nunito Sans', sans-serif;
            background: #fff7fa;
            color: #302630;
        }

        a { text-decoration: none; color: inherit; }

        /* KONTEN BEST SELLERS */
        .page-heading {
            text-align: center;
            padding: 65px 20px 45px;
            background: linear-gradient(135deg, #fce4ef, #fff7fa);
        }

        .page-heading small {
            color: #c93681;
            font-weight: 800;
            letter-spacing: 3px;
        }

        .page-heading h1 {
            font-family: 'Playfair Display', serif;
            font-size: 42px;
            margin: 12px 0;
        }

        .page-heading p { color: #806b79; }

        .container {
            max-width: 1350px;
            margin: auto;
            padding: 45px 5%;
        }

        .section-title { margin-bottom: 25px; }
        .section-title h2 { font-size: 23px; }

        .section-title p {
            color: #999;
            font-size: 13px;
            margin-top: 5px;
        }

        .products {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 24px;
        }

        .product-card {
            background: #fff;
            border: 1px solid #f1dce7;
            border-radius: 13px;
            overflow: hidden;
            transition: .3s;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(150,70,110,.12);
        }

        .product-image {
            height: 240px;
            position: relative;
            background: #fff1f7;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .badge {
            position: absolute;
            top: 12px;
            left: 12px;
            background: #d9438e;
            color: #fff;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 800;
        }

        .product-info { padding: 17px; }

        .brand {
            color: #a58b9a;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .product-info h3 {
            font-size: 14px;
            margin: 8px 0;
            min-height: 40px;
        }

        .price {
            color: #c93681;
            font-size: 16px;
            font-weight: 800;
            margin-bottom: 15px;
        }

        .detail-btn {
            display: block;
            text-align: center;
            padding: 11px;
            background: #c93681;
            color: #fff;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 800;
        }

        .detail-btn:hover { background: #a72b6b; }

        .empty {
            grid-column: 1 / -1;
            text-align: center;
            padding: 65px 15px;
            background: #fff;
            border-radius: 12px;
            color: #806b79;
        }

        .pagination { margin-top: 35px; }

        .footer {
            background: #382b35;
            color: #fff;
            text-align: center;
            padding: 25px;
            font-size: 12px;
        }

        @media(max-width: 1100px) {
            .header { padding-left: 4%; padding-right: 4%; gap: 16px; }
            .logo { font-size: 34px; }
            .header-actions { gap: 12px; font-size: 12px; }
        }

        @media(max-width: 900px) {
            .header { flex-wrap: wrap; justify-content: center; }
            .header-search { order: 3; flex-basis: 100%; max-width: 100%; }
            .main-nav { gap: 22px; }
            .products { grid-template-columns: repeat(2, 1fr); }
        }

        @media(max-width: 550px) {
            .top-bar { gap: 8px 13px; font-size: 10px; }
            .header { padding: 17px 15px; gap: 14px; }
            .logo { font-size: 32px; }
            .header-actions { width: 100%; justify-content: center; flex-wrap: wrap; }
            .main-nav { gap: 15px 20px; padding: 14px 12px; }
            .main-nav a { font-size: 12px; }
            .page-heading { padding: 45px 15px 35px; }
            .page-heading h1 { font-size: 32px; }
            .product-image { height: 170px; }
            .products { gap: 12px; }
        }
    </style>
</head>

<body>

    @include('store.partials.navbar')

    <section class="page-heading">
        <small>VELORA CUSTOMER FAVORITES</small>
        <h1>Best Sellers</h1>
        <p>Temukan produk kecantikan favorit pilihan pelanggan VELORA.</p>
    </section>

    <main class="container">
        <div class="section-title">
            <h2>Our Best Sellers</h2>
            <p>Koleksi produk unggulan VELORA</p>
        </div>

        <div class="products">
            @forelse($products as $product)
                <article class="product-card">
                    <div class="product-image">
                        <img
                            src="{{ $product->image ? asset('storage/'.$product->image) : 'https://placehold.co/400x400?text=VELORA' }}"
                            alt="{{ $product->name }}"
                        >
                        <span class="badge">BEST SELLER</span>
                    </div>

                    <div class="product-info">
                        <div class="brand">
                            {{ $product->brand_name ?? 'VELORA BEAUTY' }}
                        </div>

                        <h3>{{ $product->name }}</h3>

                        <div class="price">
                            Rp {{ number_format($product->discount_price ?: $product->price, 0, ',', '.') }}
                        </div>

                        <a href="{{ route('products.show', $product->id) }}" class="detail-btn">
                            LIHAT PRODUK
                        </a>
                    </div>
                </article>
            @empty
                <div class="empty">
                    <h3>Belum Ada Produk Best Sellers</h3>
                    <p>Silakan tambahkan produk unggulan melalui halaman Admin.</p>
                </div>
            @endforelse
        </div>

        <div class="pagination">
            {{ $products->links() }}
        </div>
    </main>

    <footer class="footer">
        © {{ date('Y') }} VELORA Beauty & Care. All rights reserved.
    </footer>

</body>
</html>
