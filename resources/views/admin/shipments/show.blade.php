
@extends('admin.layouts.velora')
@section('title','Detail Pengiriman')
@section('content')

<a class="back" href="{{ route('admin.shipments.index') }}"><i class="bi bi-arrow-left"></i> Kembali ke Pengiriman</a>
<div class="heading">
<h1>Detail Pengiriman</h1>
<p>Periksa informasi pesanan dan perbarui status pengiriman.</p>
</div>

@if(session('success'))
<div class="alert">{{ session('success') }}</div>
@endif

<section class="panel">
<h2>Informasi Pesanan</h2>
<div class="info-grid">
<div class="info"><small>Nomor Pesanan</small><strong>{{ $shipment->order_number }}</strong></div>
<div class="info"><small>Pelanggan</small><strong>{{ $shipment->customer_name ?: $shipment->recipient_name }}</strong></div>
<div class="info"><small>Nomor Telepon</small><strong>{{ $shipment->recipient_phone ?: '-' }}</strong></div>
<div class="info"><small>Kurir</small><strong>{{ $shipment->courier ?: '-' }}</strong></div>
<div class="info"><small>Layanan</small><strong>{{ $shipment->service ?: '-' }}</strong></div>
<div class="info"><small>Nomor Resi</small><strong>{{ $shipment->tracking_number ?: '-' }}</strong></div>
<div class="info"><small>Alamat Pengiriman</small><strong>{{ $shipment->shipping_address ?: '-' }}</strong></div>
<div class="info"><small>Status Saat Ini</small><strong><span class="status {{ strtolower($shipment->shipping_status) }}">{{ ucfirst(str_replace('_',' ',$shipment->shipping_status)) }}</span></strong></div>
</div>
</section>

<section class="panel">
<h2>Perbarui Informasi Pengiriman</h2>
@if($errors->any())
<div class="errors">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>
@endif
<form method="POST" action="{{ route('admin.shipments.updateStatus',$shipment->id) }}">
@csrf
@method('PATCH')
<div class="form-grid">
<div class="field"><label>Nama Kurir</label><input name="courier" maxlength="100" required value="{{ old('courier',$shipment->courier) }}"></div>
<div class="field"><label>Layanan Pengiriman</label><input name="service" maxlength="100" value="{{ old('service',$shipment->service) }}"></div>
<div class="field"><label>Nomor Resi</label><input name="tracking_number" maxlength="150" value="{{ old('tracking_number',$shipment->tracking_number) }}"></div>
<div class="field"><label>Status Pengiriman</label>
<select name="shipping_status" required>
@foreach(['waiting','processing','shipped','in_transit','delivered','failed'] as $status)
<option value="{{ $status }}" @selected(old('shipping_status',$shipment->shipping_status)===$status)>{{ ucfirst(str_replace('_',' ',$status)) }}</option>
@endforeach
</select>
</div>
</div>
<button class="btn" type="submit"><i class="bi bi-save"></i> Simpan Perubahan</button>
</form>
</section>
@endsection
