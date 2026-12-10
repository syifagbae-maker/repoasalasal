@extends('admin.layouts.velora')

@section('content')
<div class="container-fluid py-3">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Detail Ulasan</h2>
            <p class="text-muted mb-0">
                Periksa ulasan sebelum ditampilkan kepada pelanggan.
            </p>
        </div>

        <a href="{{ route('admin.reviews.index') }}" class="btn btn-light">
            Kembali
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            <div class="row g-4">

                <div class="col-md-6">
                    <div class="text-muted small">Pelanggan</div>
                    <div class="fw-semibold">
                        {{ $review->customer_name ?? '-' }}
                    </div>
                    <div class="text-muted">
                        {{ $review->customer_email ?? '' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="text-muted small">Produk</div>
                    <div class="fw-semibold">
                        {{ $review->product_name ?? '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="text-muted small">Rating</div>
                    <div class="fs-4 text-warning">
                        {{ str_repeat('★', (int) $review->rating) }}
                        <span class="text-muted">
                            {{ str_repeat('☆', max(0, 5 - (int) $review->rating)) }}
                        </span>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="text-muted small">Tanggal</div>
                    <div>
                        {{ $review->created_at
                            ? \Carbon\Carbon::parse($review->created_at)->format('d M Y, H:i')
                            : '-' }}
                    </div>
                </div>

                <div class="col-12">
                    <div class="text-muted small mb-2">Isi Ulasan</div>
                    <div class="bg-light rounded-3 p-3">
                        {{ $review->comment ?: 'Tidak ada komentar.' }}
                    </div>
                </div>

                @if($review->image)
                    <div class="col-12">
                        <div class="text-muted small mb-2">Foto Ulasan</div>
                        <img
                            src="{{ asset('storage/' . $review->image) }}"
                            alt="Foto ulasan"
                            class="img-fluid rounded-3"
                            style="max-height:320px"
                        >
                    </div>
                @endif

            </div>

            <hr>

            <div class="d-flex flex-wrap gap-2">

                <form
                    method="POST"
                    action="{{ route('admin.reviews.updateApproval', $review->id) }}"
                >
                    @csrf
                    @method('PATCH')

                    <input
                        type="hidden"
                        name="is_approved"
                        value="{{ $review->is_approved ? 0 : 1 }}"
                    >

                    <button class="btn {{ $review->is_approved ? 'btn-outline-warning' : 'btn-success' }}">
                        {{ $review->is_approved ? 'Batalkan Persetujuan' : 'Setujui Ulasan' }}
                    </button>
                </form>

                <form
                    method="POST"
                    action="{{ route('admin.reviews.destroy', $review->id) }}"
                    onsubmit="return confirm('Yakin ingin menghapus ulasan ini?')"
                >
                    @csrf
                    @method('DELETE')

                    <button class="btn btn-outline-danger">
                        Hapus Ulasan
                    </button>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection