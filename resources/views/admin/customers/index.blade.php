
@extends('admin.layouts.velora')

@section('content')
<div class="container-fluid py-3">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Pengelolaan Pelanggan</h4>
            <p class="text-muted mb-0">Kelola seluruh akun pelanggan VELORA.</p>
        </div>
        <span class="badge rounded-pill px-3 py-2"
              style="background:#fce7f3;color:#be185d;">
            <i class="bi bi-people me-1"></i> Data Pelanggan
        </span>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted mb-2">Total Pelanggan</p>
                            <h3 class="fw-bold mb-0">{{ number_format($totalCustomers) }}</h3>
                        </div>
                        <div class="rounded-3 p-3"
                             style="background:#fce7f3;color:#db2777;">
                            <i class="bi bi-people fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted mb-2">Pelanggan Aktif</p>
                            <h3 class="fw-bold text-success mb-0">
                                {{ number_format($activeCustomers) }}
                            </h3>
                        </div>
                        <div class="rounded-3 p-3 bg-success-subtle text-success">
                            <i class="bi bi-person-check fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted mb-2">Pelanggan Nonaktif</p>
                            <h3 class="fw-bold text-danger mb-0">
                                {{ number_format($inactiveCustomers) }}
                            </h3>
                        </div>
                        <div class="rounded-3 p-3 bg-danger-subtle text-danger">
                            <i class="bi bi-person-x fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            <form method="GET" action="{{ route('admin.customers.index') }}"
                  class="row g-2 mb-4">

                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text bg-white">
                            <i class="bi bi-search text-muted"></i>
                        </span>
                        <input type="text" name="search"
                               class="form-control"
                               placeholder="Cari nama, email, atau nomor telepon..."
                               value="{{ request('search') }}">
                    </div>
                </div>

                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="1" @selected(request('status') === '1')>
                            Aktif
                        </option>
                        <option value="0" @selected(request('status') === '0')>
                            Nonaktif
                        </option>
                    </select>
                </div>

                <div class="col-md-3 d-flex gap-2">
                    <button class="btn text-white flex-fill"
                            style="background:#c02670;">
                        <i class="bi bi-search me-1"></i> Cari
                    </button>
                    <a href="{{ route('admin.customers.index') }}"
                       class="btn btn-light">
                        Reset
                    </a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr class="text-muted small">
                            <th>Pelanggan</th>
                            <th>Email</th>
                            <th>Telepon</th>
                            <th>Tanggal Bergabung</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                    @forelse($customers as $customer)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    @if($customer->profile_image)
                                        <img src="{{ asset('storage/'.$customer->profile_image) }}"
                                             class="rounded-circle"
                                             style="width:42px;height:42px;object-fit:cover;">
                                    @else
                                        <div class="rounded-circle d-flex align-items-center justify-content-center"
                                             style="width:42px;height:42px;background:#fce7f3;color:#be185d;">
                                            <i class="bi bi-person"></i>
                                        </div>
                                    @endif

                                    <div>
                                        <div class="fw-semibold">
                                            {{ $customer->name }}
                                        </div>
                                        <small class="text-muted">
                                            ID #{{ $customer->id }}
                                        </small>
                                    </div>
                                </div>
                            </td>

                            <td>{{ $customer->email }}</td>
                            <td>{{ $customer->phone ?: '-' }}</td>

                            <td>
                                {{ $customer->created_at
                                    ? \Carbon\Carbon::parse($customer->created_at)->format('d M Y')
                                    : '-' }}
                            </td>

                            <td>
                                @if($customer->is_active)
                                    <span class="badge rounded-pill bg-success-subtle text-success px-3">
                                        Aktif
                                    </span>
                                @else
                                    <span class="badge rounded-pill bg-danger-subtle text-danger px-3">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            <td class="text-end">
                                <a href="{{ route('admin.customers.show', $customer->id) }}"
                                   class="btn btn-sm rounded-3"
                                   style="background:#fce7f3;color:#be185d;">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-people fs-1 d-block mb-2"></i>
                                Belum ada data pelanggan.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $customers->links() }}
            </div>

        </div>
    </div>
</div>
@endsection
@section('title', 'Pelanggan')
@section('page-heading', 'Pengelolaan Pelanggan')