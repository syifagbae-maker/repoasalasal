
@extends('admin.layouts.velora')

@section('title', 'Detail Flash Sale | VELORA')
@section('page-heading', 'Detail Flash Sale')

@section('content')
<style>
    .sale-detail {
        color: #291722;
        font-weight: 600;
    }

    .sale-detail * {
        box-sizing: border-box;
    }

    .sale-detail .back-button {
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

    .sale-detail .back-button:hover {
        background: #8e1748;
        color: #fff;
        transform: translateX(-3px);
    }

    .sale-detail .hero {
        position: relative;
        overflow: hidden;
        padding: 29px 30px;
        border-radius: 18px;
        background: linear-gradient(115deg, #74143d, #a51d57, #d34e82);
        color: #fff;
        margin-bottom: 23px;
    }

    .sale-detail .hero::after {
        content: '⚡';
        position: absolute;
        right: 35px;
        top: -25px;
        font-size: 125px;
        opacity: .13;
    }

    .sale-detail .hero-content {
        position: relative;
        z-index: 1;
    }

    .sale-detail .hero-kicker {
        font-size: 10px;
        letter-spacing: 2px;
        font-weight: 800;
        color: #fff;
        opacity: .8;
        margin-bottom: 10px;
    }

    .sale-detail .hero h1 {
        font-size: 27px;
        font-weight: 800;
        color: #fff;
        margin: 0;
        overflow-wrap: anywhere;
    }

    .sale-detail .hero p {
        font-size: 12px;
        font-weight: 600;
        color: #fff;
        margin: 9px 0 0;
        opacity: .9;
    }

    .sale-detail .detail-card {
        background: #fff;
        border: 1px solid #f0dce6;
        border-radius: 17px;
        padding: 25px;
        margin-bottom: 22px;
        box-shadow: 0 8px 28px rgba(94, 35, 59, .05);
    }

    .sale-detail .section-heading {
        display: flex;
        align-items: center;
        gap: 13px;
        padding-bottom: 17px;
        margin-bottom: 22px;
        border-bottom: 1px solid #f5e8ee;
    }

    .sale-detail .section-icon {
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

    .sale-detail .section-heading h2 {
        font-size: 16px;
        font-weight: 800;
        color: #291722;
        margin: 0;
    }

    .sale-detail .section-heading p {
        font-size: 11px;
        color: #88727d;
        font-weight: 600;
        margin: 4px 0 0;
    }

    .sale-detail .info-box {
        height: 100%;
        padding: 17px;
        border: 1px solid #f2e2e9;
        background: #fffafd;
        border-radius: 12px;
    }

    .sale-detail .info-label {
        font-size: 10px;
        color: #927d87;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .5px;
        margin-bottom: 8px;
    }

    .sale-detail .info-value {
        color: #291722;
        font-size: 13px;
        font-weight: 800;
        overflow-wrap: anywhere;
    }

    .sale-detail .description {
        background: #fff5f8;
        border-left: 4px solid #a51d57;
        border-radius: 9px;
        padding: 16px;
        color: #503541;
        font-size: 12px;
        font-weight: 600;
        line-height: 1.8;
        margin-bottom: 22px;
    }

    .sale-detail .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 13px;
        border-radius: 30px;
        font-size: 10px;
        font-weight: 800;
        background: #e4f7ec;
        color: #167344;
    }

    .sale-detail .status-badge.inactive {
        background: #f1edf0;
        color: #786a72;
    }

    .sale-detail .table-responsive {
        border: 1px solid #f2e2e9;
        border-radius: 12px;
        overflow-x: auto;
    }

    .sale-detail .table {
        margin: 0;
        min-width: 650px;
        vertical-align: middle;
    }

    .sale-detail .table thead th {
        background: #fff1f6;
        color: #54283c;
        font-size: 10px;
        font-weight: 800;
        padding: 16px;
        white-space: nowrap;
        border-bottom: 1px solid #f0dce6;
    }

    .sale-detail .table tbody td {
        color: #38212c;
        font-size: 12px;
        font-weight: 700;
        padding: 16px;
        border-bottom: 1px solid #f4eaf0;
    }

    .sale-detail .table tbody tr:last-child td {
        border-bottom: 0;
    }

    .sale-detail .table tbody tr:hover {
        background: #fffafd;
    }

    .sale-detail .product-name {
        font-weight: 800;
        color: #291722;
    }

    .sale-detail .normal-price {
        color: #88727d;
        text-decoration: line-through;
        font-size: 11px;
    }

    .sale-detail .sale-price {
        color: #a51d57;
        font-size: 13px;
        font-weight: 800;
    }

    .sale-detail .empty-state {
        text-align: center;
        padding: 40px 15px;
    }

    .sale-detail .empty-state i {
        display: block;
        color: #d9a8bd;
        font-size: 37px;
        margin-bottom: 12px;
    }

    .sale-detail .empty-state strong {
        color: #38212c;
        font-size: 13px;
        font-weight: 800;
    }

    .sale-detail .empty-state p {
        color: #927d87;
        font-size: 11px;
        margin: 6px 0 0;
    }

    @media(max-width: 600px) {
        .sale-detail .hero {
            padding: 23px 20px;
        }

        .sale-detail .hero h1 {
            font-size: 22px;
        }

        .sale-detail .detail-card {
            padding: 18px;
        }
    }
</style>

<div class="sale-detail">

    {{-- TOMBOL KEMBALI --}}
    <a href="{{ route('admin.flash-sales.index') }}" class="back-button">
        <i class="bi bi-arrow-left"></i>
        Kembali ke Flash Sale
    </a>

    {{-- HEADER --}}
    <div class="hero">
        <div class="hero-content">
            <div class="hero-kicker">VELORA PROMOTION CENTER</div>

            <h1>
                <i class="bi bi-lightning-charge-fill me-2"></i>
                {{ $sale->name }}
            </h1>

            <p>Informasi lengkap event Flash Sale VELORA.</p>
        </div>
    </div>

    {{-- INFORMASI EVENT --}}
    <div class="detail-card">

        <div class="section-heading">
            <div class="section-icon">
                <i class="bi bi-calendar-event"></i>
            </div>

            <div>
                <h2>Informasi Event</h2>
                <p>Detail periode dan status promosi.</p>
            </div>
        </div>

        <div class="description">
            <div class="fw-bold mb-1">
                <i class="bi bi-info-circle me-1"></i>
                Deskripsi Event
            </div>

            {{ $sale->description ?: 'Tidak ada deskripsi untuk event ini.' }}
        </div>

        <div class="row g-3">

            <div class="col-md-6">
                <div class="info-box">
                    <div class="info-label">
                        <i class="bi bi-calendar-check me-1"></i>
                        Mulai Flash Sale
                    </div>

                    <div class="info-value">
                        {{ \Carbon\Carbon::parse($sale->starts_at)->format('d/m/Y H:i') }}
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="info-box">
                    <div class="info-label">
                        <i class="bi bi-calendar-x me-1"></i>
                        Berakhir Flash Sale
                    </div>

                    <div class="info-value">
                        {{ \Carbon\Carbon::parse($sale->ends_at)->format('d/m/Y H:i') }}
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="info-box">
                    <div class="info-label">
                        <i class="bi bi-toggle-on me-1"></i>
                        Status Event
                    </div>

                    <div>
                        @if($sale->is_active)
                            <span class="status-badge">
                                <i class="bi bi-check-circle-fill"></i>
                                Aktif
                            </span>
                        @else
                            <span class="status-badge inactive">
                                <i class="bi bi-pause-circle-fill"></i>
                                Nonaktif
                            </span>
                        @endif
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- PRODUK FLASH SALE --}}
    <div class="detail-card">

        <div class="section-heading">
            <div class="section-icon">
                <i class="bi bi-bag-heart"></i>
            </div>

            <div>
                <h2>Produk dalam Flash Sale</h2>
                <p>Daftar produk dan harga spesial selama event berlangsung.</p>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table">

                <thead>
                    <tr>
                        <th>PRODUK</th>
                        <th>HARGA NORMAL</th>
                        <th>HARGA PROMO</th>
                        <th>STOK PROMO</th>
                        <th>TERJUAL</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($items as $item)
                        <tr>
                            <td>
                                <div class="product-name">
                                    {{ $item->name }}
                                </div>
                            </td>

                            <td>
                                <span class="normal-price">
                                    Rp{{ number_format($item->price, 0, ',', '.') }}
                                </span>
                            </td>

                            <td>
                                <span class="sale-price">
                                    Rp{{ number_format($item->sale_price, 0, ',', '.') }}
                                </span>
                            </td>

                            <td>
                                {{ $item->stock_limit ?? 'Tidak dibatasi' }}
                            </td>

                            <td>
                                <span class="badge rounded-pill"
                                      style="background:#fff0f5;color:#8e1748;padding:8px 11px">
                                    {{ $item->sold_count }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty-state">
                                    <i class="bi bi-bag-x"></i>
                                    <strong>Belum ada produk Flash Sale</strong>
                                    <p>Produk untuk event ini belum ditambahkan.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>

    {{-- TOMBOL BAWAH --}}
    <div class="d-flex justify-content-end mb-4">
        <a href="{{ route('admin.flash-sales.index') }}" class="back-button mb-0">
            <i class="bi bi-arrow-left"></i>
            Kembali ke Daftar Flash Sale
        </a>
    </div>

</div>
@endsection
