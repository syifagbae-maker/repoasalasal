
@extends('admin.layouts.velora')

@section('title', 'Flash Sale | VELORA')
@section('page-heading', 'Flash Sale')

@section('content')
<style>
    .flash-page {
        color: #291722;
        font-weight: 600;
    }

    .flash-page * {
        box-sizing: border-box;
    }

    .flash-page .back-button {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        padding: 11px 17px;
        background: #fff;
        border: 1px solid #f0d6e1;
        border-radius: 11px;
        color: #8e1748;
        font-size: 12px;
        font-weight: 800;
        text-decoration: none;
        margin-bottom: 22px;
        transition: .2s ease;
    }

    .flash-page .back-button:hover {
        background: #8e1748;
        color: #fff;
        transform: translateX(-3px);
    }

    .flash-page .hero {
        position: relative;
        overflow: hidden;
        padding: 29px 30px;
        border-radius: 18px;
        background: linear-gradient(115deg, #74143d, #a51d57, #d34e82);
        color: #fff;
        margin-bottom: 23px;
    }

    .flash-page .hero::after {
        content: '⚡';
        position: absolute;
        right: 35px;
        top: -25px;
        font-size: 125px;
        color: rgba(255,255,255,.13);
    }

    .flash-page .hero-content {
        position: relative;
        z-index: 1;
    }

    .flash-page .hero-kicker {
        font-size: 10px;
        letter-spacing: 2px;
        font-weight: 800;
        color: #fff;
        opacity: .85;
        margin-bottom: 9px;
    }

    .flash-page .hero h1 {
        color: #fff;
        font-size: 27px;
        font-weight: 800;
        margin: 0;
    }

    .flash-page .hero p {
        color: #fff;
        opacity: .9;
        font-size: 12px;
        font-weight: 600;
        margin: 8px 0 0;
    }

    .flash-page .flash-card {
        background: #fff;
        border: 1px solid #f0dce6;
        border-radius: 17px;
        padding: 25px;
        margin-bottom: 22px;
        box-shadow: 0 8px 28px rgba(94,35,59,.05);
    }

    .flash-page .section-heading {
        display: flex;
        align-items: center;
        gap: 13px;
        padding-bottom: 18px;
        margin-bottom: 22px;
        border-bottom: 1px solid #f5e8ee;
    }

    .flash-page .section-icon {
        width: 43px;
        height: 43px;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        background: #fff0f5;
        color: #971b50;
        border-radius: 12px;
        font-size: 19px;
    }

    .flash-page .section-heading h2 {
        font-size: 16px;
        font-weight: 800;
        color: #291722;
        margin: 0;
    }

    .flash-page .section-heading p {
        color: #88727d;
        font-size: 11px;
        font-weight: 600;
        margin: 4px 0 0;
    }

    .flash-page .stat-card {
        display: flex;
        align-items: center;
        gap: 17px;
        padding: 21px;
        background: linear-gradient(120deg,#fff,#fff1f6);
        border: 1px solid #f0dce6;
        border-radius: 15px;
        margin-bottom: 22px;
    }

    .flash-page .stat-icon {
        width: 49px;
        height: 49px;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        background: #f9dce8;
        color: #94164f;
        border-radius: 13px;
        font-size: 22px;
    }

    .flash-page .stat-label {
        color: #806875;
        font-size: 11px;
        font-weight: 700;
    }

    .flash-page .stat-value {
        color: #291722;
        font-size: 25px;
        font-weight: 800;
        margin-top: 3px;
    }

    .flash-page .promo-tabs {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
        margin-bottom: 25px;
    }

    .flash-page .promo-tab {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 11px 17px;
        border-radius: 10px;
        background: #fff0f5;
        color: #8e1748;
        text-decoration: none;
        font-size: 12px;
        font-weight: 800;
        transition: .2s ease;
    }

    .flash-page .promo-tab:hover {
        background: #f9dce8;
    }

    .flash-page .promo-tab.active {
        background: linear-gradient(110deg,#8e1748,#b52b68);
        color: #fff;
    }

    .flash-page .form-label {
        display: block;
        color: #392330;
        font-size: 12px;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .flash-page .required {
        color: #c12b62;
    }

    .flash-page .form-control,
    .flash-page .form-select {
        width: 100%;
        min-height: 45px;
        padding: 11px 13px;
        border: 1px solid #ecd8e2;
        border-radius: 10px;
        background: #fff;
        color: #291722;
        font-family: inherit;
        font-size: 12px;
        font-weight: 600;
        transition: .2s ease;
    }

    .flash-page textarea.form-control {
        min-height: 90px;
        resize: vertical;
    }

    .flash-page .form-control::placeholder {
        color: #b19ca6;
        font-weight: 500;
    }

    .flash-page .form-control:focus,
    .flash-page .form-select:focus {
        border-color: #a51d57;
        box-shadow: 0 0 0 3px rgba(165,29,87,.09);
        outline: none;
    }

    .flash-page .form-group {
        margin-bottom: 19px;
    }

    .flash-page .help-text {
        display: block;
        margin-top: 7px;
        color: #927d87;
        font-size: 10px;
        font-weight: 600;
    }

    .flash-page .flash-product {
        background: #fffafd;
        border: 1px solid #f0dce6;
        border-radius: 13px;
        padding: 17px;
        margin-bottom: 13px;
        transition: .2s ease;
    }

    .flash-page .flash-product:focus-within {
        border-color: #d58aa9;
        box-shadow: 0 4px 15px rgba(142,23,72,.05);
    }

    .flash-page .product-check {
        width: 17px;
        height: 17px;
        accent-color: #8e1748;
        cursor: pointer;
    }

    .flash-page .product-check-label {
        color: #38212c;
        font-size: 12px;
        font-weight: 800;
        cursor: pointer;
    }

    .flash-page .product-normal-price {
        display: block;
        color: #927d87;
        font-size: 10px;
        font-weight: 600;
        margin-top: 5px;
    }

    .flash-page .btn-main {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 12px 21px;
        background: linear-gradient(110deg,#8e1748,#b52b68);
        border: 0;
        border-radius: 10px;
        color: #fff !important;
        font-family: inherit;
        font-size: 12px;
        font-weight: 800;
        text-decoration: none;
        transition: .2s ease;
    }

    .flash-page .btn-main:hover {
        background: #681b3b;
        transform: translateY(-2px);
        box-shadow: 0 5px 14px rgba(142,23,72,.2);
    }

    .flash-page .btn-action {
        width: 34px;
        height: 34px;
        display: inline-grid;
        place-items: center;
        border: 0;
        border-radius: 9px;
        text-decoration: none;
        cursor: pointer;
        transition: .2s ease;
    }

    .flash-page .btn-action:hover {
        transform: translateY(-2px);
    }

    .flash-page .btn-view {
        background: #e8f2ff;
        color: #2465a8;
    }

    .flash-page .btn-toggle {
        background: #fff0d9;
        color: #98600b;
    }

    .flash-page .btn-delete {
        background: #ffe5e8;
        color: #bd2942;
    }

    .flash-page .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 11px;
        border-radius: 30px;
        background: #e4f7ec;
        color: #167344;
        font-size: 10px;
        font-weight: 800;
    }

    .flash-page .status-badge.off {
        background: #f1edf0;
        color: #786a72;
    }

    .flash-page .table-responsive {
        border: 1px solid #f2e2e9;
        border-radius: 12px;
        overflow-x: auto;
    }

    .flash-page .table {
        margin: 0;
        min-width: 700px;
        vertical-align: middle;
    }

    .flash-page .table thead th {
        background: #fff1f6;
        color: #54283c;
        font-size: 10px;
        font-weight: 800;
        padding: 15px;
        white-space: nowrap;
        border-bottom: 1px solid #f0dce6;
    }

    .flash-page .table tbody td {
        padding: 15px;
        color: #38212c;
        font-size: 12px;
        font-weight: 700;
        border-bottom: 1px solid #f4eaf0;
    }

    .flash-page .table tbody tr:last-child td {
        border-bottom: 0;
    }

    .flash-page .table tbody tr:hover {
        background: #fffafd;
    }

    .flash-page .event-name {
        color: #291722;
        font-weight: 800;
    }

    .flash-page .empty-state {
        text-align: center;
        padding: 35px 15px;
    }

    .flash-page .empty-state i {
        display: block;
        color: #d9a8bd;
        font-size: 35px;
        margin-bottom: 10px;
    }

    .flash-page .empty-state strong {
        font-size: 13px;
        font-weight: 800;
        color: #38212c;
    }

    .flash-page .empty-state p {
        font-size: 11px;
        color: #927d87;
        margin: 6px 0 0;
    }

    .flash-page .alert {
        border-radius: 11px;
        font-size: 12px;
        font-weight: 700;
    }

    @media(max-width: 600px) {
        .flash-page .hero {
            padding: 23px 20px;
        }

        .flash-page .hero h1 {
            font-size: 22px;
        }

        .flash-page .flash-card {
            padding: 18px;
        }

        .flash-page .form-footer {
            align-items: stretch !important;
        }

        .flash-page .form-footer .btn-main {
            width: 100%;
        }
    }
</style>

<div class="flash-page">

    {{-- TOMBOL KEMBALI --}}
    <a href="{{ route('admin.coupons.index') }}" class="back-button">
        <i class="bi bi-arrow-left"></i>
        Kembali ke Kupon & Voucher
    </a>

    {{-- HEADER --}}
    <div class="hero">
        <div class="hero-content">
            <div class="hero-kicker">VELORA PROMOTION CENTER</div>
            <h1>
                <i class="bi bi-lightning-charge-fill me-2"></i>
                Flash Sale
            </h1>
            <p>Buat promo kilat eksklusif untuk produk pilihan dan berikan penawaran spesial kepada pelanggan VELORA.</p>
        </div>
    </div>

    {{-- ALERT SUKSES --}}
    @if(session('success'))
        <div class="alert alert-success mb-4">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
        </div>
    @endif

    {{-- ALERT ERROR --}}
    @if($errors->any())
        <div class="alert alert-danger mb-4">
            <div class="fw-bold mb-2">
                <i class="bi bi-exclamation-circle-fill me-2"></i>
                Periksa kembali data yang kamu masukkan.
            </div>

            @foreach($errors->all() as $error)
                <div>• {{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- STATISTIK --}}
    <div class="stat-card">
        <div class="stat-icon">
            <i class="bi bi-lightning-charge-fill"></i>
        </div>

        <div>
            <div class="stat-label">Flash Sale Sedang Aktif</div>
            <div class="stat-value">{{ $activeCount }}</div>
        </div>
    </div>

    {{-- FORM FLASH SALE --}}
    <div class="flash-card">

        {{-- TAB PROMO --}}
        <div class="promo-tabs">
            <a class="promo-tab" href="{{ route('admin.coupons.index') }}">
                <i class="bi bi-ticket-perforated"></i>
                Kupon & Voucher
            </a>

            <a class="promo-tab active" href="{{ route('admin.flash-sales.index') }}">
                <i class="bi bi-lightning-charge-fill"></i>
                Flash Sale
            </a>
        </div>

        <div class="section-heading">
            <div class="section-icon">
                <i class="bi bi-plus-circle"></i>
            </div>

            <div>
                <h2>Buat Flash Sale Baru</h2>
                <p>Lengkapi informasi event dan pilih produk yang akan mendapatkan harga promo.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.flash-sales.store') }}">
            @csrf

            {{-- INFORMASI EVENT --}}
            <div class="form-group">
                <label class="form-label">
                    Nama Event <span class="required">*</span>
                </label>

                <input
                    class="form-control"
                    name="name"
                    required
                    value="{{ old('name') }}"
                    placeholder="Contoh: VELORA Midnight Sale"
                >
            </div>

            <div class="form-group">
                <label class="form-label">Deskripsi Event</label>

                <textarea
                    class="form-control"
                    name="description"
                    rows="3"
                    placeholder="Tuliskan informasi singkat mengenai promo ini..."
                >{{ old('description') }}</textarea>
            </div>

            <div class="form-group">
                <label class="form-label">Alamat Banner (Opsional)</label>

                <input
                    class="form-control"
                    name="banner"
                    value="{{ old('banner') }}"
                    placeholder="Contoh: images/banners/flash-sale.jpg"
                >

                <span class="help-text">
                    Masukkan lokasi banner sesuai format yang digunakan aplikasi.
                </span>
            </div>

            {{-- PERIODE EVENT --}}
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">
                            Mulai <span class="required">*</span>
                        </label>

                        <input
                            type="datetime-local"
                            class="form-control"
                            name="starts_at"
                            required
                            value="{{ old('starts_at') }}"
                        >
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">
                            Berakhir <span class="required">*</span>
                        </label>

                        <input
                            type="datetime-local"
                            class="form-control"
                            name="ends_at"
                            required
                            value="{{ old('ends_at') }}"
                        >
                    </div>
                </div>
            </div>

            {{-- PILIH PRODUK --}}
            <div class="section-heading mt-4">
                <div class="section-icon">
                    <i class="bi bi-bag-heart"></i>
                </div>

                <div>
                    <h2>Pilih Produk Promo</h2>
                    <p>Pilih produk dan masukkan harga serta batas stok khusus Flash Sale.</p>
                </div>
            </div>

            @forelse($products as $product)
                <div class="flash-product">

                    <div class="form-check mb-3">
                        <input
                            class="form-check-input product-check"
                            type="checkbox"
                            name="product_id[]"
                            value="{{ $product->id }}"
                            id="product{{ $product->id }}"
                            @checked(in_array((string)$product->id, array_map('strval', old('product_id', []))))
                        >

                        <label class="form-check-label product-check-label"
                               for="product{{ $product->id }}">
                            {{ $product->name }}

                            <span class="product-normal-price">
                                Harga normal:
                                Rp{{ number_format($product->price, 0, ',', '.') }}
                            </span>
                        </label>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label">Harga Flash Sale</label>

                            <input
                                type="number"
                                min="0.01"
                                step="0.01"
                                max="{{ $product->price }}"
                                class="form-control"
                                name="sale_price[{{ $product->id }}]"
                                value="{{ old('sale_price.'.$product->id) }}"
                                placeholder="Masukkan harga promo"
                            >
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Batas Stok Promo</label>

                            <input
                                type="number"
                                min="1"
                                class="form-control"
                                name="stock_limit[{{ $product->id }}]"
                                value="{{ old('stock_limit.'.$product->id) }}"
                                placeholder="Kosongkan jika tidak dibatasi"
                            >
                        </div>
                    </div>
                </div>
            @empty
                <div class="empty-state">
                    <i class="bi bi-box-seam"></i>
                    <strong>Belum ada produk aktif untuk dipilih.</strong>
                    <p>Tambahkan produk terlebih dahulu sebelum membuat Flash Sale.</p>
                </div>
            @endforelse

            {{-- SIMPAN --}}
            <div class="d-flex justify-content-end mt-4 form-footer">
                <button type="submit" class="btn-main">
                    <i class="bi bi-lightning-charge-fill"></i>
                    Buat Flash Sale
                </button>
            </div>
        </form>
    </div>

    {{-- DAFTAR EVENT --}}
    <div class="flash-card">

        <div class="section-heading">
            <div class="section-icon">
                <i class="bi bi-calendar2-week"></i>
            </div>

            <div>
                <h2>Daftar Event Flash Sale</h2>
                <p>Pantau dan kelola seluruh event promosi yang sudah dibuat.</p>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table">

                <thead>
                    <tr>
                        <th>NAMA EVENT</th>
                        <th>MULAI</th>
                        <th>BERAKHIR</th>
                        <th>STATUS</th>
                        <th class="text-center">AKSI</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($flashSales as $sale)
                        <tr>
                            <td>
                                <div class="event-name">
                                    {{ $sale->name }}
                                </div>
                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse($sale->starts_at)->format('d/m/Y H:i') }}
                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse($sale->ends_at)->format('d/m/Y H:i') }}
                            </td>

                            <td>
                                @if($sale->is_active)
                                    <span class="status-badge">
                                        <i class="bi bi-check-circle-fill"></i>
                                        Aktif
                                    </span>
                                @else
                                    <span class="status-badge off">
                                        <i class="bi bi-pause-circle-fill"></i>
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="d-flex justify-content-center gap-2">

                                    <a
                                        href="{{ route('admin.flash-sales.show', $sale->id) }}"
                                        class="btn-action btn-view"
                                        title="Lihat detail"
                                    >
                                        <i class="bi bi-eye-fill"></i>
                                    </a>

                                    <form
                                        method="POST"
                                        action="{{ route('admin.flash-sales.toggle', $sale->id) }}"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <button
                                            type="submit"
                                            class="btn-action btn-toggle"
                                            title="Ubah status"
                                        >
                                            <i class="bi bi-power"></i>
                                        </button>
                                    </form>

                                    <form
                                        method="POST"
                                        action="{{ route('admin.flash-sales.destroy', $sale->id) }}"
                                        onsubmit="return confirm('Yakin ingin menghapus event Flash Sale ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="btn-action btn-delete"
                                            title="Hapus event"
                                        >
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty-state">
                                    <i class="bi bi-lightning-charge"></i>
                                    <strong>Belum ada Flash Sale.</strong>
                                    <p>Buat event Flash Sale pertama untuk pelanggan VELORA.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        <div class="mt-3">
            {{ $flashSales->links() }}
        </div>
    </div>

</div>
@endsection
