
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pesanan Saya - VELORA</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background:#fff5fa; font-family:'DM Sans',sans-serif; color:#382b34; }
        .navbar { background:white; border-bottom:1px solid #f4dce8; padding:20px 0; }
        .brand { font-family:'Playfair Display',serif; font-size:30px; font-weight:700; color:#a51460; text-decoration:none; }
        .page-title { font-family:'Playfair Display',serif; font-weight:700; }
        .order-card { background:white; border:1px solid #f2dce7; border-radius:18px; padding:22px; margin-bottom:18px; }
        .btn-pink { background:linear-gradient(135deg,#ed2784,#a51460); color:white; border:0; border-radius:30px; padding:10px 22px; }
        .btn-pink:hover { color:white; opacity:.9; }
        .muted { color:#93828c; }
        .status { display:inline-block; padding:6px 12px; border-radius:30px; background:#fce4f0; color:#ad2168; font-size:12px; font-weight:700; }
        .amount { color:#a51460; font-size:19px; font-weight:700; }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="container d-flex justify-content-between align-items-center">
        <a href="{{ route('home') }}" class="brand">✦ VELORA</a>
        <a href="{{ route('home') }}" class="text-decoration-none" style="color:#a51460">
            <i class="bi bi-house"></i> Beranda
        </a>
    </div>
</nav>

<main class="container py-5">
    <div class="mb-4">
        <div class="small fw-bold mb-2" style="color:#c32c78;letter-spacing:2px">AKUN SAYA</div>
        <h1 class="page-title">Pesanan Saya</h1>
        <p class="muted">Pantau status dan riwayat pesanan kecantikanmu.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($orders->count())
        @foreach($orders as $order)
            <div class="order-card">
                <div class="d-flex flex-wrap justify-content-between gap-3 mb-3">
                    <div>
                        <div class="small muted">Nomor Pesanan</div>
                        <strong>{{ $order->order_number }}</strong>
                        <div class="small muted mt-1">
                            {{ \Carbon\Carbon::parse($order->ordered_at ?? $order->created_at)->format('d M Y, H:i') }}
                        </div>
                    </div>

                    <div>
                        <span class="status">
                            {{ strtoupper(str_replace('_', ' ', $order->order_status)) }}
                        </span>
                    </div>
                </div>

                <hr style="border-color:#f3e2ea">

                <div class="row align-items-center">
                    <div class="col-md-7 mb-3 mb-md-0">
                        <div class="small muted">Total Pembayaran</div>
                        <div class="amount">
                            Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                        </div>
                        <div class="small mt-1">
                            Status pembayaran:
                            <strong style="color:{{ $order->payment_status === 'paid' ? '#16834a' : '#bd7b24' }}">
                                {{ strtoupper($order->payment_status) }}
                            </strong>
                        </div>
                    </div>

                    <div class="col-md-5 text-md-end">
                        <a href="{{ route('customer.orders.show', $order->id) }}" class="btn btn-pink">
                            Lihat Detail <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        @endforeach

        <div class="mt-4">
            {{ $orders->links() }}
        </div>
    @else
        <div class="order-card text-center py-5">
            <i class="bi bi-bag-heart" style="font-size:55px;color:#dc70a5"></i>
            <h4 class="mt-3">Belum Ada Pesanan</h4>
            <p class="muted">Yuk, temukan produk kecantikan favoritmu di VELORA.</p>
            <a href="{{ route('home') }}" class="btn btn-pink mt-2">Belanja Sekarang</a>
        </div>
    @endif
</main>

</body>
</html>
