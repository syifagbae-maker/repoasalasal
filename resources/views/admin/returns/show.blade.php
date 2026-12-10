
@extends('admin.layouts.velora')
@section('title','Detail Retur')
@section('content')

<a class="back" href="{{ route('admin.returns.index') }}"><i class="bi bi-arrow-left"></i> Kembali ke Retur</a>
<div class="heading">
<h1>Detail Pengajuan Retur</h1>
<p>Tinjau alasan retur dan tentukan keputusan pengajuan pelanggan.</p>
</div>

@if(session('success'))
<div class="alert">{{ session('success') }}</div>
@endif

<section class="panel">
<h2>Informasi Pengajuan</h2>
<div class="info-grid">
<div class="info"><small>Nomor Pesanan</small><strong>{{ $return->order_number }}</strong></div>
<div class="info"><small>Pelanggan</small><strong>{{ $return->customer_name ?: $return->recipient_name }}</strong></div>
<div class="info"><small>Email Pelanggan</small><strong>{{ $return->customer_email ?: '-' }}</strong></div>
<div class="info"><small>Status Pengajuan</small><strong><span class="status {{ strtolower($return->request_status) }}">{{ ucfirst($return->request_status) }}</span></strong></div>
<div class="info"><small>Status Refund</small><strong>{{ ucfirst(str_replace('_',' ',$return->refund_status)) }}</strong></div>
<div class="info"><small>Nominal Refund</small><strong>Rp {{ number_format((float)$return->refund_amount,0,',','.') }}</strong></div>
<div class="info" style="grid-column:1/-1"><small>Alasan Retur</small><strong>{{ $return->reason }}</strong></div>
<div class="info" style="grid-column:1/-1"><small>Catatan Admin Sebelumnya</small><strong>{{ $return->admin_note ?: '-' }}</strong></div>
</div>

@if($return->evidence_image)
<div style="margin-top:18px">
<strong style="font-size:11px">Bukti Foto</strong>
<img src="{{ asset('storage/'.$return->evidence_image) }}" alt="Bukti retur" style="display:block;max-width:280px;max-height:280px;object-fit:contain;border-radius:12px;border:1px solid #f0dce6;margin-top:8px">
</div>
@endif
</section>

<section class="panel">
<h2>Proses Pengajuan Retur</h2>
@if($errors->any())
<div class="errors">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>
@endif

<form method="POST" action="{{ route('admin.returns.updateStatus',$return->id) }}">
@csrf
@method('PATCH')

<div class="form-grid">
<div class="field">
<label>Status Pengajuan</label>
<select name="request_status" required>
@foreach(['pending','approved','rejected','completed'] as $status)
<option value="{{ $status }}" @selected(old('request_status',$return->request_status)===$status)>{{ ucfirst($status) }}</option>
@endforeach
</select>
</div>

<div class="field">
<label>Status Pengembalian Dana</label>
<select name="refund_status" required>
@foreach(['not_requested','pending','processed','refunded','failed'] as $status)
<option value="{{ $status }}" @selected(old('refund_status',$return->refund_status)===$status)>{{ ucfirst(str_replace('_',' ',$status)) }}</option>
@endforeach
</select>
</div>

<div class="field">
<label>Nominal Pengembalian Dana (Rp)</label>
<input type="number" name="refund_amount" min="0" step="0.01" value="{{ old('refund_amount',$return->refund_amount) }}">
</div>
</div>

<div class="field">
<label>Catatan Admin</label>
<textarea name="admin_note" rows="4">{{ old('admin_note',$return->admin_note) }}</textarea>
</div>

<button class="btn" type="submit"><i class="bi bi-save"></i> Simpan Keputusan</button>
</form>
</section>
@endsection
