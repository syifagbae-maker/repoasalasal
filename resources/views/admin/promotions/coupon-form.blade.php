
@extends('admin.layouts.velora')

@section('title', $coupon ? 'Edit Kupon | VELORA' : 'Tambah Kupon | VELORA')
@section('page-heading', 'Kupon & Voucher')

@section('content')
<style>
    .coupon-page {
        color: #291722;
        font-weight: 600;
    }

    .coupon-page * {
        box-sizing: border-box;
    }

    .coupon-page .back-button {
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
        box-shadow: 0 4px 14px rgba(142, 23, 72, .04);
        transition: .2s ease;
    }

    .coupon-page .back-button:hover {
        background: #8e1748;
        color: #fff;
        transform: translateX(-3px);
    }

    .coupon-page .hero {
        position: relative;
        overflow: hidden;
        padding: 27px 30px;
        border-radius: 18px;
        background: linear-gradient(115deg, #74143d, #a51d57, #d34e82);
        color: #fff;
        margin-bottom: 23px;
    }

    .coupon-page .hero::after {
        content: '✦';
        position: absolute;
        right: 35px;
        top: -35px;
        font-size: 135px;
        color: rgba(255,255,255,.12);
    }

    .coupon-page .hero-content {
        position: relative;
        z-index: 1;
    }

    .coupon-page .hero-kicker {
        font-size: 10px;
        letter-spacing: 2px;
        font-weight: 800;
        opacity: .8;
        margin-bottom: 9px;
    }

    .coupon-page .hero h1 {
        font-size: 25px;
        line-height: 1.35;
        font-weight: 800;
        margin: 0;
        color: #fff;
    }

    .coupon-page .hero p {
        font-size: 12px;
        font-weight: 600;
        color: #fff;
        opacity: .9;
        margin: 8px 0 0;
    }

    .coupon-page .form-card {
        background: #fff;
        border: 1px solid #f0dce6;
        border-radius: 18px;
        padding: 27px;
        margin-bottom: 22px;
        box-shadow: 0 8px 28px rgba(94, 35, 59, .05);
    }

    .coupon-page .section-heading {
        display: flex;
        align-items: center;
        gap: 13px;
        padding-bottom: 17px;
        margin-bottom: 22px;
        border-bottom: 1px solid #f5e8ee;
    }

    .coupon-page .section-icon {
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

    .coupon-page .section-heading h2 {
        font-size: 15px;
        font-weight: 800;
        color: #291722;
        margin: 0;
    }

    .coupon-page .section-heading p {
        font-size: 11px;
        color: #88727d;
        font-weight: 600;
        margin: 4px 0 0;
    }

    .coupon-page .form-label {
        display: block;
        color: #392330;
        font-size: 12px;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .coupon-page .required {
        color: #c12b62;
    }

    .coupon-page .form-control,
    .coupon-page .form-select {
        width: 100%;
        min-height: 45px;
        border: 1px solid #ecd8e2;
        border-radius: 10px;
        padding: 11px 13px;
        background-color: #fff;
        color: #291722;
        font-family: inherit;
        font-size: 12px;
        font-weight: 600;
        transition: .2s ease;
    }

    .coupon-page textarea.form-control {
        min-height: 100px;
        resize: vertical;
    }

    .coupon-page .form-control::placeholder {
        color: #b19ca6;
        font-weight: 500;
    }

    .coupon-page .form-control:focus,
    .coupon-page .form-select:focus {
        border-color: #a51d57;
        box-shadow: 0 0 0 3px rgba(165, 29, 87, .09);
        outline: none;
    }

    .coupon-page .form-group {
        margin-bottom: 19px;
    }

    .coupon-page .help-text {
        display: block;
        margin-top: 7px;
        color: #927d87;
        font-size: 10px;
        font-weight: 600;
    }

    .coupon-page .alert {
        border-radius: 11px;
        font-size: 12px;
        font-weight: 700;
    }

    .coupon-page .form-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        padding-top: 20px;
        border-top: 1px solid #f3e6ec;
        margin-top: 5px;
    }

    .coupon-page .footer-note {
        font-size: 11px;
        color: #88727d;
        font-weight: 600;
    }

    .coupon-page .button-group {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .coupon-page .btn-save {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        padding: 12px 21px;
        background: linear-gradient(110deg, #8e1748, #b52b68);
        border: 0;
        border-radius: 10px;
        color: #fff;
        font-family: inherit;
        font-size: 12px;
        font-weight: 800;
        text-decoration: none;
        transition: .2s ease;
    }

    .coupon-page .btn-save:hover {
        background: #681b3b;
        transform: translateY(-2px);
        color: #fff;
        box-shadow: 0 5px 14px rgba(142, 23, 72, .2);
    }

    .coupon-page .btn-cancel {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        padding: 12px 19px;
        border: 1px solid #ecd8e2;
        border-radius: 10px;
        background: #fff;
        color: #806875;
        font-size: 12px;
        font-weight: 800;
        text-decoration: none;
        transition: .2s ease;
    }

    .coupon-page .btn-cancel:hover {
        background: #fff0f5;
        color: #8e1748;
    }

    @media(max-width: 600px) {
        .coupon-page .hero {
            padding: 23px 20px;
        }

        .coupon-page .hero h1 {
            font-size: 21px;
        }

        .coupon-page .form-card {
            padding: 19px;
        }

        .coupon-page .form-footer {
            align-items: stretch;
        }

        .coupon-page .button-group {
            width: 100%;
        }

        .coupon-page .button-group a,
        .coupon-page .button-group button {
            flex: 1;
        }

        .coupon-page .footer-note {
            width: 100%;
        }
    }
</style>

<div class="coupon-page">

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
                <i class="bi bi-ticket-perforated-fill me-2"></i>
                {{ $coupon ? 'Edit Kupon' : 'Buat Kupon Baru' }}
            </h1>

            <p>
                {{ $coupon
                    ? 'Perbarui informasi dan ketentuan kupon promosi VELORA.'
                    : 'Buat penawaran menarik dan berikan pengalaman belanja spesial kepada pelanggan.' }}
            </p>
        </div>
    </div>

    {{-- ERROR VALIDASI --}}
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

    <form method="POST"
          action="{{ $coupon ? route('admin.coupons.update', $coupon->id) : route('admin.coupons.store') }}">

        @csrf

        @if($coupon)
            @method('PUT')
        @endif

        {{-- INFORMASI KUPON --}}
        <div class="form-card">

            <div class="section-heading">
                <div class="section-icon">
                    <i class="bi bi-ticket-perforated"></i>
                </div>
                <div>
                    <h2>Informasi Kupon</h2>
                    <p>Masukkan identitas dan deskripsi voucher.</p>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">
                            Kode Kupon <span class="required">*</span>
                        </label>

                        <input
                            type="text"
                            class="form-control text-uppercase"
                            name="code"
                            required
                            value="{{ old('code', $coupon->code ?? '') }}"
                            placeholder="Contoh: VELORA20"
                        >

                        <span class="help-text">
                            Gunakan kode yang mudah diingat pelanggan.
                        </span>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">Deskripsi</label>

                        <input
                            type="text"
                            class="form-control"
                            name="description"
                            value="{{ old('description', $coupon->description ?? '') }}"
                            placeholder="Contoh: Diskon spesial pelanggan VELORA"
                        >
                    </div>
                </div>
            </div>
        </div>

        {{-- PENGATURAN DISKON --}}
        <div class="form-card">

            <div class="section-heading">
                <div class="section-icon">
                    <i class="bi bi-percent"></i>
                </div>
                <div>
                    <h2>Pengaturan Diskon</h2>
                    <p>Tentukan besaran potongan dan syarat penggunaan.</p>
                </div>
            </div>

            <div class="row">

                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">
                            Jenis Diskon <span class="required">*</span>
                        </label>

                        <select class="form-select" name="discount_type" required>
                            <option value="percentage"
                                @selected(old('discount_type', $coupon->discount_type ?? 'percentage') === 'percentage')>
                                Persentase (%)
                            </option>

                            <option value="fixed"
                                @selected(old('discount_type', $coupon->discount_type ?? '') === 'fixed')>
                                Nominal (Rp)
                            </option>
                        </select>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">
                            Nilai Diskon <span class="required">*</span>
                        </label>

                        <input
                            type="number"
                            min="0.01"
                            step="0.01"
                            class="form-control"
                            name="discount_value"
                            required
                            value="{{ old('discount_value', $coupon->discount_value ?? '') }}"
                            placeholder="Masukkan nilai diskon"
                        >
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">Minimum Belanja (Rp)</label>

                        <input
                            type="number"
                            min="0"
                            step="0.01"
                            class="form-control"
                            name="minimum_purchase"
                            value="{{ old('minimum_purchase', $coupon->minimum_purchase ?? 0) }}"
                            placeholder="0"
                        >
                        <span class="help-text">
                            Minimal transaksi untuk menggunakan kupon.
                        </span>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">Maksimum Diskon (Rp)</label>

                        <input
                            type="number"
                            min="0"
                            step="0.01"
                            class="form-control"
                            name="maximum_discount"
                            value="{{ old('maximum_discount', $coupon->maximum_discount ?? '') }}"
                            placeholder="Kosongkan jika tidak dibatasi"
                        >
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">Batas Penggunaan</label>

                        <input
                            type="number"
                            min="1"
                            class="form-control"
                            name="usage_limit"
                            value="{{ old('usage_limit', $coupon->usage_limit ?? '') }}"
                            placeholder="Kosongkan jika tidak dibatasi"
                        >
                        <span class="help-text">
                            Jumlah maksimal kupon dapat digunakan.
                        </span>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">Status Kupon</label>

                        <select class="form-select" name="is_active">
                            <option value="1"
                                @selected((string)old('is_active', $coupon->is_active ?? 1) === '1')>
                                Aktif
                            </option>

                            <option value="0"
                                @selected((string)old('is_active', $coupon->is_active ?? 1) === '0')>
                                Nonaktif
                            </option>
                        </select>
                    </div>
                </div>

            </div>
        </div>

        {{-- PERIODE KUPON --}}
        <div class="form-card">

            <div class="section-heading">
                <div class="section-icon">
                    <i class="bi bi-calendar-event"></i>
                </div>
                <div>
                    <h2>Masa Berlaku Kupon</h2>
                    <p>Atur periode promosi mulai dan berakhir.</p>
                </div>
            </div>

            <div class="row">

                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">Mulai Berlaku</label>

                        <input
                            type="datetime-local"
                            class="form-control"
                            name="start_date"
                            value="{{ old('start_date', isset($coupon->start_date) && $coupon->start_date ? \Carbon\Carbon::parse($coupon->start_date)->format('Y-m-d\TH:i') : '') }}"
                        >
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">Berakhir</label>

                        <input
                            type="datetime-local"
                            class="form-control"
                            name="end_date"
                            value="{{ old('end_date', isset($coupon->end_date) && $coupon->end_date ? \Carbon\Carbon::parse($coupon->end_date)->format('Y-m-d\TH:i') : '') }}"
                        >
                    </div>
                </div>

            </div>
        </div>

        {{-- TOMBOL SIMPAN --}}
        <div class="form-card">
            <div class="form-footer">

                <div class="footer-note">
                    <i class="bi bi-shield-check me-1" style="color:#8e1748"></i>
                    Pastikan informasi kupon sudah benar sebelum disimpan.
                </div>

                <div class="button-group">

                    <a href="{{ route('admin.coupons.index') }}" class="btn-cancel">
                        Batal
                    </a>

                    <button class="btn-save" type="submit">
                        <i class="bi bi-check-circle-fill"></i>
                        {{ $coupon ? 'Simpan Perubahan' : 'Simpan Kupon' }}
                    </button>

                </div>
            </div>
        </div>

    </form>
</div>
@endsection
