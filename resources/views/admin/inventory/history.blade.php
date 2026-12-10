@extends('admin.layouts.velora')

@section('content')
<div class="container-fluid py-3">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Riwayat Pergerakan Stok</h2>
            <p class="text-muted mb-0">
                Catatan penambahan dan pengurangan stok.
            </p>
        </div>

        <a href="{{ route('admin.inventory.index') }}" class="btn btn-light">
            Kembali ke Stok
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>Tanggal</th>
                            <th>Produk</th>
                            <th>Varian</th>
                            <th>Jenis</th>
                            <th>Jumlah</th>
                            <th>Admin</th>
                            <th>Catatan</th>
                        </tr>
                    </thead>

                    <tbody>
                    @forelse($movements as $movement)
                        <tr>
                            <td>
                                {{ \Carbon\Carbon::parse($movement->created_at)->format('d M Y H:i') }}
                            </td>

                            <td>{{ $movement->product_name ?? '-' }}</td>
                            <td>{{ $movement->variant_name ?? '-' }}</td>

                            <td>
                                <span class="badge {{ in_array($movement->movement_type, ['in', 'increase']) ? 'text-bg-success' : 'text-bg-warning' }}">
                                    {{ $movement->movement_type }}
                                </span>
                            </td>

                            <td class="fw-bold">
                                {{ number_format($movement->quantity) }}
                            </td>

                            <td>{{ $movement->admin_name ?? 'Admin' }}</td>
                            <td>{{ $movement->description ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">
                                Belum ada riwayat perubahan stok.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>

                </table>
            </div>

            {{ $movements->links() }}

        </div>
    </div>
</div>
@endsection