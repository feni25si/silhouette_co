
@extends('layouts.app')

@section('title', 'Keranjang Belanja | Silhouette & Co.')

@section('content')

<style>
    .cart-page {
        background: #faf7f3;
        min-height: 80vh;
        padding: 55px 0 80px;
    }

    .cart-title {
        font-family: 'Playfair Display', serif;
        color: #39332f;
        font-size: 36px;
        margin-bottom: 8px;
    }

    .cart-subtitle {
        color: #8b7b73;
        margin-bottom: 35px;
    }

    .cart-card {
        background: #fff;
        border: 1px solid #eee5df;
        border-radius: 14px;
        padding: 24px;
        margin-bottom: 18px;
    }

    .cart-product-image {
        width: 110px;
        height: 125px;
        object-fit: cover;
        border-radius: 10px;
        background: #f5eee9;
    }

    .cart-product-name {
        font-family: 'Playfair Display', serif;
        font-size: 20px;
        color: #39332f;
        margin-bottom: 8px;
    }

    .cart-detail {
        color: #8b7b73;
        font-size: 13px;
        margin-bottom: 5px;
    }

    .cart-price {
        color: #9b8178;
        font-weight: 600;
    }

    .quantity-input {
        width: 75px;
        border: 1px solid #ddd0c8;
        border-radius: 7px;
        padding: 6px;
        text-align: center;
    }

    .btn-update {
        background: #9b877d;
        color: white;
        border: none;
        border-radius: 7px;
        padding: 7px 12px;
        font-size: 12px;
    }

    .btn-delete {
        background: transparent;
        color: #b36f68;
        border: 1px solid #d9b9b3;
        border-radius: 7px;
        padding: 7px 12px;
        font-size: 12px;
    }

    .cart-summary {
        background: white;
        border: 1px solid #eee5df;
        border-radius: 14px;
        padding: 25px;
        position: sticky;
        top: 100px;
    }

    .btn-continue {
        display: block;
        text-align: center;
        color: #9b8178;
        border: 1px solid #d9b9b3;
        border-radius: 8px;
        padding: 11px;
        text-decoration: none;
        margin-top: 15px;
    }

    .empty-cart {
        background: white;
        border: 1px solid #eee5df;
        border-radius: 14px;
        padding: 65px 20px;
        text-align: center;
    }

    .empty-cart i {
        font-size: 55px;
        color: #d9b9b3;
    }

    @media (max-width: 767px) {
        .cart-title {
            font-size: 29px;
        }

        .cart-product-image {
            width: 85px;
            height: 105px;
        }
    }
</style>

<div class="cart-page">
    <div class="container">

        <h1 class="cart-title">Keranjang Belanja</h1>
        <p class="cart-subtitle">
            Periksa kembali pilihan produk sebelum melanjutkan.
        </p>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        @if($cart && $cart->items->isNotEmpty())

            @php
                $total = $cart->items->sum(function ($item) {
                    return $item->price * $item->quantity;
                });
            @endphp

            <div class="row g-4">

                <div class="col-lg-8">

                    @foreach($cart->items as $item)
                        <div class="cart-card">

                            <div class="row align-items-center g-3">

                                <div class="col-auto">
                                    @if($item->catalog && $item->catalog->image)
                                        <img
                                            src="{{ asset('storage/' . $item->catalog->image) }}"
                                            alt="{{ $item->catalog->name }}"
                                            class="cart-product-image">
                                    @else
                                        <div class="cart-product-image d-flex align-items-center justify-content-center">
                                            <i class="bi bi-image text-secondary fs-2"></i>
                                        </div>
                                    @endif
                                </div>

                                <div class="col">

                                    <h5 class="cart-product-name">
                                        {{ $item->catalog->name ?? 'Produk tidak tersedia' }}
                                    </h5>

                                    @if($item->color)
                                        <p class="cart-detail">
                                            Warna: {{ $item->color->color_name }}
                                        </p>
                                    @endif

                                    @if($item->sizeChart)
                                        <p class="cart-detail">
                                            Ukuran: {{ $item->sizeChart->size_label }} (Standar)
                                        </p>

                                    @elseif($item->custom_measurements)
                                        <div class="cart-detail mb-2">
                                            <strong>Ukuran Sendiri:</strong>

                                            <ul class="mb-0 mt-1 ps-3">
                                                @foreach($item->custom_measurements as $measurementName => $measurementValue)
                                                    @php
                                                        $measurement = $item->catalog
                                                            ->measurements
                                                            ->firstWhere('measurement_name', $measurementName);
                                                    @endphp

                                                    <li>
                                                        {{ $measurement->measurement_label ?? str_replace('_', ' ', ucfirst($measurementName)) }}:
                                                        {{ $measurementValue }} cm
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif

                                    <p class="cart-price mb-3">
                                        Rp{{ number_format($item->price, 0, ',', '.') }}
                                    </p>

                                    <div class="d-flex flex-wrap align-items-center gap-2">

                                        <form action="{{ route('cart.update', $item->id) }}"
                                              method="POST"
                                              class="d-flex align-items-center gap-2">
                                            @csrf
                                            @method('PUT')

                                            <input
                                                type="number"
                                                name="quantity"
                                                value="{{ $item->quantity }}"
                                                min="1"
                                                max="99"
                                                class="quantity-input"
                                                required>

                                            <button type="submit" class="btn-update">
                                                Perbarui
                                            </button>
                                        </form>

                                        <form action="{{ route('cart.destroy', $item->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Hapus produk ini dari keranjang?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn-delete">
                                                <i class="bi bi-trash"></i>
                                                Hapus
                                            </button>
                                        </form>

                                    </div>

                                </div>

                            </div>

                        </div>
                    @endforeach

                </div>

                <div class="col-lg-4">

                    <div class="cart-summary">

                        <h5 class="cart-product-name mb-4">
                            Ringkasan Belanja
                        </h5>

                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Jumlah produk</span>
                            <span>{{ $cart->items->sum('quantity') }}</span>
                        </div>

                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Subtotal</span>
                            <strong>
                                Rp{{ number_format($total, 0, ',', '.') }}
                            </strong>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between mb-3">
                            <strong>Total</strong>
                            <strong class="cart-price">
                                Rp{{ number_format($total, 0, ',', '.') }}
                            </strong>
                        </div>

                        <p class="cart-detail">
                            Biaya pengiriman dan pembayaran akan dihitung pada tahap checkout.
                        </p>

                        <a href="{{ route('checkout.index') }}"
                        class="btn w-100"
                        style="background: #9b877d; color: white; padding: 13px; border-radius: 9px;">
                            Lanjut ke Checkout
                        </a>

                        <a href="{{ route('catalog.index') }}" class="btn-continue">
                            Lanjut Belanja
                        </a>

                    </div>

                </div>

            </div>

        @else

            <div class="empty-cart">
                <i class="bi bi-bag"></i>

                <h4 class="cart-product-name mt-3">
                    Keranjang Masih Kosong
                </h4>

                <p class="text-muted">
                    Yuk, temukan produk yang kamu sukai!
                </p>

                <a href="{{ route('catalog.index') }}"
                   class="btn mt-3"
                   style="background:#d9b9b3; color:#39332f; padding:11px 25px;">
                    Jelajahi Katalog
                </a>
            </div>

        @endif

    </div>
</div>

@endsection
