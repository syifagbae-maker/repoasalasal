
@extends('admin.layouts.velora')

@section('title', 'Kupon & Voucher | VELORA')
@section('page-heading', 'Kupon & Voucher')

@section('content')
<style>
    .promo-page {
        color: #291722;
        font-weight: 600;
    }

    .promo-page * {
        box-sizing: border-box;
    }

    .promo-page .hero {
        position: relative;
        overflow: hidden;
        padding: 29px 30px;
        border-radius: 18px;
        background: linear-gradient(115deg, #74143d, #a51d57, #d34e82);
        color: white;
        margin-bottom: 23px;
    }

    .promo-page .hero::after {
        content: '✦';
        position: absolute;
        right: 35px;
        top: -35px;
        font-size: 135px;
        color: rgba(255,255,255,.13);
    }

    .promo-page .hero-content {
        position: relative;
        z-index: 1;
    }

    .promo-page .hero-kicker {
        font-size: 10px;
        letter-spacing: 2px;
        font-weight: 800;
        color: white;
        opacity: .85;
        margin-bottom: 9px;
    }

    .promo-page .hero h1 {
        color: white;
        font-size: 27px;
        font-weight: 800;
        margin: 0;
    }

    .promo-page .hero p {
        color: white;
        opacity: .9;
        font-size: 12px;
        font-weight: 600;
        margin: 8px 0 0;
    }

    .promo-page .promo-card {
        background: white;
        border: 1px solid #f0dce6;
        border-radius: 17px;
        padding: 25px;
        margin-bottom: 22px;
        box-shadow: 0 8px 28px rgba(94,35,59,.05);
    }

    .promo-page .stat-grid {
        display: grid;
        grid-template-columns: repeat(2,minmax(0,1fr));
        gap: 17px;
        margin-bottom: 23px;
    }

    .promo-page .stat-card {
        display: flex;
        align-items: center;
        gap: 17px;
        padding: 21px;
        border: 1px solid #f0dce6;
        border-radius: 15px;
        background: linear-gradient(120deg,#fff,#fff1f6);
    }

    .promo-page .stat-icon {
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

    .promo-page .stat-label {
        color: #806875;
        font-size: 11px;
        font-weight: 700;
    }

    .promo-page .stat-value {
        color: #291722;
        font-size: 25px;
        font-weight: 800;
        margin-top: 3px;
    }

    .promo-page .section-heading {
        display: flex;
        align-items: center;
        gap: 13px;
        padding-bottom: 18px;
        margin-bottom: 22px;
        border-bottom: 1px solid #f5e8ee;
    }

    .promo-page .section-icon {
        width: 43px;
        height: 43px;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        background: #fff0f5;
        color: #971b50;
        border-radius: 12px;
        font-size: 19px;
    }

    .promo-page .section-heading h2 {
        font-size: 16px;
        font-weight: 800;
        color: #291722;
        margin: 0;
    }

    .promo-page .section-heading p {
        color: #88727d;
        font-size: 11px;
        font-weight: 600;
        margin: 4px 0 0;
    }

    .promo-page .promo-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 12px 18px;
        background: linear-gradient(110deg,#8e1748,#b52b68);
        color: white !important;
        border: 0;
        border-radius: 10px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 800;
        transition: .2s ease;
    }

    .promo-page .promo-button:hover {
        background: #681b3b;
        transform: translateY(-2px);
        box-shadow: 0 5px 14px rgba(142,23,72,.2);
    }

    .promo-page .promo-tabs {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
        margin-bottom: 24px;
    }

    .promo-page .promo-tab {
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

    .promo-page .promo-tab:hover {
        background: #f9dce8;
    }

    .promo-page .promo-tab.active {
        background: linear-gradient(110deg,#8e1748,#b52b68);
        color: white;
    }

    .promo-page .form-control,
    .promo-page .form-select {
        min-height: 44px;
        border: 1px solid #ecd8e2;
        border-radius: 10px;
        color: #291722;
        font-size: 12px;
        font-weight: 600;
    }

    .promo-page .form-control:focus,
    .promo-page .form-select:focus {
        border-color: #a51d57;
        box-shadow: 0 0 0 3px rgba(165,29,87,.09);
    }

    .promo-page .table-responsive {
        border: 1px solid #f2e2e9;
        border-radius: 12px;
        overflow-x: auto;
    }

    .promo-page .table {
        min-width: 750px;
        margin: 0;
        vertical-align: middle;
    }

    .promo-page .table thead th {
        background: #fff1f6;
        color: #54283c;
        font-size: 10px;
        font-weight: 800;
        padding: 15px;
        white-space: nowrap;
        border-bottom: 1px solid #f0dce6;
    }

    .promo-page .table tbody td {
        color: #38212c;
        font-size: 12px;
        font-weight: 700;
        padding: 15px;
        border-bottom: 1px solid #f4eaf0;
    }

    .promo-page .table tbody tr:last-child td {
        border-bottom: 0;
    }

    .promo-page .table tbody tr:hover {
        background: #fffafd;
    }

    .promo-page .coupon-code {
        color: #8e1748;
        font-weight: 800;
        letter-spacing: .4px;
    }

    .promo-page .coupon-description {
        color: #927d87;
        font-size: 10px;
        font-weight: 600;
        margin-top: 5px;
    }

    .promo-page .status-badge {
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

    .promo-page .status-badge.off {
        background: #f1edf0;
        color: #786a72;
    }

    .promo-page .action-button {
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

    .promo-page .action-button:hover {
        transform: translateY(-2px);
    }

    .promo-page .edit-button {
        background: #fff0d9;
        color: #98600b;
    }

    .promo-page .toggle-button {
        background: #e8f2ff;
        color: #2465a8;
    }

    .promo-page .delete-button {
        background: #ffe5e8;
        color: #bd2942;
    }

    .promo-page .empty-state {
        text-align: center;
        padding: 38px 15px;
    }

    .promo-page .empty-state i {
        display: block;
        color: #d9a8bd;
        font-size: 37px;
        margin-bottom: 11px;
    }

    .promo-page .empty-state strong {
        color: #38212c;
        font-size: 13px;
        font-weight: 800;
    }

    .promo-page .empty-state p {
        color: #927d87;
        font-size: 11px;
        margin: 6px 0 0;
    }

    .promo-page .alert {
        border-radius: 11px;
        font-size: 12px;
        font-weight: 700;
    }

    @media(max-width:650px) {
        .promo-page .stat-grid {
            grid-template-columns: 1fr;
        }

        .promo-page .hero {
            padding: 23px 20px;
        }

        .promo-page .hero h1 {
            font-size: 22px;
        }

        .promo-page .promo-card {
            padding: 18px;
        }
    }
</style>

<div class="promo-page">

    {{-- HEADER --}}
    <div class="hero">
        <div class="hero-content">
            <div class="hero-kicker">VELORA PROMOTION CENTER</div>

            <h1>
                <i class="bi bi-ticket-perforated-fill me-2"></i>
                Kupon & Voucher
            </h1>

            <p>Kelola seluruh promosi, kode voucher, dan penawaran diskon VELORA.</p>
        </div>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success mb-4">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
        </div>
    @endif

    {{-- STATISTIK --}}
    <div class="stat-grid">

        <div class="stat-card">
            <div class="stat-icon">
                <i class="bi bi-ticket-perforated"></i>
            </div>

            <div>
                <div class="stat-label">Total Kupon</div>
                <div class="stat-value">{{ $totalCoupons }}</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">
                <i class="bi bi-check-circle"></i>
            </div>

            <div>
                <div class="stat-label">Kupon Aktif</div>
                <div class="stat-value">{{ $activeCoupons }}</div>
            </div>
        </div>

    </div>

    {{-- DAFTAR PROMOSI --}}
    <div class="promo-card">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

            <div class="section-heading mb-0 pb-0 border-0">
                <div class="section-icon">
                    <i class="bi bi-tags-fill"></i>
                </div>

                <div>
                    <h2>Kelola Promosi</h2>
                    <p>Atur kupon dan event promo toko.</p>
                </div>
            </div>

            <a href="{{ route('admin.coupons.create') }}" class="promo-button">
                <i class="bi bi-plus-lg"></i>
                Tambah Kupon
            </a>

        </div>

        {{-- TAB NAVIGASI --}}
        <div class="promo-tabs">

            <a class="promo-tab active" href="{{ route('admin.coupons.index') }}">
                <i class="bi bi-ticket-perforated"></i>
                Kupon & Voucher
            </a>

            <a class="promo-tab" href="{{ route('admin.flash-sales.index') }}">
                <i class="bi bi-lightning-charge-fill"></i>
                Flash Sale
            </a>

        </div>

        {{-- FILTER --}}
        <form method="GET" class="row g-2 mb-4">

            <div class="col-md-6">
                <input
                    class="form-control"
                    name="search"
                    placeholder="Cari kode kupon..."
                    value="{{ request('search') }}"
                >
            </div>

            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">Semua status</option>

                    <option value="active"
                        @selected(request('status') === 'active')>
                        Aktif
                    </option>

                    <option value="inactive"
                        @selected(request('status') === 'inactive')>
                        Nonaktif
                    </option>
                </select>
            </div>

            <div class="col-md-3 d-flex gap-2">

                <button type="submit" class="promo-button">
                    <i class="bi bi-search"></i>
                    Cari
                </button>

                <a href="{{ route('admin.coupons.index') }}"
                   class="btn btn-light fw-bold">
                    Reset
                </a>

            </div>
        </form>

        {{-- TABEL KUPON --}}
        <div class="table-responsive">
            <table class="table">

                <thead>
                    <tr>
                        <th>KODE</th>
                        <th>DISKON</th>
                        <th>MINIMUM BELANJA</th>
                        <th>PEMAKAIAN</th>
                        <th>STATUS</th>
                        <th class="text-center">AKSI</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($coupons as $coupon)
                        <tr>

                            <td>
                                <div class="coupon-code">
                                    {{ $coupon->code }}
                                </div>

                                @if($coupon->description)
                                    <div class="coupon-description">
                                        {{ $coupon->description }}
                                    </div>
                                @endif
                            </td>

                            <td>
                                @if($coupon->discount_type === 'percentage')
                                    {{ number_format($coupon->discount_value, 0) }}%
                                @else
                                    Rp{{ number_format($coupon->discount_value, 0, ',', '.') }}
                                @endif
                            </td>

                            <td>
                                Rp{{ number_format($coupon->minimum_purchase ?? 0, 0, ',', '.') }}
                            </td>

                            <td>
                                {{ $coupon->usage_count }} /
                                {{ $coupon->usage_limit ?? '∞' }}
                            </td>

                            <td>
                                @if($coupon->is_active)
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
                                        class="action-button edit-button"
                                        href="{{ route('admin.coupons.edit', $coupon->id) }}"
                                        title="Edit kupon"
                                    >
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <form
                                        method="POST"
                                        action="{{ route('admin.coupons.toggle', $coupon->id) }}"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <button
                                            type="submit"
                                            class="action-button toggle-button"
                                            title="Ubah status"
                                        >
                                            <i class="bi bi-power"></i>
                                        </button>
                                    </form>

                                    <form
                                        method="POST"
                                        action="{{ route('admin.coupons.destroy', $coupon->id) }}"
                                        onsubmit="return confirm('Hapus kupon ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="action-button delete-button"
                                            title="Hapus kupon"
                                        >
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="empty-state">
                                    <i class="bi bi-ticket-perforated"></i>
                                    <strong>Belum ada kupon.</strong>
                                    <p>Buat kupon pertama untuk pelanggan VELORA.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        {{-- PAGINATION --}}
        <div class="mt-3">
            {{ $coupons->links() }}
        </div>

    </div>
</div>
@endsection
