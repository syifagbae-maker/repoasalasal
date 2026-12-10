@extends('admin.layouts.velora')

@section('content')
<div class="container-fluid py-3">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Manajemen Stok</h2>
            <p class="text-muted mb-0">
                Pantau dan perbarui persediaan setiap varian produk.
            </p>
        </div>

        <a href="{{ route('admin.inventory.history') }}"
           class="btn btn-outline-danger">
            <i class="bi bi-clock-history me-1"></i>
            Riwayat Stok
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <div class="text-muted small">Varian Produk</div>
                    <div class="fs-3 fw-bold">
                        {{ number_format($totalVariants) }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <div class="text-muted small">Total Unit Stok</div>
                    <div class="fs-3 fw-bold">
                        {{ number_format($totalStock) }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <div class="text-muted small">Stok Menipis (≤ 5)</div>
                    <div class="fs-3 fw-bold text-danger">
                        {{ number_format($lowStock) }}
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body">

            <form method="GET" class="row g-2 mb-3">

                <div class="col-md-6">
                    <input
                        name="search"
                        class="form-control"
                        value="{{ request('search') }}"
                        placeholder="Cari nama produk, varian, atau SKU..."
                    >
                </div>

                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">Semua stok</option>
                        <option value="low" @selected(request('status') === 'low')>
                            Stok menipis
                        </option>
                        <option value="empty" @selected(request('status') === 'empty')>
                            Stok habis
                        </option>
                    </select>
                </div>

                <div class="col-md-3 d-flex gap-2">
                    <button class="btn btn-danger flex-fill">Cari</button>
                    <a href="{{ route('admin.inventory.index') }}" class="btn btn-light">
                        Reset
                    </a>
                </div>

            </form>

            <div class="table-responsive">
                <table class="table align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>Produk</th>
                            <th>Varian</th>
                            <th>SKU</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                    @forelse($variants as $variant)
                        <tr>
                            <td class="fw-semibold">
                                {{ $variant->product_name }}
                            </td>

                            <td>{{ $variant->variant_name }}</td>

                            <td>
                                {{ $variant->sku ?: $variant->product_sku ?: '-' }}
                            </td>

                            <td>
                                Rp {{ number_format($variant->price, 0, ',', '.') }}
                            </td>

                            <td class="fw-bold">
                                {{ number_format($variant->stock) }}
                            </td>

                            <td>
                                @if($variant->stock == 0)
                                    <span class="badge text-bg-danger">Habis</span>
                                @elseif($variant->stock <= 5)
                                    <span class="badge text-bg-warning">Menipis</span>
                                @else
                                    <span class="badge text-bg-success">Aman</span>
                                @endif
                            </td>

                            <td class="text-end">
                                <a
                                    href="{{ route('admin.inventory.edit', $variant->id) }}"
                                    class="btn btn-sm btn-outline-danger"
                                >
                                    Atur Stok
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">
                                Data varian produk belum tersedia.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>

                </table>
            </div>

            {{ $variants->links() }}

        </div>
    </div>
</div>
@endsection