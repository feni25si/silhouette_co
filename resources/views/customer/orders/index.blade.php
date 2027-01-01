
@extends('layouts.app')

@section('title', 'Pesanan Saya | Silhouette & Co.')

@section('content')

@php
    $orderStatuses = [
        'pending' => 'Menunggu Konfirmasi',
        'confirmed' => 'Pesanan Dikonfirmasi',
        'processing' => 'Sedang Diproses',
        'in_production' => 'Sedang Dijahit',
        'shipped' => 'Sedang Dikirim',
        'ready_for_pickup' => 'Siap Diambil',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
    ];

    $paymentStatuses = [
        'pending' => 'Menunggu Pembayaran',
        'unpaid' => 'Belum Dibayar',
        'partially_paid' => 'Dibayar Sebagian',
        'paid' => 'Lunas',
        'rejected' => 'Pembayaran Ditolak',
    ];

    $statusStyles = [
        'pending' => 'status-pending',
        'confirmed' => 'status-confirmed',
        'processing' => 'status-processing',
        'in_production' => 'status-processing',
        'shipped' => 'status-shipped',
        'ready_for_pickup' => 'status-confirmed',
        'completed' => 'status-completed',
        'cancelled' => 'status-cancelled',
    ];
@endphp

<style>
    .orders-page {
        background: #faf7f3;
        min-height: 100vh;
        padding: 55px 0 80px;
    }

    .orders-title {
        font-family: 'Playfair Display', serif;
        font-size: 34px;
        color: #39332f;
    }

    .orders-subtitle {
        color: #8d817a;
        font-size: 14px;
    }

    .order-card {
        background: #fff;
        border: 1px solid #eee5df;
        border-radius: 16px;
        padding: 25px;
        margin-bottom: 20px;
        transition: .2s ease;
    }

    .order-card:hover {
        box-shadow: 0 8px 25px rgba(57, 51, 47, .06);
    }

    .order-number {
        font-weight: 700;
        color: #39332f;
        font-size: 15px;
    }

    .order-date {
        color: #9b877d;
        font-size: 13px;
    }

    .order-divider {
        border-top: 1px solid #eee8e3;
        margin: 20px 0;
    }

    .order-label {
        font-size: 12px;
        color: #95877f;
        margin-bottom: 6px;
    }

    .order-value {
        font-size: 14px;
        font-weight: 600;
        color: #514740;
    }

    .order-total {
        font-size: 18px;
        font-weight: 700;
        color: #39332f;
    }

    .status-badge {
        display: inline-block;
        padding: 7px 13px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 600;
    }

    .status-pending {
        background: #fff3cd;
        color: #856404;
    }

    .status-confirmed {
        background: #e5f1e8;
        color: #477451;
    }

    .status-processing {
        background: #e9e5f4;
        color: #68558c;
    }

    .status-shipped {
        background: #e2eff8;
        color: #3d6e91;
    }

    .status-completed {
        background: #dcefe6;
        color: #367653;
    }

    .status-cancelled {
        background: #f8e4e1;
        color: #a34f45;
    }

    .btn-order-detail {
        display: inline-block;
        background: #9b877d;
        color: #fff;
        padding: 10px 19px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 13px;
        transition: .2s;
    }

    .btn-order-detail:hover {
        background: #806d64;
        color: #fff;
    }

    .empty-orders {
        background: #fff;
        border-radius: 15px;
        padding: 60px 25px;
        text-align: center;
        border: 1px solid #eee5df;
    }

    .empty-icon {
        width: 75px;
        height: 75px;
        border-radius: 50%;
        background: #f5eee9;
        color: #9b877d;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 32px;
        margin: 0 auto 20px;
    }

    @media (max-width: 576px) {
        .orders-page {
            padding: 35px 0 60px;
        }

        .orders-title {
            font-size: 28px;
        }

        .order-card {
            padding: 18px;
        }
    }
</style>

<section class="orders-page">
    <div class="container">

        <!-- HEADER -->
        <div class="mb-4">
            <h1 class="orders-title">Pesanan Saya</h1>
            <p class="orders-subtitle">
                Pantau pesanan dan perkembangan pre-order kamu di sini.
            </p>
        </div>

        <!-- NOTIFIKASI -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- DAFTAR PESANAN -->
        @forelse ($orders as $order)

            @php
                $orderStatus = $order->order_status;
                $paymentStatus = $order->payment_status;

                $orderStatusLabel = $orderStatuses[$orderStatus]
                    ?? ucfirst(str_replace('_', ' ', $orderStatus));

                $paymentStatusLabel = $paymentStatuses[$paymentStatus]
                    ?? ucfirst(str_replace('_', ' ', $paymentStatus));

                $orderStatusClass = $statusStyles[$orderStatus]
                    ?? 'status-pending';

                $paymentStatusClass = $paymentStatus === 'paid'
                    ? 'status-completed'
                    : ($paymentStatus === 'rejected'
                        ? 'status-cancelled'
                        : 'status-pending');
            @endphp

            <div class="order-card">

                <!-- NOMOR DAN STATUS -->
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">

                    <div>
                        <div class="order-number">
                            <i class="bi bi-receipt me-1"></i>
                            {{ $order->order_number }}
                        </div>

                        <div class="order-date mt-2">
                            <i class="bi bi-calendar3 me-1"></i>
                            {{ $order->created_at->format('d M Y, H:i') }}
                        </div>
                    </div>

                    <span class="status-badge {{ $orderStatusClass }}">
                        {{ $orderStatusLabel }}
                    </span>

                </div>

                <div class="order-divider"></div>

                <!-- INFORMASI PESANAN -->
                <div class="row g-3">

                    <div class="col-6 col-md-3">
                        <div class="order-label">Jumlah Produk</div>
                        <div class="order-value">
                            {{ $order->items->sum('quantity') }} item
                        </div>
                    </div>

                    <div class="col-6 col-md-3">
                        <div class="order-label">Total Pesanan</div>
                        <div class="order-total">
                            Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                        </div>
                    </div>

                    <div class="col-6 col-md-3">
                        <div class="order-label">DP 50%</div>
                        <div class="order-value">
                            Rp{{ number_format($order->dp_amount, 0, ',', '.') }}
                        </div>
                    </div>

                    <div class="col-6 col-md-3">
                        <div class="order-label">Sisa Pembayaran</div>
                        <div class="order-value">
                            Rp{{ number_format($order->remaining_amount, 0, ',', '.') }}
                        </div>
                    </div>

                </div>

                <div class="order-divider"></div>

                <!-- PEMBAYARAN DAN DETAIL -->
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

                    <div>
                        <div class="order-label">Status Pembayaran</div>

                        <span class="status-badge {{ $paymentStatusClass }}">
                            {{ $paymentStatusLabel }}
                        </span>
                    </div>

                    <a href="{{ route('customer.orders.show', $order->id) }}"
                       class="btn-order-detail">
                        Lihat Detail Pesanan
                        <i class="bi bi-arrow-right ms-1"></i>
                    </a>

                </div>

            </div>

        @empty

            <!-- KOSONG -->
            <div class="empty-orders">

                <div class="empty-icon">
                    <i class="bi bi-bag"></i>
                </div>

                <h5 class="mb-2"
                    style="font-family: 'Playfair Display', serif; color: #39332f;">
                    Belum Ada Pesanan
                </h5>

                <p class="text-muted mb-4">
                    Kamu belum memiliki pesanan.
                    Yuk, temukan desain favoritmu di koleksi kami!
                </p>

                <a href="{{ route('catalog.index') }}"
                   class="btn-order-detail">
                    <i class="bi bi-shop me-1"></i>
                    Lihat Katalog
                </a>

            </div>

        @endforelse

    </div>
</section>

@endsection
