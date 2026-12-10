
@extends('admin.layouts.velora')
@section('title','Manajemen Retur')
@section('content')

<div class="heading">
<h1>Manajemen Retur</h1>
<p>Pantau dan kelola pengajuan retur serta pengembalian dana pelanggan VELORA.</p>
</div>

@if(session('success'))
<div class="alert"><i class="bi bi-check-circle"></i> {{ session('success') }}</div>
@endif

<section class="stats">
<div class="stat"><i class="bi bi-arrow-counterclockwise"></i><div class="stat-label">Total Pengajuan</div><div class="stat-value">{{ number_format($totalReturns,0,',','.') }}</div></div>
<div class="stat"><i class="bi bi-clock"></i><div class="stat-label">Menunggu</div><div class="stat-value">{{ number_format($pendingReturns,0,',','.') }}</div></div>
<div class="stat"><i class="bi bi-check-circle"></i><div class="stat-label">Disetujui</div><div class="stat-value">{{ number_format($approvedReturns,0,',','.') }}</div></div>
<div class="stat"><i class="bi bi-x-circle"></i><div class="stat-label">Ditolak</div><div class="stat-value">{{ number_format($rejectedReturns,0,',','.') }}</div></div>
</section>

<section class="panel">
<h2>Daftar Pengajuan Retur</h2>
<form action="{{ route('admin.returns.index') }}" method="GET" class="filters">
<input type="text" name="search" placeholder="Cari nomor pesanan atau nama pelanggan..." value="{{ request('search') }}">
<select name="status">
<option value="">Semua Status</option>
@foreach(['pending','approved','rejected','completed'] as $status)
<option value="{{ $status }}" @selected(request('status')===$status)>{{ ucfirst($status) }}</option>
@endforeach
</select>
<button class="btn" type="submit"><i class="bi bi-search"></i> Filter</button>
<a class="reset" href="{{ route('admin.returns.index') }}">Reset</a>
</form>

<div class="table-wrap">
<table>
<thead><tr><th>NO.</th><th>NOMOR PESANAN</th><th>PELANGGAN</th><th>ALASAN RETUR</th><th>STATUS</th><th>TANGGAL</th><th>AKSI</th></tr></thead>
<tbody>
@forelse($returns as $index=>$item)
<tr>
<td>{{ $returns->firstItem()+$index }}</td>
<td><a class="order-link" href="{{ route('admin.returns.show',$item->id) }}">{{ $item->order_number }}</a></td>
<td>{{ $item->customer_name ?: $item->recipient_name }}</td>
<td>{{ \Illuminate\Support\Str::limit($item->reason,55) }}</td>
<td><span class="status {{ strtolower($item->request_status) }}">{{ ucfirst($item->request_status) }}</span></td>
<td>{{ $item->created_at ? \Carbon\Carbon::parse($item->created_at)->format('d/m/Y') : '-' }}</td>
<td><a class="detail-link" href="{{ route('admin.returns.show',$item->id) }}">Detail →</a></td>
</tr>
@empty
<tr><td colspan="7" class="empty">Belum ada pengajuan retur.</td></tr>
@endforelse
</tbody>
</table>
</div>
<div class="pagination">{{ $returns->links() }}</div>
</section>
@endsection
