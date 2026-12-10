@extends('admin.layouts.velora')

@section('content')
<div class="container-fluid py-3">

    <div class="mb-4">
        <h2 class="fw-bold mb-1">Manajemen Ulasan</h2>
        <p class="text-muted mb-0">Kelola ulasan pelanggan VELORA.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <div class="text-muted small">Total Ulasan</div>
                    <div class="fs-3 fw-bold">
                        {{ number_format($totalReviews) }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <div class="text-muted small">Menunggu Persetujuan</div>
                    <div class="fs-3 fw-bold text-warning">
                        {{ number_format($pendingReviews) }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <div class="text-muted small">Disetujui</div>
                    <div class="fs-3 fw-bold text-success">
                        {{ number_format($approvedReviews) }}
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
                        class="form-control"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari pelanggan, produk, atau isi ulasan..."
                    >
                </div>

                <div class="col-md-3">
                    <select class="form-select" name="status">
                        <option value="">Semua status</option>
                        <option value="pending" @selected(request('status') === 'pending')>
                            Menunggu
                        </option>
                        <option value="approved" @selected(request('status') === 'approved')>
                            Disetujui
                        </option>
                    </select>
                </div>

                <div class="col-md-3 d-flex gap-2">
                    <button class="btn btn-danger flex-fill">Filter</button>
                    <a href="{{ route('admin.reviews.index') }}" class="btn btn-light">
                        Reset
                    </a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Pelanggan</th>
                            <th>Produk</th>
                            <th>Rating</th>
                            <th>Ulasan</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                    @forelse($reviews as $review)
                        <tr>
                            <td class="fw-semibold">
                                {{ $review->customer_name ?? 'Pelanggan' }}
                            </td>

                            <td>{{ $review->product_name ?? '-' }}</td>

                            <td class="text-warning">
                                {{ str_repeat('★', (int) $review->rating) }}
                                <span class="text-muted">
                                    {{ str_repeat('☆', max(0, 5 - (int) $review->rating)) }}
                                </span>
                            </td>

                            <td>
                                {{ \Illuminate\Support\Str::limit($review->comment, 65) }}
                            </td>

                            <td>
                                <span class="badge rounded-pill {{ $review->is_approved ? 'text-bg-success' : 'text-bg-warning' }}">
                                    {{ $review->is_approved ? 'Disetujui' : 'Menunggu' }}
                                </span>
                            </td>

                            <td class="text-end">
                                <a
                                    href="{{ route('admin.reviews.show', $review->id) }}"
                                    class="btn btn-sm btn-outline-danger"
                                >
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-5">
                                Belum ada ulasan.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            {{ $reviews->links() }}

        </div>
    </div>
</div>
@endsection