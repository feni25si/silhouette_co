
@extends('layouts.app')

@section('title', 'Pesanan Saya | Silhouette & Co.')

@section('content')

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

    .order-card {
        background: #fff;
        border: 1px solid #eee5df;
        border-radius: 14px;
        padding: 24px;
        margin-bottom: 20px;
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
        margin: 18px 0;
    }

    .order-label {
        font-size: 12px;
        color: #95877f;
        margin-bottom: 5px;
    }

    .order-value {
        font-size: 14px;
        font-weight: 600;
        color: #514740;
    }

    .order-total {
        font-size: 17px;
        font-weight: 700;
        color: #39332f;
    }

    .status-badge {
        display: inline-block;
        padding: 7px 13px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 600;
        background: #f5eee9;
        color: #8d756a;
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
        padding: 55px 25px;
        text-align: center;
        border: 1px solid #eee5df;
    }
</style>

<section class="orders-page">
    <div class="container">

        <div class="mb-4">
            <h1 class="orders-title">Pesanan Saya</h1>
            <p class="text-muted">
                Pantau pesanan dan proses pre-order kamu di sini.
            </p>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @forelse ($orders as $order)

            <div class="order-card">

                <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                    <div>
                        <div class="order-number">
                            {{ $order->order_number }}
                        </div>

                        <div class="order-date mt-1">
                            {{ $order->created_at->format('d M Y, H:i') }}
                        </div>
                    </div>

                    <span class="status-badge">
                        {{ ucfirst(str_replace('_', ' ', $order->order_status)) }}
                    </span>
                </div>

                <div class="order-divider"></div>

                <div class="row g-3">

                    <div class="col-md-4">
                        <div class="order-label">Jumlah Produk</div>
                        <div class="order-value">
                            {{ $order->items->sum('quantity') }} item
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="order-label">Total Pesanan</div>
                        <div class="order-total">
                            Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="order-label">Pembayaran DP 50%</div>
                        <div class="order-value">
                            Rp{{ number_format($order->dp_amount, 0, ',', '.') }}
                        </div>
                    </div>

                </div>

                <div class="order-divider"></div>

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

                    <div>
                        <div class="order-label">Status Pembayaran</div>

                        <span class="status-badge">
                            {{ ucfirst(str_replace('_', ' ', $order->payment_status)) }}
                        </span>
                    </div>

                    <a href="{{ route('customer.orders.show', $order->id) }}"
                       class="btn-order-detail">
                        Lihat Detail Pesanan &rarr;
                    </a>

                </div>

            </div>

        @empty

            <div class="empty-orders">
                <h5 class="mb-2" style="font-family: 'Playfair Display', serif;">
                    Belum Ada Pesanan
                </h5>

                <p class="text-muted mb-4">
                    Kamu belum memiliki pesanan. Yuk, temukan desain favoritmu!
                </p>

                <a href="{{ route('catalog.index') }}"
                   class="btn-order-detail">
                    Lihat Katalog
                </a>
            </div>

        @endforelse

    </div>
</section>

@endsection
