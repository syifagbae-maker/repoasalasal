
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Pesanan - VELORA</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background:#fff5fa; font-family:'DM Sans',sans-serif; color:#382b34; }
        .navbar { background:white; border-bottom:1px solid #f4dce8; padding:20px 0; }
        .brand { font-family:'Playfair Display',serif; font-size:30px; font-weight:700; color:#a51460; text-decoration:none; }
        .page-title { font-family:'Playfair Display',serif; font-weight:700; }
        .panel { background:white; border:1px solid #f2dce7; border-radius:18px; padding:24px; margin-bottom:20px; }
        .muted { color:#93828c; }
        .pink { color:#a51460; }
        .status { display:inline-block; padding:6px 12px; border-radius:30px; background:#fce4f0; color:#ad2168; font-size:12px; font-weight:700; }
        .table th { color:#8b7581; font-size:13px; }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="container d-flex justify-content-between align-items-center">
        <a href="{{ route('home') }}" class="brand">✦ VELORA</a>
        <a href="{{ route('customer.orders.index') }}" class="text-decoration-none pink">
            <i class="bi bi-arrow-left"></i> Kembali ke Pesanan
        </a>
    </div>
</nav>

<main class="container py-5">
    <div class="mb-4">
        <div class="small fw-bold pink mb-2">DETAIL TRANSAKSI</div>
        <h1 class="page-title">Detail Pesanan</h1>
        <p class="muted">{{ $order->order_number }}</p>
    </div>

    <div class="panel">
        <div class="d-flex justify-content-between flex-wrap gap-3">
            <div>
                <div class="muted small">Status Pesanan</div>
                <span class="status">{{ strtoupper(str_replace('_', ' ', $order->order_status)) }}</span>
            </div>
            <div>
                <div class="muted small">Status Pembayaran</div>
                <strong class="pink">{{ strtoupper($order->payment_status) }}</strong>
            </div>
        </div>
    </div>

    <div class="panel">
        <h5 class="fw-bold mb-3">Produk yang Dipesan</h5>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th class="text-end">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $item)
                        <tr>
                            <td>
                                <strong>{{ $item->product_name }}</strong>
                                @if($item->variant_name)
                                    <div class="small muted">{{ $item->variant_name }}</div>
                                @endif
                            </td>
                            <td>Rp{{ number_format($item->price, 0, ',', '.') }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td class="text-end">
                                Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="text-end">
            <div class="muted small">Subtotal Produk</div>
            <h5>Rp{{ number_format($order->subtotal, 0, ',', '.') }}</h5>

            <div class="muted small">Ongkos Kirim</div>
            <h6>Rp{{ number_format($order->shipping_cost ?? 0, 0, ',', '.') }}</h6>

            <div class="muted small mt-3">Total Pembayaran</div>
            <h3 class="pink fw-bold">Rp{{ number_format($order->total_amount, 0, ',', '.') }}</h3>
        </div>
    </div>

    <div class="panel">
        <h5 class="fw-bold mb-3">Informasi Pengiriman</h5>
        <p class="mb-1"><strong>{{ $order->recipient_name }}</strong></p>
        <p class="muted">{{ $order->recipient_phone }}</p>
        <p>{{ $order->shipping_address }}</p>

        @if($shipment)
            <hr>
            <p class="mb-1">Kurir: <strong>{{ $shipment->courier }}</strong></p>
            <p class="mb-1">Layanan: {{ $shipment->service }}</p>
            <p class="mb-0">Nomor Resi: {{ $shipment->tracking_number ?: 'Belum tersedia' }}</p>
        @endif
    </div>

    <div class="panel">
        <h5 class="fw-bold mb-3">Informasi Pembayaran</h5>

        @if($payment)
            <p class="mb-1">Metode: {{ strtoupper($payment->payment_method) }}</p>
            <p class="mb-1">Status: <strong class="pink">{{ strtoupper($payment->payment_status) }}</strong></p>
            <p class="mb-0">Nominal: Rp{{ number_format($payment->amount, 0, ',', '.') }}</p>
        @else
            <p class="muted">Informasi pembayaran belum tersedia.</p>
        @endif
    </div>

    <div class="panel">
        <h5 class="fw-bold mb-3">Riwayat Pesanan</h5>

        @forelse($histories as $history)
            <div class="d-flex gap-3 mb-3">
                <i class="bi bi-circle-fill pink mt-1" style="font-size:10px"></i>
                <div>
                    <strong>{{ strtoupper(str_replace('_', ' ', $history->status)) }}</strong>
                    @if($history->note)
                        <div class="muted">{{ $history->note }}</div>
                    @endif
                    <small class="muted">
                        {{ \Carbon\Carbon::parse($history->created_at)->format('d M Y, H:i') }}
                    </small>
                </div>
            </div>
        @empty
            <p class="muted">Belum ada riwayat perubahan pesanan.</p>
        @endforelse
    </div>

    <div class="text-center">
        <a href="{{ route('customer.orders.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
            Kembali ke Pesanan Saya
        </a>
    </div>
</main>

</body>
</html>
