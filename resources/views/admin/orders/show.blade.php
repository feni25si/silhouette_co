
@extends('layouts.admin')

@section('title', 'Detail Pesanan | Silhouette & Co.')

@section('content')

@php
    $statusLabels = [
        'pending' => 'Menunggu Konfirmasi',
        'confirmed' => 'Dikonfirmasi',
        'processing' => 'Diproses',
        'in_production' => 'Dalam Produksi',
        'shipped' => 'Dikirim',
        'ready_for_pickup' => 'Siap Diambil',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
    ];

    $statusColors = [
        'pending' => 'warning',
        'confirmed' => 'info',
        'processing' => 'primary',
        'in_production' => 'primary',
        'shipped' => 'success',
        'ready_for_pickup' => 'success',
        'completed' => 'success',
        'cancelled' => 'danger',
    ];
@endphp

{{-- Header --}}
<div class="mb-4">
    <p class="text-uppercase small mb-2"
       style="letter-spacing: 2px; color: #9b877d;">
        Silhouette & Co. Administration
    </p>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h2 class="admin-page-title">Detail Pesanan</h2>
            <p class="text-muted mb-0">
                Informasi lengkap pesanan pelanggan.
            </p>
        </div>

        <a href="{{ route('admin.orders.index') }}"
           class="btn btn-outline-dark">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali
        </a>
    </div>
</div>

{{-- Informasi Utama --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-4">
        <div class="row g-3 align-items-center">
            <div class="col-md-6">
                <div class="text-muted small mb-1">Nomor Pesanan</div>
                <h5 class="mb-1">{{ $order->order_number }}</h5>

                <div class="text-muted small">
                    Dibuat pada
                    {{ $order->created_at->format('d F Y, H:i') }}
                </div>
            </div>

            <div class="col-md-3">
                <div class="text-muted small mb-2">Status Pesanan</div>
                <span class="badge text-bg-{{ $statusColors[$order->order_status] ?? 'secondary' }}">
                    {{ $statusLabels[$order->order_status] ?? ucfirst($order->order_status) }}
                </span>
            </div>

            <div class="col-md-3">
                <div class="text-muted small mb-2">Status Pembayaran</div>
                <span class="badge text-bg-secondary">
                    {{ ucfirst(str_replace('_', ' ', $order->payment_status)) }}
                </span>
            </div>
        </div>
    </div>
</div>


{{-- Form Ubah Status Pesanan --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-4">
        <h5 class="mb-3">
            <i class="bi bi-pencil-square me-2" style="color: #9b877d;"></i>
            Perbarui Status Pesanan
        </h5>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('admin.orders.update', $order->id) }}"
              method="POST">
            @csrf
            @method('PATCH')

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Status Pesanan</label>

                    <select name="order_status" class="form-select" required>
                        <option value="pending" @selected($order->order_status === 'pending')>
                            Menunggu Konfirmasi
                        </option>
                        <option value="confirmed" @selected($order->order_status === 'confirmed')>
                            Dikonfirmasi
                        </option>
                        <option value="processing" @selected($order->order_status === 'processing')>
                            Diproses
                        </option>
                        <option value="in_production" @selected($order->order_status === 'in_production')>
                            Dalam Produksi
                        </option>
                        <option value="shipped" @selected($order->order_status === 'shipped')>
                            Dikirim
                        </option>
                        <option value="ready_for_pickup" @selected($order->order_status === 'ready_for_pickup')>
                            Siap Diambil
                        </option>
                        <option value="completed" @selected($order->order_status === 'completed')>
                            Selesai
                        </option>
                        <option value="cancelled" @selected($order->order_status === 'cancelled')>
                            Dibatalkan
                        </option>
                    </select>

                    @error('order_status')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                @if($order->shipping_method === 'courier')
                    <div class="col-md-6">
                        <label class="form-label">Nama Kurir</label>
                        <input
                            type="text"
                            name="courier_name"
                            class="form-control"
                            value="{{ old('courier_name', $order->courier_name) }}"
                            placeholder="Contoh: JNE, J&T, SiCepat"
                        >
                        @error('courier_name')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Nomor Resi</label>
                        <input
                            type="text"
                            name="tracking_number"
                            class="form-control"
                            value="{{ old('tracking_number', $order->tracking_number) }}"
                            placeholder="Masukkan nomor resi"
                        >
                        @error('tracking_number')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                @endif
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-dark">
                    <i class="bi bi-save me-1"></i>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<div class="row g-4">

    {{-- Informasi Pelanggan --}}
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <h5 class="mb-3">
                    <i class="bi bi-person me-2" style="color: #9b877d;"></i>
                    Informasi Pelanggan
                </h5>

                <div class="mb-3">
                    <div class="text-muted small">Nama Pelanggan</div>
                    <div class="fw-semibold">
                        {{ $order->user->name ?? '-' }}
                    </div>
                </div>

                <div class="mb-3">
                    <div class="text-muted small">Nama Penerima</div>
                    <div>{{ $order->recipient_name }}</div>
                </div>

                <div class="mb-3">
                    <div class="text-muted small">Nomor Telepon</div>
                    <div>{{ $order->phone }}</div>
                </div>

                <div>
                    <div class="text-muted small">Alamat Pengiriman</div>
                    <div>
                        {{ $order->shipping_address ?: 'Tidak ada alamat pengiriman.' }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Informasi Pengiriman --}}
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <h5 class="mb-3">
                    <i class="bi bi-truck me-2" style="color: #9b877d;"></i>
                    Informasi Pengiriman
                </h5>

                <div class="mb-3">
                    <div class="text-muted small">Metode Pengiriman</div>
                    <div class="fw-semibold">
                        {{ $order->shipping_method === 'courier' ? 'Kurir' : 'Ambil di Toko' }}
                    </div>
                </div>

                @if($order->shipping_method === 'courier')
                    <div class="mb-3">
                        <div class="text-muted small">Nama Kurir</div>
                        <div>{{ $order->courier_name ?: 'Belum ditentukan' }}</div>
                    </div>

                    <div class="mb-3">
                        <div class="text-muted small">Nomor Resi</div>
                        <div>{{ $order->tracking_number ?: 'Belum tersedia' }}</div>
                    </div>
                @endif

                <div>
                    <div class="text-muted small">Catatan Pesanan</div>
                    <div>{{ $order->notes ?: 'Tidak ada catatan.' }}</div>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- Detail Produk --}}
<div class="card border-0 shadow-sm mt-4">
    <div class="card-body p-4">
        <h5 class="mb-3">
            <i class="bi bi-bag me-2" style="color: #9b877d;"></i>
            Detail Produk
        </h5>

        @forelse($order->items as $item)
            <div class="border rounded-3 p-3 mb-3">
                <div class="d-flex justify-content-between flex-wrap gap-2">
                    <div>
                        <h6 class="mb-1">{{ $item->product_name }}</h6>
                        <div class="text-muted small">
                            Jumlah: {{ $item->quantity }} pcs
                        </div>
                    </div>

                    <div class="text-end">
                        <div class="text-muted small">Subtotal Produk</div>
                        <strong>
                            Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                        </strong>
                    </div>
                </div>

                <hr>

                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="text-muted small">Warna</div>
                        <div>{{ $item->color_name ?: 'Tidak dipilih' }}</div>
                    </div>

                    <div class="col-md-4">
                        <div class="text-muted small">Jenis Ukuran</div>
                        <div>
                            {{ $item->size_type === 'custom' ? 'Ukuran Khusus' : 'Ukuran Standar' }}
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="text-muted small">Ukuran</div>
                        <div>
                            {{ $item->size_label ?: ($item->size_type === 'custom' ? 'Ukuran khusus' : '-') }}
                        </div>
                    </div>
                </div>

                @if($item->size_type === 'custom' && !empty($item->custom_measurements))
                    <div class="mt-3 p-3 rounded-3"
                         style="background: #faf7f2;">
                        <div class="fw-semibold mb-2">
                            Detail Ukuran Khusus
                        </div>

                        <div class="row g-2">
                            @foreach($item->custom_measurements as $measurement => $value)
                                <div class="col-md-4 col-6">
                                    <div class="text-muted small">
                                        {{ ucwords(str_replace('_', ' ', $measurement)) }}
                                    </div>
                                    <div class="fw-semibold">
                                        {{ is_scalar($value) ? $value : json_encode($value) }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="mt-3 text-muted small">
                    Harga satuan:
                    Rp{{ number_format($item->unit_price, 0, ',', '.') }}
                </div>
            </div>
        @empty
            <p class="text-muted text-center py-3 mb-0">
                Belum ada detail produk.
            </p>
        @endforelse
    </div>
</div>

{{-- Ringkasan Pembayaran --}}
<div class="row g-4 mt-1">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <h5 class="mb-3">
                    <i class="bi bi-receipt me-2" style="color: #9b877d;"></i>
                    Ringkasan Pembayaran
                </h5>

                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted">Subtotal</span>
                    <span>
                        Rp{{ number_format($order->subtotal, 0, ',', '.') }}
                    </span>
                </div>

                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted">Ongkos Kirim</span>
                    <span>
                        Rp{{ number_format($order->shipping_cost, 0, ',', '.') }}
                    </span>
                </div>

                <hr>

                <div class="d-flex justify-content-between mb-3">
                    <strong>Total Pesanan</strong>
                    <strong>
                        Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                    </strong>
                </div>

                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted">DP (50%)</span>
                    <span>
                        Rp{{ number_format($order->dp_amount, 0, ',', '.') }}
                    </span>
                </div>

                <div class="d-flex justify-content-between">
                    <span class="text-muted">Sisa Pembayaran</span>
                    <strong style="color: #9b877d;">
                        Rp{{ number_format($order->remaining_amount, 0, ',', '.') }}
                    </strong>
                </div>
            </div>
        </div>
    </div>

    {{-- Riwayat Pembayaran --}}
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <h5 class="mb-3">
                    <i class="bi bi-credit-card me-2" style="color: #9b877d;"></i>
                    Riwayat Pembayaran
                </h5>

                @forelse($order->payments as $payment)
                    <div class="border rounded-3 p-3 mb-3">
                        <div class="d-flex justify-content-between gap-2">
                            <strong>
                                {{ ucfirst(str_replace('_', ' ', $payment->payment_type)) }}
                            </strong>

                            <span class="badge text-bg-secondary">
                                {{ ucfirst($payment->status) }}
                            </span>
                        </div>

                        <div class="text-muted small mt-2">
                            Nomor: {{ $payment->payment_number }}
                        </div>

                        <div class="text-muted small">
                            Metode: {{ $payment->payment_method }}
                        </div>

                        <div class="mt-2 fw-semibold">
                            Rp{{ number_format($payment->amount, 0, ',', '.') }}
                        </div>

                        @if($payment->proof_image)
                            <div class="mt-3">
                                <a href="{{ asset('storage/' . $payment->proof_image) }}"
                                   target="_blank"
                                   class="btn btn-sm btn-outline-dark">
                                    <i class="bi bi-image me-1"></i>
                                    Lihat Bukti Pembayaran
                                </a>
                            </div>
                        @endif
                    </div>
                @empty
                    <p class="text-muted text-center py-3 mb-0">
                        Belum ada riwayat pembayaran.
                    </p>
                @endforelse
            </div>
        </div>
    </div>
</div>

@endsection
