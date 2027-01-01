
@extends('layouts.admin')

@section('title', 'Manajemen Pesanan | Silhouette & Co.')

@section('content')

<div class="mb-4">
    <p class="text-uppercase small mb-2" style="letter-spacing: 2px; color: #9b877d;">
        Silhouette & Co. Administration
    </p>

    <h2 class="admin-page-title">Manajemen Pesanan</h2>

    <p class="text-muted">
        Kelola dan pantau seluruh pesanan pelanggan.
    </p>
</div>


{{-- Ringkasan Pesanan --}}
<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-3 h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 p-3" style="background: #f3e8e3;">
                    <i class="bi bi-bag-check fs-3" style="color: #9b877d;"></i>
                </div>

                <div>
                    <div class="text-muted small">Total Pesanan</div>
                    <h3 class="mb-0">{{ $totalOrders }}</h3>
                    <small class="text-muted">Seluruh pesanan masuk</small>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-3 h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 p-3" style="background: #fff3cd;">
                    <i class="bi bi-clock-history fs-3 text-warning"></i>
                </div>

                <div>
                    <div class="text-muted small">Menunggu Konfirmasi</div>
                    <h3 class="mb-0">{{ $pendingOrders }}</h3>
                    <small class="text-muted">Perlu diperiksa Admin</small>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-3 h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 p-3" style="background: #e2eaf5;">
                    <i class="bi bi-scissors fs-3 text-primary"></i>
                </div>

                <div>
                    <div class="text-muted small">Dalam Produksi</div>
                    <h3 class="mb-0">{{ $productionOrders }}</h3>
                    <small class="text-muted">Sedang diproses atau dijahit</small>
                </div>
            </div>
        </div>
    </div>

</div>


{{-- Pencarian dan Filter --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form action="{{ route('admin.orders.index') }}" method="GET">
            <div class="row g-3">
                <div class="col-md-7">
                    <label class="form-label">Cari Pesanan</label>
                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Nomor pesanan atau nama pelanggan..."
                        value="{{ request('search') }}"
                    >
                </div>

                <div class="col-md-3">
                    <label class="form-label">Status Pesanan</label>
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="pending" @selected(request('status') == 'pending')>Menunggu Konfirmasi</option>
                        <option value="confirmed" @selected(request('status') == 'confirmed')>Dikonfirmasi</option>
                        <option value="processing" @selected(request('status') == 'processing')>Diproses</option>
                        <option value="in_production" @selected(request('status') == 'in_production')>Dalam Produksi</option>
                        <option value="shipped" @selected(request('status') == 'shipped')>Dikirim</option>
                        <option value="ready_for_pickup" @selected(request('status') == 'ready_for_pickup')>Siap Diambil</option>
                        <option value="completed" @selected(request('status') == 'completed')>Selesai</option>
                        <option value="cancelled" @selected(request('status') == 'cancelled')>Dibatalkan</option>
                    </select>
                </div>

                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-dark w-100">
                        <i class="bi bi-search me-1"></i> Cari
                    </button>
                </div>
            </div>

            @if(request()->filled('search') || request()->filled('status'))
                <div class="mt-3">
                    <a href="{{ route('admin.orders.index') }}" class="text-muted small">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>
                        Reset Filter
                    </a>
                </div>
            @endif
        </form>
    </div>
</div>

{{-- Tabel Pesanan --}}
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <h5 class="mb-3">Daftar Pesanan</h5>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No. Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Tanggal</th>
                        <th>Total</th>
                        <th>Pengiriman</th>
                        <th>Status Pesanan</th>
                        <th>Status Pembayaran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td class="fw-semibold">
                                {{ $order->order_number }}
                            </td>

                            <td>
                                {{ $order->user->name ?? $order->recipient_name }}
                            </td>

                            <td>
                                {{ $order->created_at->format('d/m/Y') }}
                            </td>

                            <td>
                                Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                            </td>

                            <td>
                                @if($order->shipping_method === 'courier')
                                    Kurir
                                @else
                                    Ambil di Toko
                                @endif
                            </td>

                            <td>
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

                                <span class="badge text-bg-{{ $statusColors[$order->order_status] ?? 'secondary' }}">
                                    {{ $statusLabels[$order->order_status] ?? ucfirst($order->order_status) }}
                                </span>
                            </td>

                            <td>
                                <span class="badge text-bg-secondary">
                                    {{ ucfirst(str_replace('_', ' ', $order->payment_status)) }}
                                </span>
                            </td>

                            <td>
                                <a
                                    href="{{ route('admin.orders.show', $order->id) }}"
                                    class="btn btn-sm btn-outline-dark"
                                >
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                Belum ada pesanan ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $orders->links() }}
        </div>
    </div>
</div>

@endsection
