
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout | VELORA Beauty</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --pink: #d9277e;
            --pink-dark: #a9145c;
            --pink-light: #fff1f7;
            --pink-border: #efd9e5;
            --text: #382d36;
            --muted: #81757e;
            --white: #fff;
            --border: #eee3e9;
            --serif: 'Playfair Display', Georgia, serif;
            --sans: 'DM Sans', sans-serif;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #fff7fa;
            color: var(--text);
            font-family: var(--sans);
            font-size: 14px;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button, input, textarea, select {
            font: inherit;
        }

        /* HEADER */
        .topbar {
            padding: 10px 15px;
            background: var(--pink-dark);
            color: white;
            text-align: center;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.4px;
        }

        .header {
            background: white;
            border-bottom: 1px solid var(--border);
        }

        .header-inner {
            max-width: 1240px;
            min-height: 90px;
            padding: 15px 24px;
            margin: auto;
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
            font-family: var(--serif);
            font-size: 34px;
            font-weight: 700;
            letter-spacing: 1px;
            line-height: 1;
        }

        .logo-caption {
            display: block;
            margin-top: 7px;
            color: #927d89;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 3px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 11px 17px;
            border: 1px solid var(--pink-border);
            border-radius: 30px;
            color: var(--pink-dark);
            font-size: 13px;
            font-weight: 700;
            transition: .2s;
        }

        .back-link:hover {
            background: var(--pink-light);
            border-color: #dfa9c5;
        }

        /* PAGE */
        .page {
            min-height: calc(100vh - 130px);
            padding: 36px 24px 65px;
            background:
                radial-gradient(ellipse at 5% 5%, rgba(246, 202, 222, .42), transparent 35%),
                #fff6fa;
        }

        .container {
            max-width: 1240px;
            margin: auto;
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 9px;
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
            justify-content: space-between;
            align-items: flex-end;
            gap: 20px;
            margin-bottom: 24px;
        }

        .eyebrow {
            margin-bottom: 8px;
            color: var(--pink-dark);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.5px;
        }

        h1 {
            margin: 0;
            color: var(--text);
            font-family: var(--serif);
            font-size: clamp(34px, 4vw, 42px);
            font-weight: 700;
            line-height: 1.2;
        }

        .subtitle {
            margin: 10px 0 0;
            color: var(--muted);
            font-size: 15px;
            line-height: 1.6;
        }

        .back-button {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            flex-shrink: 0;
            padding: 12px 17px;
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

        /* STEPS */
        .steps {
            display: flex;
            align-items: center;
            gap: 13px;
            margin: 25px 0 27px;
            color: var(--pink-dark);
            font-size: 13px;
            font-weight: 700;
        }

        .step {
            display: flex;
            align-items: center;
            gap: 9px;
            white-space: nowrap;
        }

        .step-number {
            width: 30px;
            height: 30px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: var(--pink);
            color: white;
            font-size: 13px;
            font-weight: 800;
        }

        .step-number.inactive {
            background: #eadde4;
            color: #897984;
        }

        .step-line {
            width: 45px;
            height: 1px;
            background: #e3c6d5;
        }

        /* MAIN GRID */
        .checkout-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 365px;
            gap: 24px;
            align-items: start;
        }

        .left-column {
            display: flex;
            flex-direction: column;
            gap: 19px;
            min-width: 0;
        }

        .card {
            overflow: hidden;
            border: 1px solid var(--border);
            border-radius: 17px;
            background: white;
            box-shadow: 0 8px 25px rgba(91, 40, 66, .045);
        }

        .card-heading {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 18px 22px;
            border-bottom: 1px solid var(--border);
            font-size: 16px;
            font-weight: 800;
        }

        .heading-icon {
            width: 36px;
            height: 36px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            border-radius: 10px;
            background: var(--pink-light);
            color: var(--pink-dark);
            font-size: 17px;
        }

        .card-body {
            padding: 22px;
        }

        /* FORM */
        .form-group {
            margin-bottom: 16px;
        }

        .form-group:last-child {
            margin-bottom: 0;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #51434d;
            font-size: 13px;
            font-weight: 700;
        }

        .form-control {
            width: 100%;
            min-height: 46px;
            padding: 11px 13px;
            border: 1px solid #e7d9e1;
            border-radius: 9px;
            outline: none;
            background: #fffdfd;
            color: var(--text);
            font-size: 14px;
            transition: .2s;
        }

        .form-control:focus {
            border-color: var(--pink);
            box-shadow: 0 0 0 3px rgba(217, 39, 126, .09);
        }

        textarea.form-control {
            min-height: 95px;
            resize: vertical;
            line-height: 1.6;
        }

        .form-hint {
            margin-top: 7px;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.6;
        }

        .address-note {
            padding: 13px 15px;
            border-radius: 10px;
            background: #fff5f9;
            color: #786673;
            font-size: 13px;
            line-height: 1.7;
        }

        /* SAVED ADDRESS */
        .address-option {
            margin-bottom: 12px;
            padding: 16px;
            border: 1px solid #e9dce3;
            border-radius: 12px;
            background: white;
            cursor: pointer;
            transition: .2s;
        }

        .address-option:hover {
            border-color: #dfa4c1;
            background: #fffafd;
        }

        .address-option:has(input:checked) {
            border-color: var(--pink);
            background: #fff7fb;
            box-shadow: 0 0 0 2px rgba(217, 39, 126, .06);
        }

        .address-option label {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin: 0;
            cursor: pointer;
        }

        .address-option input {
            width: 17px;
            height: 17px;
            flex-shrink: 0;
            margin-top: 3px;
            accent-color: var(--pink);
        }

        .address-details {
            flex: 1;
            min-width: 0;
            line-height: 1.7;
        }

        .address-name {
            color: #453540;
            font-size: 14px;
            font-weight: 800;
        }

        .address-details small {
            display: block;
            margin-top: 3px;
            color: #827680;
            font-size: 12px;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .default-badge {
            display: inline-block;
            margin-left: 7px;
            padding: 3px 8px;
            border-radius: 20px;
            background: #fbe8f1;
            color: var(--pink-dark);
            font-size: 10px;
            font-weight: 700;
        }

        .add-address {
            width: 100%;
            min-height: 46px;
            margin-top: 5px;
            padding: 11px;
            border: 1px dashed var(--pink);
            border-radius: 10px;
            background: #fffafd;
            color: var(--pink-dark);
            font-size: 13px;
            font-weight: 800;
            cursor: pointer;
            transition: .2s;
        }

        .add-address:hover {
            background: var(--pink-light);
        }

        .new-address {
            display: none;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid var(--border);
        }

        .new-address.show {
            display: block;
        }

        /* SHIPPING AND PAYMENT CHOICES */
        .choice-list {
            display: grid;
            gap: 11px;
        }

        .choice {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 14px;
            border: 1px solid #e9dce3;
            border-radius: 11px;
            background: white;
            cursor: pointer;
            transition: .2s;
        }

        .choice:hover {
            border-color: #dfa4c1;
            background: #fffafd;
        }

        .choice:has(input:checked) {
            border-color: var(--pink);
            background: #fff7fb;
        }

        .choice input {
            width: 17px;
            height: 17px;
            flex-shrink: 0;
            accent-color: var(--pink);
        }

        .choice-icon {
            width: 39px;
            height: 39px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            border-radius: 10px;
            background: var(--pink-light);
            color: var(--pink-dark);
            font-size: 18px;
        }

        .choice-info {
            flex: 1;
            min-width: 0;
        }

        .choice-info strong {
            display: block;
            color: #453540;
            font-size: 14px;
            font-weight: 800;
        }

        .choice-info small {
            display: block;
            margin-top: 4px;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.5;
        }

        .service-group {
            margin-top: 20px;
        }

        /* MIDTRANS PAYMENT */
        .payment-card { border-color: #efd4e2; }
        .payment-secure-badge {
            margin-left: auto; padding: 6px 10px; border-radius: 30px;
            background: #eefaf2; color: #23834c; font-size: 10px; font-weight: 800;
        }
        .midtrans-choice {
            display: block; padding: 15px; border: 1.5px solid var(--pink);
            border-radius: 13px; background: linear-gradient(110deg, #fff5fa, #fff); cursor: pointer;
        }
        .midtrans-choice > input { position: absolute; opacity: 0; pointer-events: none; }
        .midtrans-choice-main { display: flex; align-items: center; gap: 12px; }
        .midtrans-mark {
            width: 43px; height: 43px; display: inline-flex; align-items: center;
            justify-content: center; flex-shrink: 0; border-radius: 12px;
            background: linear-gradient(135deg, #d9277e, #a9145c); color: white; font-size: 20px;
        }
        .midtrans-choice-main strong, .midtrans-choice-main small { display: block; }
        .midtrans-choice-main strong { color: #453540; font-size: 14px; font-weight: 800; }
        .midtrans-choice-main small { margin-top: 4px; color: var(--muted); font-size: 12px; }
        .midtrans-selected {
            width: 25px; height: 25px; display: inline-flex; align-items: center;
            justify-content: center; margin-left: auto; border-radius: 50%;
            background: var(--pink); color: #fff;
        }
        .payment-methods-title { display: flex; flex-direction: column; gap: 5px; margin: 22px 0 12px; color: #51434d; font-size: 12px; font-weight: 800; }
        .payment-methods-title small { color: var(--muted); font-size: 11px; font-weight: 400; }
        .payment-accordion { display: flex; flex-direction: column; gap: 10px; }
        .payment-option { overflow: hidden; border: 1px solid #eadce4; border-radius: 13px; background: #fff; }
        .payment-option[open] { border-color: #e8a8c7; box-shadow: 0 5px 16px rgba(169, 20, 92, .06); }
        .payment-option summary { display: flex; align-items: center; gap: 12px; padding: 14px; cursor: pointer; list-style: none; }
        .payment-option summary::-webkit-details-marker { display: none; }
        .method-brand { width: 42px; height: 42px; display: inline-flex; flex-shrink: 0; align-items: center; justify-content: center; border-radius: 11px; background: #f0f4fb; color: #17549a; font-size: 19px; }
        .qris-brand { background: #fff0f6; color: #b21d68; }
        .wallet-brand { background: #f3efff; color: #7651ae; }
        .method-copy { display: flex; flex: 1; flex-direction: column; gap: 4px; }
        .method-copy strong { color: #443540; font-size: 13px; font-weight: 800; }
        .method-copy small { color: #8a7d86; font-size: 11px; }
        .method-chevron { color: #a9145c; transition: transform .2s ease; }
        .payment-option[open] .method-chevron { transform: rotate(180deg); }
        .method-panel { padding: 0 14px 14px 68px; }
        .method-panel-title { margin: 0 0 9px; color: #725365; font-size: 11px; font-weight: 800; }
        .bank-list { display: flex; flex-direction: column; border: 1px solid #f0e6ec; border-radius: 10px; overflow: hidden; }
        .bank-row { min-height: 47px; display: flex; align-items: center; gap: 12px; padding: 8px 11px; border-bottom: 1px solid #f2eaf0; color: #655661; font-size: 11px; }
        .bank-row:last-child { border-bottom: 0; }
        .bank-row > i { margin-left: auto; color: #d6c5cf; font-size: 15px; }
        .bank-word { min-width: 70px; font-size: 12px; font-weight: 900; letter-spacing: .2px; }
        .bank-bca { color: #0755a4; }
        .bank-bni { color: #e87516; }
        .bank-bri { color: #0755a4; }
        .bank-mandiri { color: #087b9b; }
        .bank-permata { color: #c63c48; font-size: 10px; }
        .method-help { margin: 10px 0 0; color: #8a7d86; font-size: 10px; line-height: 1.6; }
        .qris-info { display: flex; align-items: flex-start; gap: 12px; padding: 12px; border: 1px solid #f2d7e4; border-radius: 12px; background: #fff6fa; }
        .qris-info-icon { width: 37px; height: 37px; display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0; border-radius: 10px; background: #f9e3ee; color: var(--pink-dark); font-size: 19px; }
        .qris-info strong, .qris-info small { display: block; }
        .qris-info strong { margin-bottom: 5px; color: #65314e; font-size: 12px; }
        .qris-info small { color: #806d79; font-size: 11px; line-height: 1.65; }
        .payment-footnote { margin-top: 14px; padding: 12px 13px; border-radius: 10px; background: #f8f5f7; }
        @media (max-width: 480px) {
            .payment-logo-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .payment-secure-badge { font-size: 9px; padding: 5px 7px; }
        }

        /* SUMMARY */
        .summary {
            position: sticky;
            top: 20px;
            padding: 23px;
        }

        .summary-kicker {
            margin-bottom: 7px;
            color: var(--pink-dark);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .summary-title {
            margin: 0 0 17px;
            color: var(--text);
            font-family: var(--serif);
            font-size: 24px;
            font-weight: 700;
        }

        .product {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 0;
            border-bottom: 1px solid #f0e6eb;
        }

        .product-image {
            width: 61px;
            height: 65px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            overflow: hidden;
            border: 1px solid #f0dce6;
            border-radius: 10px;
            background: #fff5f9;
            color: #cf5894;
            font-size: 23px;
        }

        .product-info {
            flex: 1;
            min-width: 0;
        }

        .product-info strong {
            display: block;
            color: #443540;
            font-size: 13px;
            line-height: 1.5;
            font-weight: 700;
        }

        .product-info small {
            display: block;
            margin-top: 4px;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.5;
        }

        .product-price {
            color: #453540;
            font-size: 12px;
            font-weight: 800;
            white-space: nowrap;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            margin: 16px 0;
            color: #81757e;
            font-size: 13px;
            line-height: 1.5;
        }

        .summary-row strong {
            color: #453540;
            font-size: 13px;
            text-align: right;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            padding-top: 18px;
            border-top: 1px solid var(--border);
            color: #453540;
            font-size: 14px;
            font-weight: 800;
        }

        .total-row strong {
            color: var(--pink-dark);
            font-size: 22px;
            white-space: nowrap;
        }

        .place-order {
            width: 100%;
            min-height: 54px;
            margin-top: 22px;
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
            box-shadow: 0 8px 18px rgba(169, 20, 92, .18);
            transition: .2s;
        }

        .place-order:hover {
            transform: translateY(-2px);
            box-shadow: 0 11px 22px rgba(169, 20, 92, .25);
        }

        .secure-note {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            margin-top: 15px;
            padding: 13px;
            border-radius: 10px;
            background: #fff5f9;
            color: #81757e;
            font-size: 11px;
            line-height: 1.7;
        }

        .secure-note i {
            flex-shrink: 0;
            color: var(--pink-dark);
            font-size: 15px;
        }

        .back-cart {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 17px;
            color: var(--pink-dark);
            font-size: 12px;
            font-weight: 700;
        }

        .back-cart:hover {
            text-decoration: underline;
        }

        /* ALERTS */
        .alert {
            margin-bottom: 18px;
            padding: 14px 16px;
            border-radius: 10px;
            font-size: 13px;
            line-height: 1.7;
        }

        .alert-error {
            background: #fff0f1;
            color: #bd3458;
        }

        .alert-success {
            background: #effbf3;
            color: #247747;
        }

        .alert ul {
            margin: 7px 0 0;
            padding-left: 20px;
        }

        .empty-message {
            padding: 18px 0;
            color: var(--muted);
            font-size: 13px;
        }

        /* FOOTER */
        footer {
            padding: 23px 15px;
            background: #55394e;
            color: #f0dfe8;
            text-align: center;
            font-size: 12px;
        }

        /* RESPONSIVE */
        @media (max-width: 900px) {
            .checkout-layout {
                grid-template-columns: 1fr;
            }

            .summary {
                position: static;
            }
        }

        @media (max-width: 600px) {
            .header-inner {
                min-height: 78px;
                padding: 12px 15px;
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

            .back-link {
                padding: 9px 11px;
                font-size: 11px;
            }

            .page {
                padding: 25px 13px 45px;
            }

            .heading-row {
                align-items: flex-start;
                flex-direction: column;
            }

            h1 {
                font-size: 35px;
            }

            .subtitle {
                font-size: 13px;
            }

            .back-button {
                padding: 10px 14px;
                font-size: 12px;
            }

            .steps {
                gap: 7px;
                font-size: 11px;
            }

            .step {
                gap: 6px;
            }

            .step-number {
                width: 27px;
                height: 27px;
                font-size: 12px;
            }

            .step-line {
                width: 16px;
            }

            .card-heading {
                padding: 16px;
                font-size: 14px;
            }

            .card-body {
                padding: 17px;
            }

            .summary {
                padding: 19px 16px;
            }

            .total-row strong {
                font-size: 19px;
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

            <a href="{{ route('cart.index') }}" class="back-link">
                <i class="bi bi-arrow-left"></i>
                Kembali ke keranjang
            </a>
        </div>
    </header>

    <main class="page">
        <div class="container">

            <div class="breadcrumb">
                <a href="{{ route('home') }}">Beranda</a>
                <i class="bi bi-chevron-right"></i>
                <a href="{{ route('cart.index') }}">Keranjang</a>
                <i class="bi bi-chevron-right"></i>
                <span class="current">Checkout</span>
            </div>

            <div class="heading-row">
                <div>
                    <div class="eyebrow">CHECKOUT</div>
                    <h1>Selesaikan Pesanan</h1>
                    <p class="subtitle">
                        Lengkapi informasi pengiriman dan pembayaran pesananmu.
                    </p>
                </div>

                <a href="{{ route('cart.index') }}" class="back-button">
                    <i class="bi bi-arrow-left"></i>
                    Kembali ke keranjang
                </a>
            </div>

            <div class="steps">
                <div class="step">
                    <span class="step-number">1</span>
                    <span>Keranjang</span>
                </div>

                <span class="step-line"></span>

                <div class="step">
                    <span class="step-number">2</span>
                    <span>Checkout</span>
                </div>

                <span class="step-line"></span>

                <div class="step">
                    <span class="step-number inactive">3</span>
                    <span>Selesai</span>
                </div>
            </div>

            @if(session('error'))
                <div class="alert alert-error">
                    {{ session('error') }}
                </div>
            @endif

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-error">
                    <strong>Periksa kembali data checkout:</strong>
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @php
                $hasAddress = isset($addresses) && $addresses->isNotEmpty();
                $hasItems = isset($cartItems) && $cartItems->isNotEmpty();

                $defaultAddress = $hasAddress
                    ? ($addresses->firstWhere('is_default', 1) ?? $addresses->first())
                    : null;

                $useNewAddress = old('new_recipient_name') !== null;
            @endphp

            <form action="{{ route('checkout.store') }}" method="POST">
                @csrf

                <div class="checkout-layout">

                    <div class="left-column">

                        <!-- ALAMAT PENGIRIMAN -->
                        <section class="card">
                            <div class="card-heading">
                                <span class="heading-icon">
                                    <i class="bi bi-geo-alt"></i>
                                </span>
                                Alamat Pengiriman
                            </div>

                            <div class="card-body">

                                <div class="address-note" style="margin-bottom:17px;">
                                    Pilih alamat tujuan pesanan atau tambahkan alamat baru.
                                </div>

                                @if($hasAddress)

                                    @foreach($addresses as $address)
                                        <div class="address-option">
                                            <label>
                                                <input
                                                    type="radio"
                                                    name="address_id"
                                                    value="{{ $address->id }}"
                                                    class="saved-address"
                                                    {{ !$useNewAddress && (string) old('address_id', $defaultAddress->id) === (string) $address->id ? 'checked' : '' }}
                                                >

                                                <span class="address-details">
                                                    <span class="address-name">
                                                        {{ $address->recipient_name }}

                                                        @if($address->is_default)
                                                            <span class="default-badge">Alamat utama</span>
                                                        @endif
                                                    </span>

                                                    <small>{{ $address->phone }}</small>

                                                    <small>
                                                        {{ $address->full_address }},
                                                        {{ $address->district }},
                                                        {{ $address->city }},
                                                        {{ $address->province }},
                                                        {{ $address->postal_code }}
                                                    </small>
                                                </span>
                                            </label>
                                        </div>
                                    @endforeach

                                @else

                                    <div class="address-note">
                                        Kamu belum memiliki alamat tersimpan. Silakan tambahkan alamat pengiriman baru.
                                    </div>

                                @endif

                                <button type="button" class="add-address" id="showAddress">
                                    <i class="bi bi-plus-circle"></i>
                                    Tambahkan alamat baru
                                </button>

                                <div class="new-address {{ $useNewAddress ? 'show' : '' }}" id="newAddress">

                                    <div class="form-group">
                                        <label for="new_recipient_name">Nama penerima *</label>
                                        <input
                                            type="text"
                                            class="form-control"
                                            name="new_recipient_name"
                                            id="new_recipient_name"
                                            value="{{ old('new_recipient_name') }}"
                                            placeholder="Masukkan nama lengkap penerima"
                                        >
                                    </div>

                                    <div class="form-group">
                                        <label for="new_phone">Nomor telepon *</label>
                                        <input
                                            type="tel"
                                            class="form-control"
                                            name="new_phone"
                                            id="new_phone"
                                            value="{{ old('new_phone') }}"
                                            placeholder="Contoh: 081234567890"
                                        >
                                    </div>

                                    <div class="form-group">
                                        <label for="new_province">Provinsi *</label>
                                        <input
                                            type="text"
                                            class="form-control"
                                            name="new_province"
                                            id="new_province"
                                            value="{{ old('new_province') }}"
                                            placeholder="Masukkan provinsi"
                                        >
                                    </div>

                                    <div class="form-group">
                                        <label for="new_city">Kota / Kabupaten *</label>
                                        <input
                                            type="text"
                                            class="form-control"
                                            name="new_city"
                                            id="new_city"
                                            value="{{ old('new_city') }}"
                                            placeholder="Masukkan kota atau kabupaten"
                                        >
                                    </div>

                                    <div class="form-group">
                                        <label for="new_district">Kecamatan *</label>
                                        <input
                                            type="text"
                                            class="form-control"
                                            name="new_district"
                                            id="new_district"
                                            value="{{ old('new_district') }}"
                                            placeholder="Masukkan kecamatan"
                                        >
                                    </div>

                                    <div class="form-group">
                                        <label for="new_postal_code">Kode pos *</label>
                                        <input
                                            type="text"
                                            class="form-control"
                                            name="new_postal_code"
                                            id="new_postal_code"
                                            value="{{ old('new_postal_code') }}"
                                            placeholder="Masukkan kode pos"
                                        >
                                    </div>

                                    <div class="form-group">
                                        <label for="new_full_address">Alamat lengkap *</label>
                                        <textarea
                                            class="form-control"
                                            name="new_full_address"
                                            id="new_full_address"
                                            placeholder="Nama jalan, nomor rumah, RT/RW, kelurahan, dan detail alamat lainnya"
                                        >{{ old('new_full_address') }}</textarea>
                                    </div>

                                    <div class="address-note">
                                        Alamat baru akan disimpan ke akunmu saat pesanan berhasil dibuat.
                                    </div>

                                </div>
                            </div>
                        </section>

                        <!-- METODE PENGIRIMAN -->
                        <section class="card">
                            <div class="card-heading">
                                <span class="heading-icon">
                                    <i class="bi bi-truck"></i>
                                </span>
                                Metode Pengiriman
                            </div>

                            <div class="card-body">
                                <div class="choice-list">

                                    <label class="choice">
                                        <input
                                            type="radio"
                                            name="courier"
                                            value="JNE"
                                            {{ old('courier', 'JNE') === 'JNE' ? 'checked' : '' }}
                                            required
                                        >

                                        <span class="choice-icon">
                                            <i class="bi bi-box-seam"></i>
                                        </span>

                                        <span class="choice-info">
                                            <strong>JNE</strong>
                                            <small>Pengiriman melalui JNE</small>
                                        </span>
                                    </label>

                                    <label class="choice">
                                        <input
                                            type="radio"
                                            name="courier"
                                            value="J&T Express"
                                            {{ old('courier') === 'J&T Express' ? 'checked' : '' }}
                                        >

                                        <span class="choice-icon">
                                            <i class="bi bi-truck"></i>
                                        </span>

                                        <span class="choice-info">
                                            <strong>J&T Express</strong>
                                            <small>Pengiriman melalui J&T Express</small>
                                        </span>
                                    </label>

                                    <label class="choice">
                                        <input
                                            type="radio"
                                            name="courier"
                                            value="SiCepat"
                                            {{ old('courier') === 'SiCepat' ? 'checked' : '' }}
                                        >

                                        <span class="choice-icon">
                                            <i class="bi bi-send"></i>
                                        </span>

                                        <span class="choice-info">
                                            <strong>SiCepat</strong>
                                            <small>Pengiriman melalui SiCepat</small>
                                        </span>
                                    </label>

                                </div>

                                <div class="form-group service-group">
                                    <label for="service">Layanan pengiriman *</label>

                                    <select name="service" id="service" class="form-control" required>
                                        <option value="Regular" {{ old('service', 'Regular') === 'Regular' ? 'selected' : '' }}>
                                            Regular Delivery
                                        </option>

                                        <option value="Express" {{ old('service') === 'Express' ? 'selected' : '' }}>
                                            Express Delivery
                                        </option>
                                    </select>
                                </div>

                                <div class="address-note">
                                    Ongkos kirim sementara sebesar Rp10.000. Biaya aktual belum dihitung berdasarkan lokasi atau tarif kurir.
                                </div>
                            </div>
                        </section>

                        <!-- PEMBAYARAN MIDTRANS -->
                        <section class="card payment-card">
                            <div class="card-heading">
                                <span class="heading-icon"><i class="bi bi-shield-lock"></i></span>
                                Pembayaran Aman via Midtrans
                                <span class="payment-secure-badge"><i class="bi bi-patch-check-fill"></i> Secure</span>
                            </div>
                            <div class="card-body">
                                <label class="midtrans-choice">
                                    <input type="radio" name="payment_method" value="midtrans"
                                        {{ old('payment_method', 'midtrans') === 'midtrans' ? 'checked' : '' }} required>
                                    <span class="midtrans-choice-main">
                                        <span class="midtrans-mark"><i class="bi bi-credit-card-2-front-fill"></i></span>
                                        <span><strong>Midtrans Payment</strong><small>Pilih metode pembayaran setelah melanjutkan.</small></span>
                                        <span class="midtrans-selected"><i class="bi bi-check-lg"></i></span>
                                    </span>
                                </label>

                                <div class="payment-methods-title">
                                    <span>Pilih jenis pembayaran</span>
                                    <small>Tekan salah satu metode untuk melihat informasi lebih lanjut.</small>
                                </div>

                                <div class="payment-accordion">
                                    <details class="payment-option" open>
                                        <summary>
                                            <span class="method-brand bank-bca"><i class="bi bi-bank"></i></span>
                                            <span class="method-copy">
                                                <strong>Virtual Account</strong>
                                                <small>Transfer melalui bank pilihanmu</small>
                                            </span>
                                            <span class="method-chevron"><i class="bi bi-chevron-down"></i></span>
                                        </summary>
                                        <div class="method-panel">
                                            <p class="method-panel-title">Pilih bank saat berada di halaman Midtrans</p>
                                            <div class="bank-list">
                                                <div class="bank-row"><span class="bank-word bank-bca">BCA</span><span>Bank Central Asia</span><i class="bi bi-check-circle"></i></div>
                                                <div class="bank-row"><span class="bank-word bank-bni">BNI</span><span>Bank Negara Indonesia</span><i class="bi bi-check-circle"></i></div>
                                                <div class="bank-row"><span class="bank-word bank-bri">BRI</span><span>Bank Rakyat Indonesia</span><i class="bi bi-check-circle"></i></div>
                                                <div class="bank-row"><span class="bank-word bank-mandiri">mandiri</span><span>Bank Mandiri</span><i class="bi bi-check-circle"></i></div>
                                                <div class="bank-row"><span class="bank-word bank-permata">PERMATA</span><span>Bank Permata</span><i class="bi bi-check-circle"></i></div>
                                            </div>
                                            <p class="method-help">Bank yang benar-benar tersedia akan ditampilkan oleh Midtrans setelah kamu menekan tombol Buat Pesanan.</p>
                                        </div>
                                    </details>

                                    <details class="payment-option">
                                        <summary>
                                            <span class="method-brand qris-brand"><i class="bi bi-qr-code"></i></span>
                                            <span class="method-copy">
                                                <strong>QRIS</strong>
                                                <small>Bayar dengan scan kode QR</small>
                                            </span>
                                            <span class="method-chevron"><i class="bi bi-chevron-down"></i></span>
                                        </summary>
                                        <div class="method-panel qris-panel">
                                            <div class="qris-info">
                                                <span class="qris-info-icon"><i class="bi bi-qr-code-scan"></i></span>
                                                <span>
                                                    <strong>Kode QR akan dibuat otomatis</strong>
                                                    <small>Setelah checkout, pilih QRIS di halaman Midtrans. Kode QR unik sesuai total pesananmu akan muncul dan bisa dipindai dengan mobile banking atau e-wallet.</small>
                                                </span>
                                            </div>
                                        </div>
                                    </details>

                                    <details class="payment-option">
                                        <summary>
                                            <span class="method-brand wallet-brand"><i class="bi bi-wallet2"></i></span>
                                            <span class="method-copy">
                                                <strong>E-Wallet</strong>
                                                <small>Dompet digital yang didukung</small>
                                            </span>
                                            <span class="method-chevron"><i class="bi bi-chevron-down"></i></span>
                                        </summary>
                                        <div class="method-panel">
                                            <p class="method-help">Pilihan e-wallet yang aktif di akun Midtrans akan muncul di halaman pembayaran.</p>
                                        </div>
                                    </details>
                                </div>

                                <div class="form-hint payment-footnote">
                                    Setelah menekan <strong>Buat Pesanan</strong>, kamu akan diarahkan ke halaman pembayaran Midtrans Sandbox untuk memilih bank, QRIS, atau kanal lain yang tersedia.
                                </div>
                            </div>
                        </section>

                        <!-- CATATAN -->
                        <section class="card">
                            <div class="card-heading">
                                <span class="heading-icon">
                                    <i class="bi bi-pencil-square"></i>
                                </span>
                                Catatan Pesanan
                            </div>

                            <div class="card-body">
                                <div class="form-group">
                                    <label for="notes">Catatan tambahan (opsional)</label>

                                    <textarea
                                        class="form-control"
                                        name="notes"
                                        id="notes"
                                        placeholder="Tulis catatan untuk pesananmu jika ada..."
                                    >{{ old('notes') }}</textarea>
                                </div>
                            </div>
                        </section>

                    </div>

                    <!-- RINGKASAN PESANAN -->
                    <aside class="card">
                        <div class="summary">

                            <div class="summary-kicker">PESANAN KAMU</div>
                            <h2 class="summary-title">Ringkasan Pesanan</h2>

                            @forelse($cartItems as $item)
                                <div class="product">

                                    <div class="product-image">
                                        <i class="bi bi-box-seam"></i>
                                    </div>

                                    <div class="product-info">
                                        <strong>{{ $item->name }}</strong>

                                        <small>
                                            {{ $item->variant_name ?? 'Varian reguler' }}
                                            · {{ $item->quantity }} item
                                        </small>
                                    </div>

                                    <div class="product-price">
                                        Rp {{ number_format(
                                            $item->unit_price * $item->quantity,
                                            0, ',', '.'
                                        ) }}
                                    </div>

                                </div>
                            @empty
                                <div class="empty-message">
                                    Keranjang masih kosong.
                                </div>
                            @endforelse

                            @if($hasItems)

                                <div class="summary-row">
                                    <span>Subtotal produk</span>
                                    <strong>
                                        Rp {{ number_format($subtotal, 0, ',', '.') }}
                                    </strong>
                                </div>

                                <div class="summary-row">
                                    <span>Diskon</span>
                                    <strong>Rp 0</strong>
                                </div>

                                <div class="summary-row">
                                    <span>Ongkos kirim</span>
                                    <strong>Rp 10.000</strong>
                                </div>

                                <div class="total-row">
                                    <span>Total pembayaran</span>

                                    <strong>
                                        Rp {{ number_format($subtotal + 10000, 0, ',', '.') }}
                                    </strong>
                                </div>

                                <button
                                    type="submit"
                                    class="place-order"
                                    onclick="return confirm('Apakah kamu yakin ingin membuat pesanan ini?')"
                                >
                                    <i class="bi bi-lock-fill"></i>
                                    Buat pesanan
                                    <i class="bi bi-arrow-right"></i>
                                </button>

                                <div class="secure-note">
                                    <i class="bi bi-shield-check"></i>
                                    <span>
                                        Pastikan alamat, pilihan pengiriman, dan pesanan sudah benar sebelum melanjutkan.
                                    </span>
                                </div>

                            @endif

                            <a href="{{ route('cart.index') }}" class="back-cart">
                                <i class="bi bi-arrow-left"></i>
                                Kembali ke keranjang
                            </a>

                        </div>
                    </aside>

                </div>
            </form>

        </div>
    </main>

    <footer>
        © {{ date('Y') }} VELORA Beauty &amp; Care.
    </footer>

    <script>
        const addressButton = document.getElementById('showAddress');
        const addressForm = document.getElementById('newAddress');

        const addressFieldIds = [
            'new_recipient_name',
            'new_phone',
            'new_province',
            'new_city',
            'new_district',
            'new_postal_code',
            'new_full_address'
        ];

        function setNewAddressMode(enabled) {
            addressForm.classList.toggle('show', enabled);

            addressButton.innerHTML = enabled
                ? '<i class="bi bi-dash-circle"></i> Tutup form alamat baru'
                : '<i class="bi bi-plus-circle"></i> Tambahkan alamat baru';

            document.querySelectorAll('.saved-address').forEach(function (radio) {
                radio.required = !enabled && {{ $hasAddress ? 'true' : 'false' }};

                if (enabled) {
                    radio.checked = false;
                }
            });

            addressFieldIds.forEach(function (id) {
                const field = document.getElementById(id);
                field.required = enabled;
            });
        }

        addressButton.addEventListener('click', function () {
            setNewAddressMode(!addressForm.classList.contains('show'));
        });

        @if($useNewAddress)
            setNewAddressMode(true);
        @else
            document.querySelectorAll('.saved-address').forEach(function (radio) {
                radio.required = {{ $hasAddress ? 'true' : 'false' }};
            });
        @endif
    </script>


<script>
    // Hanya satu metode pembayaran terbuka pada satu waktu.
    document.querySelectorAll('.payment-option').forEach((option) => {
        option.addEventListener('toggle', () => {
            if (option.open) {
                document.querySelectorAll('.payment-option').forEach((other) => {
                    if (other !== option) other.open = false;
                });
            }
        });
    });
</script>
</body>
</html>
