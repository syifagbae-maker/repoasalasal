@extends('admin.layouts.velora')

@section('content')
<div class="container-fluid py-3">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Notifikasi</h2>
            <p class="text-muted mb-0">
                Kirim informasi dan promo kepada pelanggan VELORA.
            </p>
        </div>

        <a href="{{ route('admin.notifications.create') }}" class="btn btn-danger">
            <i class="bi bi-plus-lg me-1"></i>
            Buat Notifikasi
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row g-3 mb-4">

        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <div class="text-muted small">Total Notifikasi</div>
                    <div class="fs-3 fw-bold">
                        {{ number_format($totalNotifications) }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <div class="text-muted small">Belum Dibaca</div>
                    <div class="fs-3 fw-bold text-warning">
                        {{ number_format($unreadNotifications) }}
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body">

            <form method="GET" class="d-flex gap-2 mb-3">
                <input
                    name="search"
                    value="{{ request('search') }}"
                    class="form-control"
                    placeholder="Cari judul, isi, atau pelanggan..."
                >

                <button class="btn btn-danger">Cari</button>

                <a
                    href="{{ route('admin.notifications.index') }}"
                    class="btn btn-light"
                >
                    Reset
                </a>
            </form>

            <div class="table-responsive">
                <table class="table align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>Notifikasi</th>
                            <th>Pelanggan</th>
                            <th>Tipe</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                    @forelse($notifications as $notification)
                        <tr>

                            <td>
                                <div class="fw-semibold">
                                    {{ $notification->title }}
                                </div>

                                <div class="text-muted small">
                                    {{ \Illuminate\Support\Str::limit($notification->message, 75) }}
                                </div>
                            </td>

                            <td>
                                {{ $notification->customer_name ?? 'Pelanggan' }}
                            </td>

                            <td>
                                <span class="badge text-bg-light">
                                    {{ ucfirst($notification->type ?? 'info') }}
                                </span>
                            </td>

                            <td>
                                <span class="badge {{ $notification->is_read ? 'text-bg-success' : 'text-bg-warning' }}">
                                    {{ $notification->is_read ? 'Dibaca' : 'Belum dibaca' }}
                                </span>
                            </td>

                            <td>
                                {{ $notification->created_at
                                    ? \Carbon\Carbon::parse($notification->created_at)->format('d M Y H:i')
                                    : '-' }}
                            </td>

                            <td class="text-end">
                                <div class="d-inline-flex gap-1">

                                    @if(!$notification->is_read)
                                        <form
                                            method="POST"
                                            action="{{ route('admin.notifications.markAsRead', $notification->id) }}"
                                        >
                                            @csrf
                                            @method('PATCH')

                                            <button class="btn btn-sm btn-outline-success">
                                                Tandai dibaca
                                            </button>
                                        </form>
                                    @endif

                                    <form
                                        method="POST"
                                        action="{{ route('admin.notifications.destroy', $notification->id) }}"
                                        onsubmit="return confirm('Hapus notifikasi ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button class="btn btn-sm btn-outline-danger">
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-5">
                                Belum ada notifikasi.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>

                </table>
            </div>

            {{ $notifications->links() }}

        </div>
    </div>
</div>
@endsection