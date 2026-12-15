
@extends('admin.layouts.velora')

@section('title', 'Kelola Best Seller | VELORA')
@section('page-heading', 'Kelola Best Seller')

@section('content')

<style>
.best-page { color:#291722; }

.best-hero {
    background:linear-gradient(115deg,#74143d,#a51d57,#d34e82);
    color:white;
    padding:27px;
    border-radius:16px;
    margin-bottom:22px;
}

.best-hero h2 {
    font-size:23px;
    font-weight:800;
    margin:8px 0;
}

.best-stats {
    display:grid;
    grid-template-columns:repeat(2,1fr);
    gap:15px;
    margin-bottom:22px;
}

.best-stat, .best-panel {
    background:white;
    border:1px solid #f0dce5;
    border-radius:14px;
    padding:20px;
    box-shadow:0 5px 20px rgba(94,35,59,.05);
}

.best-stat span {
    color:#806b79;
    font-size:12px;
    font-weight:700;
}

.best-stat strong {
    display:block;
    color:#8e1748;
    font-size:26px;
    margin-top:5px;
}

.best-toolbar {
    display:flex;
    gap:10px;
    flex-wrap:wrap;
    margin-bottom:18px;
}

.best-toolbar input,
.best-toolbar select {
    border:1px solid #ead5df;
    border-radius:9px;
    padding:10px;
    font-size:12px;
}

.best-btn {
    display:inline-flex;
    align-items:center;
    justify-content:center;
    gap:6px;
    padding:10px 13px;
    border:0;
    border-radius:8px;
    background:#8e1748;
    color:white;
    font-size:11px;
    font-weight:800;
    text-decoration:none;
    cursor:pointer;
}

.best-btn.remove {
    background:#fce4ec;
    color:#8e1748;
}

.best-table {
    width:100%;
    min-width:750px;
    border-collapse:collapse;
}

.best-table th {
    background:#fff2f6;
    padding:13px;
    font-size:10px;
    color:#805568;
    text-align:left;
}

.best-table td {
    padding:13px;
    border-bottom:1px solid #f2e6ec;
    font-size:11px;
    vertical-align:middle;
}

.best-product {
    display:flex;
    align-items:center;
    gap:10px;
}

.best-product img {
    width:50px;
    height:50px;
    object-fit:cover;
    border-radius:8px;
}

.best-product strong {
    display:block;
}

.best-badge {
    padding:5px 9px;
    border-radius:20px;
    background:#e7f7ed;
    color:#23834b;
    font-size:9px;
    font-weight:800;
}

.best-badge.off {
    background:#f1edf0;
    color:#806b79;
}

@media(max-width:650px) {
    .best-stats { grid-template-columns:1fr; }
}
</style>

<div class="best-page">

    <div class="best-hero">
        <small>VELORA PRODUCT MANAGEMENT</small>
        <h2>Kelola Produk Best Seller</h2>
        <p>
            Pilih produk yang ingin ditampilkan sebagai produk
            Best Seller di halaman customer.
        </p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="best-stats">

        <div class="best-stat">
            <span>Total Produk Best Seller</span>
            <strong>{{ number_format($featuredCount) }}</strong>
        </div>

        <div class="best-stat">
            <span>Best Seller Aktif</span>
            <strong>{{ number_format($activeFeaturedCount) }}</strong>
        </div>

    </div>

    <div class="best-panel">

        <form method="GET"
              action="{{ route('admin.best-sellers.index') }}"
              class="best-toolbar">

            <input
                type="search"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari nama produk, SKU, atau brand..."
                style="flex:1;min-width:200px;"
            >

            <select name="status">
                <option value="">Semua Produk</option>
                <option value="featured"
                    @selected(request('status') === 'featured')>
                    Best Seller
                </option>
                <option value="regular"
                    @selected(request('status') === 'regular')>
                    Produk Biasa
                </option>
            </select>

            <button class="best-btn" type="submit">
                <i class="bi bi-search"></i> Cari
            </button>

            <a href="{{ route('admin.best-sellers.index') }}"
               class="best-btn remove">
                Reset
            </a>

        </form>

        <div style="overflow-x:auto;">

            <table class="best-table">

                <thead>
                    <tr>
                        <th>PRODUK</th>
                        <th>BRAND / KATEGORI</th>
                        <th>HARGA</th>
                        <th>STATUS PRODUK</th>
                        <th>BEST SELLER</th>
                        <th>AKSI</th>
                    </tr>
                </thead>

                <tbody>

                @forelse($products as $product)

                    <tr>

                        <td>
                            <div class="best-product">

                                <img
                                    src="{{ $product->image
                                        ? asset('storage/'.$product->image)
                                        : 'https://placehold.co/100x100?text=VELORA' }}"
                                    alt="{{ $product->name }}"
                                >

                                <div>
                                    <strong>{{ $product->name }}</strong>
                                    <small>
                                        {{ $product->sku ?: 'Tanpa SKU' }}
                                    </small>
                                </div>

                            </div>
                        </td>

                        <td>
                            {{ $product->brand_name ?: '—' }}
                            <br>
                            <small>
                                {{ $product->category_name ?: 'Tanpa kategori' }}
                            </small>
                        </td>

                        <td>
                            Rp {{ number_format(
                                $product->discount_price ?: $product->price,
                                0, ',', '.'
                            ) }}
                        </td>

                        <td>
                            <span class="best-badge {{ $product->is_active ? '' : 'off' }}">
                                {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>

                        <td>
                            <span class="best-badge {{ $product->is_featured ? '' : 'off' }}">
                                {{ $product->is_featured ? 'Best Seller' : 'Produk Biasa' }}
                            </span>
                        </td>

                        <td>

                            <form
                                method="POST"
                                action="{{ route('admin.best-sellers.toggle', $product->id) }}"
                                onsubmit="return confirm('Yakin ingin mengubah status Best Seller produk ini?')"
                            >

                                @csrf
                                @method('PATCH')

                                <button type="submit"
                                        class="best-btn {{ $product->is_featured ? 'remove' : '' }}">

                                    <i class="bi bi-star-fill"></i>

                                    {{ $product->is_featured
                                        ? 'Hapus'
                                        : 'Jadikan Best Seller' }}

                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="6"
                            style="text-align:center;padding:35px;">
                            Belum ada produk ditemukan.
                        </td>
                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

        <div class="mt-3">
            {{ $products->links() }}
        </div>

    </div>

</div>

@endsection
