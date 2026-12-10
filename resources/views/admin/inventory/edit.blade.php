@extends('admin.layouts.velora')

@section('content')
<div class="container-fluid py-3">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Perbarui Stok</h2>
            <p class="text-muted mb-0">
                Perubahan stok otomatis dicatat pada riwayat.
            </p>
        </div>

        <a href="{{ route('admin.inventory.index') }}" class="btn btn-light">
            Kembali
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-4" style="max-width:720px">
        <div class="card-body p-4">

            <div class="mb-3">
                <div class="text-muted small">Produk</div>
                <div class="fw-bold fs-5">{{ $variant->product_name }}</div>
                <div class="text-muted">
                    {{ $variant->variant_name }} · SKU {{ $variant->sku ?: '-' }}
                </div>
            </div>

            <div class="alert alert-light border">
                Stok saat ini:
                <strong>{{ number_format($variant->stock) }} unit</strong>
            </div>

            <form
                method="POST"
                action="{{ route('admin.inventory.update', $variant->id) }}"
            >
                @csrf
                @method('PATCH')

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Jumlah stok baru
                    </label>

                    <input
                        type="number"
                        min="0"
                        name="stock"
                        class="form-control @error('stock') is-invalid @enderror"
                        value="{{ old('stock', $variant->stock) }}"
                        required
                    >

                    @error('stock')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Catatan perubahan (opsional)
                    </label>

                    <textarea
                        name="description"
                        rows="3"
                        class="form-control"
                        placeholder="Contoh: stok masuk dari supplier"
                    >{{ old('description') }}</textarea>
                </div>

                <button class="btn btn-danger px-4">
                    Simpan Perubahan
                </button>
            </form>

        </div>
    </div>
</div>
@endsection