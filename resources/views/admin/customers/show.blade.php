
@extends('admin.layouts.velora')

@section('content')
<div class="container-fluid py-3">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Detail Pelanggan</h4>
            <p class="text-muted mb-0">Informasi akun pelanggan VELORA.</p>
        </div>

        <a href="{{ route('admin.customers.index') }}"
           class="btn btn-light rounded-3">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row g-4">

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body text-center p-4">

                    @if($customer->profile_image)
                        <img src="{{ asset('storage/'.$customer->profile_image) }}"
                             class="rounded-circle mb-3"
                             style="width:100px;height:100px;object-fit:cover;">
                    @else
                        <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center"
                             style="width:100px;height:100px;background:#fce7f3;color:#be185d;">
                            <i class="bi bi-person fs-1"></i>
                        </div>
                    @endif

                    <h5 class="fw-bold mb-1">{{ $customer->name }}</h5>
                    <p class="text-muted mb-3">{{ $customer->email }}</p>

                    @if($customer->is_active)
                        <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2">
                            Akun Aktif
                        </span>
                    @else
                        <span class="badge bg-danger-subtle text-danger rounded-pill px-3 py-2">
                            Akun Nonaktif
                        </span>
                    @endif

                    <hr>

                    <div class="text-start">
                        <p class="text-muted small mb-1">ID Pelanggan</p>
                        <p class="fw-semibold">#{{ $customer->id }}</p>

                        <p class="text-muted small mb-1">Nomor Telepon</p>
                        <p class="fw-semibold">{{ $customer->phone ?: '-' }}</p>

                        <p class="text-muted small mb-1">Tanggal Bergabung</p>
                        <p class="fw-semibold">
                            {{ $customer->created_at
                                ? \Carbon\Carbon::parse($customer->created_at)->format('d M Y H:i')
                                : '-' }}
                        </p>

                        <p class="text-muted small mb-1">Verifikasi Email</p>
                        <p class="fw-semibold">
                            {{ $customer->email_verified_at ? 'Terverifikasi' : 'Belum diverifikasi' }}
                        </p>
                    </div>

                </div>
            </div>
        </div>

        <div class="col-lg-8">

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body p-4">
                            <p class="text-muted mb-2">Total Pesanan</p>
                            <h3 class="fw-bold mb-0">{{ $orderCount }}</h3>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body p-4">
                            <p class="text-muted mb-2">Total Nilai Pesanan</p>
                            <h3 class="fw-bold mb-0" style="color:#be185d;">
                                Rp {{ number_format($totalSpent, 0, ',', '.') }}
                            </h3>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">

                    <h5 class="fw-bold mb-2">Pengaturan Status Akun</h5>
                    <p class="text-muted">
                        Aktifkan atau nonaktifkan akses pelanggan ke akun VELORA.
                    </p>

                    <form method="POST"
                          action="{{ route('admin.customers.updateStatus', $customer->id) }}"
                          onsubmit="return confirm('Yakin ingin mengubah status akun pelanggan ini?')">

                        @csrf
                        @method('PATCH')

                        <input type="hidden" name="is_active"
                               value="{{ $customer->is_active ? 0 : 1 }}">

                        @if($customer->is_active)
                            <button type="submit" class="btn btn-danger rounded-3">
                                <i class="bi bi-person-x me-1"></i>
                                Nonaktifkan Akun
                            </button>
                        @else
                            <button type="submit" class="btn btn-success rounded-3">
                                <i class="bi bi-person-check me-1"></i>
                                Aktifkan Akun
                            </button>
                        @endif

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection
@section('title', 'Detail Pelanggan')
@section('page-heading', 'Detail Pelanggan')