@extends('admin.layouts.velora')

@section('content')
<div class="container-fluid py-3">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Buat Notifikasi</h2>
            <p class="text-muted mb-0">
                Kirim pesan ke satu pelanggan atau seluruh pelanggan aktif.
            </p>
        </div>

        <a href="{{ route('admin.notifications.index') }}" class="btn btn-light">
            Kembali
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-4" style="max-width:780px">
        <div class="card-body p-4">

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form
                method="POST"
                action="{{ route('admin.notifications.store') }}"
            >
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Penerima</label>

                    <select name="recipient" class="form-select" required>
                        <option value="">Pilih penerima</option>

                        <option value="all" @selected(old('recipient') === 'all')>
                            Semua pelanggan aktif
                        </option>

                        @foreach($customers as $customer)
                            <option
                                value="{{ $customer->id }}"
                                @selected(old('recipient') == (string) $customer->id)
                            >
                                {{ $customer->name }} — {{ $customer->email }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Tipe Notifikasi
                    </label>

                    <select name="type" class="form-select" required>
                        <option value="info" @selected(old('type') === 'info')>
                            Informasi
                        </option>

                        <option value="promo" @selected(old('type') === 'promo')>
                            Promo
                        </option>

                        <option value="order" @selected(old('type') === 'order')>
                            Pesanan
                        </option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Judul</label>

                    <input
                        name="title"
                        value="{{ old('title') }}"
                        maxlength="150"
                        class="form-control"
                        required
                        placeholder="Contoh: Promo spesial VELORA"
                    >
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Isi Pesan</label>

                    <textarea
                        name="message"
                        rows="5"
                        maxlength="2000"
                        class="form-control"
                        required
                        placeholder="Tulis pesan untuk pelanggan..."
                    >{{ old('message') }}</textarea>
                </div>

                <button class="btn btn-danger px-4">
                    <i class="bi bi-send me-1"></i>
                    Kirim Notifikasi
                </button>

            </form>

        </div>
    </div>
</div>
@endsection