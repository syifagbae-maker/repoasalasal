
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manajemen Pengiriman | VELORA</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

<style>
*{box-sizing:border-box}
body{margin:0;font-family:'Poppins',sans-serif;color:#28202a;background:#fbeaf1}
.sidebar{position:fixed;inset:0 auto 0 0;width:263px;height:100vh;overflow-y:auto;background:linear-gradient(180deg,#a41455 0%,#78143f 100%);padding:25px 18px;z-index:1000}
.logo{color:#fff;font-size:27px;font-weight:800;letter-spacing:3px;padding:3px 23px 48px}
.menu-label{color:rgba(255,255,255,.75);font-size:10px;font-weight:700;letter-spacing:1.4px;padding:0 13px 13px;margin-top:13px}
.menu a{display:flex;align-items:center;gap:15px;min-height:49px;padding:12px 14px;margin:4px 0;border-radius:11px;color:#fff;text-decoration:none;font-size:12px;font-weight:600;transition:.18s}
.menu a i{width:19px;font-size:17px}
.menu a:hover{background:rgba(255,255,255,.14)}
.menu a.active{color:#97164f;background:#fff}
.menu .menu-disabled{display:flex;align-items:center;gap:15px;min-height:49px;padding:12px 14px;margin:4px 0;border-radius:11px;color:#fff;font-size:12px;font-weight:600}
.menu .menu-disabled i{width:19px;font-size:17px}
.main{margin-left:263px;min-height:100vh}
.topbar{height:81px;background:#fff;display:flex;align-items:center;justify-content:space-between;padding:0 38px;border-bottom:1px solid #f0e5eb}
.topbar-title{font-size:13px;font-weight:700}
.admin{font-size:12px;font-weight:600;color:#302631}
.content{padding:38px 38px 55px;min-height:calc(100vh - 81px);background:#fbeaf1}
.page-heading{margin-bottom:27px}
.page-heading h1{margin:0;font-size:25px;font-weight:800;letter-spacing:-.5px}
.page-heading p{margin:7px 0 0;color:#675768;font-size:12px}
.stats{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:18px;margin-bottom:25px}
.stat-card{background:#fff;border:1px solid #f0dce6;border-radius:16px;padding:23px 22px;min-height:151px}
.stat-icon{color:#a41455;font-size:23px;margin-bottom:14px}
.stat-label{color:#765f72;font-size:11px;font-weight:500}
.stat-value{color:#211a22;font-size:26px;line-height:1.3;font-weight:800;margin-top:10px}
.panel{background:#fff;border:1px solid #f0dce6;border-radius:18px;padding:26px 25px 24px}
.panel-title{font-size:16px;font-weight:800;margin:0 0 23px}
.filters{display:flex;gap:12px;align-items:center;margin-bottom:25px}
.filters input,.filters select{height:45px;border:1px solid #efd5e1;border-radius:10px;background:#fffafd;padding:0 15px;font-family:inherit;font-size:11px;color:#493d49;outline:none}
.filters input{flex:1;min-width:180px}
.filters input:focus,.filters select:focus{border-color:#a41455}
.filters select{min-width:155px}
.btn{display:inline-flex;align-items:center;justify-content:center;height:45px;padding:0 19px;border:0;border-radius:10px;background:#94164f;color:#fff;font-family:inherit;font-size:11px;font-weight:700;cursor:pointer;text-decoration:none;white-space:nowrap}
.btn:hover{background:#78123f}
.btn-reset{display:inline-flex;align-items:center;justify-content:center;height:45px;padding:0 18px;border-radius:10px;background:#f4e2eb;color:#97164f;text-decoration:none;font-size:11px;font-weight:700}
.table-wrap{width:100%;overflow-x:auto}
table{width:100%;border-collapse:collapse;min-width:900px}
thead{background:#fff0f6}
th{text-align:left;color:#302431;font-size:10px;font-weight:800;padding:17px 14px;white-space:nowrap}
td{padding:18px 14px;border-bottom:1px solid #f1e8ed;font-size:11px;vertical-align:middle}
tbody tr:hover{background:#fffafd}
.order-number{color:#94164f;font-weight:800;text-decoration:none}
.order-number:hover,.detail:hover{text-decoration:underline}
.status{display:inline-flex;align-items:center;padding:6px 11px;border-radius:30px;font-size:9px;font-weight:700;text-transform:capitalize;white-space:nowrap}
.pending,.waiting{color:#a66a00;background:#fff2d7}
.delivered{color:#247448;background:#e4f5eb}
.failed{color:#b33245;background:#fde8eb}
.processing,.shipped,.in_transit{color:#7050a0;background:#f0eafb}
.detail{color:#97164f;font-size:11px;font-weight:800;text-decoration:none;white-space:nowrap}
.empty{text-align:center;padding:35px;color:#8b7b89}
.pagination{margin-top:20px;font-size:11px}
.pagination nav{display:flex;justify-content:space-between;align-items:center;gap:12px}
.pagination a,.pagination span{color:#94164f;text-decoration:none;padding:5px 9px}
.alert{background:#e6f5eb;color:#247448;border:1px solid #cdebd8;padding:12px 15px;border-radius:10px;font-size:12px;margin-bottom:18px}

@media(max-width:1100px){
.stats{grid-template-columns:repeat(2,minmax(0,1fr))}
.content{padding:30px 24px}
}
@media(max-width:760px){
.sidebar{position:relative;width:100%;height:auto;padding:17px}
.logo{padding:5px 10px 18px}
.menu{display:flex;flex-wrap:wrap;gap:3px}
.menu-label{width:100%;margin-top:8px}
.menu a{min-height:40px;padding:9px 11px}
.main{margin-left:0}
.topbar{height:auto;min-height:65px;padding:15px 20px}
.content{padding:25px 16px 40px}
.filters{flex-wrap:wrap}
.filters input{flex-basis:100%}
.filters select{flex:1}
.stats{gap:12px}
.stat-card{min-height:130px;padding:17px}
.stat-value{font-size:23px}
.page-heading h1{font-size:21px}
.panel{padding:20px 15px}
}
@media(max-width:420px){
.stats{grid-template-columns:1fr 1fr}
.admin{font-size:10px}
}
</style>
</head>

<body>

<aside class="sidebar">
<div class="logo">VELORA.</div>
<nav class="menu">

<div class="menu-label">MAIN MENU</div>
<a href="{{ route('admin.dashboard') }}"><i class="bi bi-grid-fill"></i> Dashboard</a>
<a href="{{ route('admin.products.index') }}"><i class="bi bi-box-seam"></i> Manajemen Produk</a>
<a href="{{ route('admin.categories.index') }}"><i class="bi bi-tags"></i> Kategori</a>
<a href="{{ route('admin.brands.index') }}"><i class="bi bi-bookmark"></i> Brand</a>
<a href="{{ route('admin.banners.index') }}"><i class="bi bi-images"></i> Banner</a>

<div class="menu-label">TRANSAKSI</div>
<a href="{{ route('admin.orders.index') }}"><i class="bi bi-receipt"></i> Pesanan</a>
<a href="{{ route('admin.payments.index') }}"><i class="bi bi-credit-card"></i> Pembayaran</a>
<a href="{{ route('admin.shipments.index') }}" class="active"><i class="bi bi-truck"></i> Pengiriman</a>
<a href="{{ route('admin.returns.index') }}"><i class="bi bi-arrow-counterclockwise"></i> Retur</a>

<div class="menu-label">PENGELOLAAN</div>
<span class="menu-disabled"><i class="bi bi-people"></i> Pelanggan</span>
<span class="menu-disabled"><i class="bi bi-star"></i> Ulasan</span>
<span class="menu-disabled"><i class="bi bi-boxes"></i> Stok</span>
<span class="menu-disabled"><i class="bi bi-bell"></i> Notifikasi</span>

<div class="menu-label">MARKETING</div>
<span class="menu-disabled"><i class="bi bi-ticket-perforated"></i> Kupon &amp; Promo</span>

<div class="menu-label">PENGATURAN</div>
<span class="menu-disabled"><i class="bi bi-person-gear"></i> Pengguna</span>
<span class="menu-disabled"><i class="bi bi-shield-lock"></i> Role &amp; Hak Akses</span>
<span class="menu-disabled"><i class="bi bi-clock-history"></i> Log Aktivitas</span>

</nav>
</aside>

<main class="main">

<header class="topbar">
<div class="topbar-title">Manajemen Toko</div>
<div class="admin"><i class="bi bi-person-circle"></i> {{ auth()->user()->name }}</div>
</header>

<div class="content">

<div class="page-heading">
<h1>Manajemen Pengiriman</h1>
<p>Pantau dan kelola proses pengiriman pesanan pelanggan VELORA.</p>
</div>

@if(session('success'))
<div class="alert"><i class="bi bi-check-circle"></i> {{ session('success') }}</div>
@endif

<section class="stats">

<div class="stat-card">
<div class="stat-icon"><i class="bi bi-truck"></i></div>
<div class="stat-label">Total Pengiriman</div>
<div class="stat-value">{{ number_format($totalShipments,0,',','.') }}</div>
</div>

<div class="stat-card">
<div class="stat-icon"><i class="bi bi-clock"></i></div>
<div class="stat-label">Menunggu</div>
<div class="stat-value">{{ number_format($waitingShipments,0,',','.') }}</div>
</div>

<div class="stat-card">
<div class="stat-icon"><i class="bi bi-box-seam"></i></div>
<div class="stat-label">Dalam Pengiriman</div>
<div class="stat-value">{{ number_format($activeShipments,0,',','.') }}</div>
</div>

<div class="stat-card">
<div class="stat-icon"><i class="bi bi-check-circle"></i></div>
<div class="stat-label">Terkirim</div>
<div class="stat-value">{{ number_format($deliveredShipments,0,',','.') }}</div>
</div>

</section>

<section class="panel">

<h2 class="panel-title">Daftar Pengiriman</h2>

<form action="{{ route('admin.shipments.index') }}" method="GET" class="filters">

<input type="text" name="search" placeholder="Cari nomor pesanan, pelanggan, atau nomor resi..." value="{{ request('search') }}">

<select name="status">
<option value="">Semua Status</option>
@foreach(['waiting','processing','shipped','in_transit','delivered','failed'] as $status)
<option value="{{ $status }}" @selected(request('status')===$status)>
{{ ucfirst(str_replace('_',' ',$status)) }}
</option>
@endforeach
</select>

<button class="btn" type="submit"><i class="bi bi-search"></i> Filter</button>
<a class="btn-reset" href="{{ route('admin.shipments.index') }}">Reset</a>

</form>

<div class="table-wrap">
<table>
<thead>
<tr>
<th>NO.</th>
<th>NOMOR PESANAN</th>
<th>PELANGGAN</th>
<th>KURIR</th>
<th>NOMOR RESI</th>
<th>STATUS</th>
<th>AKSI</th>
</tr>
</thead>

<tbody>
@forelse($shipments as $index=>$shipment)
<tr>
<td>{{ $shipments->firstItem()+$index }}</td>
<td>
<a class="order-number" href="{{ route('admin.shipments.show',$shipment->id) }}">
{{ $shipment->order_number }}
</a>
</td>
<td>{{ $shipment->customer_name ?: $shipment->recipient_name }}</td>
<td>{{ $shipment->courier }}</td>
<td>{{ $shipment->tracking_number ?: '-' }}</td>
<td>
<span class="status {{ strtolower($shipment->shipping_status) }}">
{{ ucfirst(str_replace('_',' ',$shipment->shipping_status)) }}
</span>
</td>
<td>
<a class="detail" href="{{ route('admin.shipments.show',$shipment->id) }}">
Detail <i class="bi bi-arrow-right"></i>
</a>
</td>
</tr>
@empty
<tr>
<td colspan="7" class="empty">Belum ada data pengiriman.</td>
</tr>
@endforelse
</tbody>
</table>
</div>

<div class="pagination">{{ $shipments->links() }}</div>

</section>
</div>
</main>
</body>
</html>
