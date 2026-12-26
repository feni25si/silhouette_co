
@extends('layouts.app')

@section('title', $catalog->name . ' | Silhouette & Co.')

@section('content')

@php
    $today = now()->toDateString();

    $isPromoActive = $catalog->is_promo
        && $catalog->discount_price !== null
        && (!$catalog->promo_start || $catalog->promo_start->toDateString() <= $today)
        && (!$catalog->promo_end || $catalog->promo_end->toDateString() >= $today);

    $displayPrice = $isPromoActive
        ? $catalog->discount_price
        : $catalog->price;

    $isCustom = strtolower($catalog->service_type ?? '') === 'custom';
@endphp

<style>
    .detail-page {
        background: #faf7f3;
        min-height: 100vh;
        padding: 55px 0 85px;
    }

    .detail-breadcrumb {
        font-size: 13px;
        color: #9b877d;
        margin-bottom: 30px;
    }

    .detail-breadcrumb a {
        color: #9b877d;
        text-decoration: none;
    }

    .detail-image-wrapper {
        background: #f1eae4;
        border-radius: 15px;
        overflow: hidden;
        min-height: 420px;
    }

    .detail-image {
        width: 100%;
        height: 500px;
        object-fit: cover;
    }

    .detail-no-image {
        min-height: 420px;
        display: flex;
        justify-content: center;
        align-items: center;
        color: #b5a49b;
        font-size: 65px;
    }

    .detail-category {
        color: #9b8178;
        font-size: 13px;
        letter-spacing: 2px;
        text-transform: uppercase;
        margin-bottom: 12px;
    }

    .detail-name {
        font-family: 'Playfair Display', serif;
        font-size: 38px;
        color: #39332f;
        margin-bottom: 18px;
    }

    .detail-price {
        color: #9b8178;
        font-size: 25px;
        font-weight: 600;
    }

    .detail-old-price {
        color: #aaa;
        text-decoration: line-through;
        font-size: 16px;
        margin-left: 8px;
    }

    .detail-description {
        color: #74675f;
        line-height: 1.8;
        margin: 25px 0;
    }

    .detail-info {
        border-top: 1px solid #e9ded7;
        border-bottom: 1px solid #e9ded7;
        padding: 18px 0;
        margin-bottom: 25px;
    }

    .detail-info p {
        color: #74675f;
        margin-bottom: 8px;
        font-size: 14px;
    }

    .detail-label {
        color: #39332f;
        font-weight: 600;
        margin-bottom: 10px;
        display: block;
    }

    .detail-select,
    .detail-input {
        border: 1px solid #ded1c9;
        border-radius: 8px;
        padding: 11px 13px;
        width: 100%;
        background: white;
        color: #39332f;
    }

    .detail-select:focus,
    .detail-input:focus {
        border-color: #b99b90;
        box-shadow: 0 0 0 3px rgba(217, 185, 179, .2);
        outline: none;
    }

    .btn-add-cart {
        background: #d9b9b3;
        color: #39332f;
        border: none;
        border-radius: 8px;
        padding: 13px 20px;
        font-weight: 600;
        width: 100%;
        transition: .2s;
    }

    .btn-add-cart:hover {
        background: #c9a39c;
        color: #39332f;
    }

    .detail-note {
        background: #f1eae4;
        border-radius: 8px;
        padding: 13px 15px;
        color: #796b63;
        font-size: 13px;
        line-height: 1.6;
    }

    .detail-error {
        color: #b34b4b;
        font-size: 13px;
        margin-top: 5px;
    }

    @media(max-width: 767px) {
        .detail-image {
            height: 350px;
        }

        .detail-name {
            font-size: 30px;
        }

        .detail-page {
            padding-top: 30px;
        }
    }
</style>

<div class="detail-page">
    <div class="container">

        <div class="detail-breadcrumb">
            <a href="{{ route('catalog.index') }}">Katalog</a>
            <span class="mx-2">/</span>
            <span>{{ $catalog->name }}</span>
        </div>

        <div class="row g-5">

            {{-- Foto Produk --}}
            <div class="col-lg-6">
                <div class="detail-image-wrapper">

                    @if($catalog->image)
                        <img
                            src="{{ asset('storage/' . $catalog->image) }}"
                            alt="{{ $catalog->name }}"
                            class="detail-image">
                    @else
                        <div class="detail-no-image">
                            <i class="bi bi-image"></i>
                        </div>
                    @endif

                </div>
            </div>

            {{-- Informasi Produk --}}
            <div class="col-lg-6">

                <div class="detail-category">
                    {{ $catalog->category }}
                </div>

                <h1 class="detail-name">
                    {{ $catalog->name }}
                </h1>

                {{-- Harga --}}
                @if($displayPrice !== null)
                    <div class="mb-3">

                        <span class="detail-price">
                            Rp{{ number_format((float) $displayPrice, 0, ',', '.') }}
                        </span>

                        @if($isPromoActive)
                            <span class="detail-old-price">
                                Rp{{ number_format((float) $catalog->price, 0, ',', '.') }}
                            </span>
                        @endif

                    </div>
                @else
                    <p class="text-muted">
                        Harga dapat dikonfirmasi melalui konsultasi.
                    </p>
                @endif

                {{-- Deskripsi --}}
                <div class="detail-description">
                    {{ $catalog->description ?: 'Produk dibuat dengan perhatian terhadap detail dan kenyamanan.' }}
                </div>

                {{-- Informasi Tambahan --}}
                <div class="detail-info">

                    @if($catalog->material)
                        <p>
                            <strong>Bahan:</strong>
                            {{ $catalog->material }}
                        </p>
                    @endif

                    @if($catalog->production_time)
                        <p>
                            <strong>Estimasi Pengerjaan:</strong>
                            {{ $catalog->production_time }}
                        </p>
                    @endif

                    <p>
                        <strong>Sistem Pemesanan:</strong>
                        Pre-order
                    </p>

                </div>

                {{-- Produk Custom --}}
                @if($isCustom)

                    <div class="detail-note mb-3">
                        <i class="bi bi-info-circle me-1"></i>
                        Produk custom memerlukan konsultasi terlebih dahulu.
                        Silakan hubungi kami untuk membahas desain, bahan,
                        ukuran, dan harga.
                    </div>

                    <a href="{{ route('booking.index') }}"
                       class="btn-add-cart d-block text-center text-decoration-none">
                        Konsultasi Jahit
                    </a>

                {{-- Produk Katalog Biasa --}}
                @else

                    @if($displayPrice !== null)

                        @auth

                            <form action="{{ route('cart.store') }}" method="POST">
                                @csrf

                                <input type="hidden"
                                       name="catalog_id"
                                       value="{{ $catalog->id }}">

                                {{-- Pilihan Warna --}}
                                @if($catalog->colors->isNotEmpty())
                                    <div class="mb-4">

                                        <label class="detail-label">
                                            Pilih Warna
                                        </label>

                                        <select name="catalog_color_id"
                                                class="detail-select"
                                                required>
                                            <option value="">-- Pilih Warna --</option>

                                            @foreach($catalog->colors as $color)
                                                <option value="{{ $color->id }}"
                                                    {{ old('catalog_color_id') == $color->id ? 'selected' : '' }}>
                                                    {{ $color->color_name }}
                                                </option>
                                            @endforeach

                                        </select>

                                        @error('catalog_color_id')
                                            <div class="detail-error">{{ $message }}</div>
                                        @enderror

                                    </div>
                                @endif

                                {{-- Pilihan Ukuran --}}
                                @if($catalog->sizeCharts->isNotEmpty())
                                    <div class="mb-4">

                                        <label class="detail-label">
                                            Pilih Ukuran
                                        </label>

                                        <select name="catalog_size_chart_id"
                                                class="detail-select"
                                                required>
                                            <option value="">-- Pilih Ukuran --</option>

                                            @foreach($catalog->sizeCharts as $size)
                                                <option value="{{ $size->id }}"
                                                    {{ old('catalog_size_chart_id') == $size->id ? 'selected' : '' }}>
                                                    {{ $size->size_label }}
                                                </option>
                                            @endforeach

                                        </select>

                                        @error('catalog_size_chart_id')
                                            <div class="detail-error">{{ $message }}</div>
                                        @enderror

                                    </div>
                                @endif

                                {{-- Jumlah --}}
                                <div class="mb-4">

                                    <label class="detail-label">
                                        Jumlah Produk
                                    </label>

                                    <input type="number"
                                           name="quantity"
                                           class="detail-input"
                                           value="{{ old('quantity', 1) }}"
                                           min="1"
                                           max="99"
                                           required>

                                    @error('quantity')
                                        <div class="detail-error">{{ $message }}</div>
                                    @enderror

                                </div>

                                <button type="submit" class="btn-add-cart">
                                    <i class="bi bi-bag-plus me-2"></i>
                                    Tambah ke Keranjang
                                </button>

                            </form>

                        @else

                            <div class="detail-note mb-3">
                                Silakan login terlebih dahulu untuk menambahkan
                                produk ke keranjang.
                            </div>

                            <a href="{{ route('login') }}"
                               class="btn-add-cart d-block text-center text-decoration-none">
                                Login untuk Membeli
                            </a>

                        @endauth

                    @else

                        <div class="detail-note">
                            Harga produk belum tersedia. Silakan hubungi kami
                            untuk informasi lebih lanjut.
                        </div>

                    @endif

                @endif

                <a href="{{ route('catalog.index') }}"
                   class="d-inline-block mt-4 text-decoration-none"
                   style="color:#9b8178;">
                    <i class="bi bi-arrow-left me-1"></i>
                    Kembali ke Katalog
                </a>

            </div>

        </div>
    </div>
</div>

@endsection
