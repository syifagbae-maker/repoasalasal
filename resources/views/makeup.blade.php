
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Makeup Collection | VELORA</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #FFF5F9;
            color: #35252D;
        }

        header {
            background: #FFF9FC;
            padding: 22px 4%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid #F3D5E4;
        }

        .logo {
            color: #D41478;
            font-family: Georgia, serif;
            font-size: 36px;
            font-weight: bold;
            letter-spacing: 2px;
        }

        .logo small {
            display: block;
            font: bold 10px Arial;
            letter-spacing: 5px;
            text-align: center;
        }

        .search {
            width: 43%;
            padding: 15px 22px;
            border: 2px solid #EFA8CA;
            border-radius: 30px;
            background: #FFF9FC;
            font-size: 15px;
            outline: none;
        }

        .search:focus {
            border-color: #D41478;
        }

        .account {
            font-size: 14px;
            font-weight: bold;
        }

        nav {
            background: #FFFFFF;
            display: flex;
            justify-content: center;
            gap: 55px;
            padding: 22px;
            border-bottom: 1px solid #F3D5E4;
        }

        nav a {
            color: #35252D;
            text-decoration: none;
            font-weight: bold;
        }

        nav a.active,
        nav a:hover {
            color: #D41478;
            border-bottom: 3px solid #D41478;
            padding-bottom: 10px;
        }

        .container {
            padding: 35px 4%;
            background: #FFF5F9;
            min-height: 80vh;
        }

        .heading {
            background: linear-gradient(110deg, #F3B5D2, #FCE5F0);
            border-radius: 20px;
            padding: 45px;
            margin-bottom: 35px;
        }

        .heading p {
            color: #A52D68;
            letter-spacing: 3px;
            font-weight: bold;
            font-size: 12px;
        }

        .heading h1 {
            font-family: Georgia, serif;
            font-size: 38px;
            margin: 12px 0;
            color: #35252D;
        }

        .heading span {
            color: #765968;
        }

        .section-title {
            margin-bottom: 25px;
            font-size: 25px;
        }

        .products {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 22px;
        }

        .product {
            position: relative;
            background: #FFFFFF;
            border: 1px solid #F0D5E2;
            border-radius: 15px;
            padding: 12px;
            transition: .3s;
            overflow: hidden;
        }

        .product:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(180, 40, 105, .15);
        }

        .product-image {
            position: relative;
            width: 100%;
            height: 200px;
            background: #F3B5D2;
            overflow: hidden;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .category-badge {
            position: absolute;
            top: 10px;
            left: 10px;
            background: linear-gradient(90deg, #E83B91, #C90070);
            color: white;
            padding: 7px 13px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: bold;
        }

        .wishlist {
            position: absolute;
            top: 9px;
            right: 9px;
            width: 29px;
            height: 29px;
            border: none;
            border-radius: 50%;
            background: white;
            color: #D41478;
            font-size: 18px;
            cursor: pointer;
        }

        .product-info {
            padding: 12px 3px 3px;
        }

        .brand {
            color: #B94C7D;
            font-size: 10px;
            font-weight: bold;
            letter-spacing: 1px;
            margin-bottom: 7px;
        }

        .product h3 {
            font-size: 14px;
            color: #35252D;
            margin-bottom: 12px;
        }

        .product p {
            color: #C90070;
            font-size: 16px;
            font-weight: bold;
            margin: 15px 0;
        }

        .product button.buy {
            width: 100%;
            padding: 11px;
            background: linear-gradient(90deg, #E83B91, #C90070);
            color: white;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            font-size: 11px;
            font-weight: bold;
        }

        .product button.buy:hover {
            background: #B90065;
        }

        .product a.buy {
    display: block;
    width: 100%;
    padding: 11px;
    background: linear-gradient(90deg, #E83B91, #C90070);
    color: white !important;
    border: none;
    border-radius: 25px;
    cursor: pointer;
    font-size: 11px;
    font-weight: bold;
    text-align: center;
    text-decoration: none;
    box-sizing: border-box;
}

.product a.buy:hover {
    background: #B90065;
}

        .empty-message {
            display: none;
            text-align: center;
            padding: 30px;
            color: #A65A7D;
        }

        @media(max-width: 800px) {
            .products {
                grid-template-columns: repeat(2, 1fr);
            }

            nav {
                gap: 15px;
                flex-wrap: wrap;
            }

            .search {
                width: 35%;
            }
        }

        @media(max-width: 500px) {
            header {
                flex-wrap: wrap;
                gap: 15px;
            }

            .search {
                width: 100%;
            }

            .products {
                grid-template-columns: 1fr 1fr;
                gap: 12px;
            }

            .product-image {
                height: 150px;
            }

            .heading {
                padding: 25px;
            }

            .heading h1 {
                font-size: 28px;
            }
        }
    </style>
</head>

<body>

<header>
    <div class="logo">
        ✦ VELORA
        <small>BEAUTY & CARE</small>
    </div>

    <input
        class="search"
        type="text"
        id="productSearch"
        placeholder="Cari produk makeup..."
    >

    <div class="account">
        ♡ Wishlist &nbsp; 🛒 Keranjang
    </div>
</header>

<nav>
    <a href="/">Brands</a>
    <a href="{{ route('makeup') }}" class="active">Makeup</a>
    <a href="{{ route('skincare') }}">Skincare</a>
    <a href="/">Haircare</a>
    <a href="/">Bodycare</a>
    <a href="/">Best Sellers</a>
    <a href="/">Promo</a>
</nav>

<main class="container">

    <section class="heading">
        <p>EXPLORE YOUR BEAUTY</p>
        <h1>Makeup Collection</h1>
        <span>
            Temukan koleksi makeup favorit untuk
            menyempurnakan penampilanmu.
        </span>
    </section>

    <h2 class="section-title">All Makeup Products</h2>

    <section class="products" id="productList">

    @forelse($products as $product)

        <article class="product">

            <div class="product-image">

                @if($product->image)
                    <img
    src="{{ asset('storage/' . $product->image) }}"
    alt="{{ $product->name }}"
    onerror="this.onerror=null; this.src='https://placehold.co/400x400/F3B5D2/9C2861?text=VELORA';"
>
                @else
                    <img
                        src="https://placehold.co/400x400/f3b5d2/bb286c?text=VELORA"
                        alt="{{ $product->name }}"
                    >
                @endif

                <span class="category-badge">MAKEUP</span>

                <button class="wishlist" type="button">♡</button>

            </div>

            <div class="product-info">

                <div class="brand">
                    {{ $product->brand_name ?? 'VELORA BEAUTY' }}
                </div>

                <h3>{{ $product->name }}</h3>

                <p>
                    Rp{{ number_format(
                        $product->discount_price ?: $product->price,
                        0,
                        ',',
                        '.'
                    ) }}
                </p>

                <a
                    href="{{ route('products.show', $product->id) }}"
                    class="buy"
                    style="display:block;text-align:center;text-decoration:none;"
                >
                    LIHAT PRODUK
                </a>

            </div>

        </article>

    @empty

        <p>Belum ada produk Makeup.</p>

    @endforelse

</section>

    <div class="empty-message" id="emptyMessage">
        Produk makeup tidak ditemukan.
    </div>

</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('productSearch');
    const products = document.querySelectorAll('.product');
    const emptyMessage = document.getElementById('emptyMessage');

    searchInput.addEventListener('input', function () {
        const keyword = this.value.toLowerCase().trim();
        let found = 0;

        products.forEach(function (product) {
            const productName = product.querySelector('h3')
                .textContent.toLowerCase();

            const match = productName.includes(keyword);

            product.style.display = match ? '' : 'none';

            if (match) found++;
        });

        emptyMessage.style.display = found === 0 ? 'block' : 'none';
    });

    document.querySelectorAll('.wishlist').forEach(function (button) {
        button.addEventListener('click', function () {
            this.textContent = this.textContent === '♡' ? '♥' : '♡';
        });
    });
});
</script>

</body>
</html>
