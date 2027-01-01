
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

    $isReadyDesign = $catalog->service_type === 'ready_design';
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

    .size-option {
        border: 1px solid #ded1c9;
        border-radius: 9px;
        padding: 14px;
        background: #fff;
        margin-bottom: 12px;
        cursor: pointer;
        display: block;
    }

    .size-option:has(input:checked) {
        border-color: #b99b90;
        background: #f8efec;
    }

    .size-option input {
        accent-color: #9b8178;
        margin-right: 8px;
    }

    .measurement-panel {
        background: #fff;
        border: 1px solid #e9ded7;
        border-radius: 10px;
        padding: 18px;
        margin-top: 15px;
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
                    <p class="text-muted">Harga produk belum tersedia.</p>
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

                {{-- Produk Ready Design --}}
                @if($isReadyDesign)

                    @if($displayPrice !== null)

                        @auth

                            <form action="{{ route('cart.store') }}" method="POST" id="addCartForm">
                                @csrf

                                <input type="hidden" name="catalog_id" value="{{ $catalog->id }}">

                                {{-- Pilihan Warna --}}
                                @if($catalog->colors->isNotEmpty())
                                    <div class="mb-4">
                                        <label class="detail-label">Pilih Warna</label>

                                        <select name="catalog_color_id" class="detail-select" required>
                                            <option value="">-- Pilih Warna --</option>

                                            @foreach($catalog->colors as $color)
                                                <option
                                                    value="{{ $color->id }}"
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

                                {{-- Pilihan Jenis Ukuran --}}
                                <div class="mb-4">
                                    <label class="detail-label">Pilih Jenis Ukuran</label>

                                    <label class="size-option">
                                        <input
                                            type="radio"
                                            name="size_type"
                                            value="standard"
                                            {{ old('size_type', 'standard') === 'standard' ? 'checked' : '' }}
                                            required>
                                        <strong>Ukuran Standar</strong>
                                        <div class="small text-muted ms-4">
                                            Pilih ukuran XS sampai XXL.
                                        </div>
                                    </label>

                                    @if($catalog->measurements->isNotEmpty())
                                        <label class="size-option">
                                            <input
                                                type="radio"
                                                name="size_type"
                                                value="custom"
                                                {{ old('size_type') === 'custom' ? 'checked' : '' }}>
                                            <strong>Ukuran Sendiri</strong>
                                            <div class="small text-muted ms-4">
                                                Masukkan ukuran tubuh sendiri dalam cm.
                                            </div>
                                        </label>
                                    @endif

                                    @error('size_type')
                                        <div class="detail-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Ukuran Standar --}}
                                <div id="standardSizePanel" class="measurement-panel mb-4">
                                    <label class="detail-label">Pilih Ukuran Standar</label>

                                    @if($catalog->sizeCharts->isNotEmpty())
                                        <select
                                            name="catalog_size_chart_id"
                                            id="standardSizeSelect"
                                            class="detail-select">

                                            <option value="">-- Pilih Ukuran --</option>

                                            @foreach($catalog->sizeCharts as $size)
                                                <option
                                                    value="{{ $size->id }}"
                                                    {{ old('catalog_size_chart_id') == $size->id ? 'selected' : '' }}>
                                                    {{ $size->size_label }}
                                                </option>
                                            @endforeach

                                        </select>

                                        <div class="detail-note mt-3">
                                            Ukuran standar tersedia dari XS hingga XXL.
                                            Panduan angka ukuran dalam cm akan ditampilkan
                                            setelah data ukuran resmi produk dilengkapi.
                                        </div>
                                    @else
                                        <div class="detail-note">
                                            Ukuran standar belum tersedia untuk produk ini.
                                        </div>
                                    @endif

                                    @error('catalog_size_chart_id')
                                        <div class="detail-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Ukuran Sendiri --}}
                                @if($catalog->measurements->isNotEmpty())
                                    <div id="customSizePanel" class="measurement-panel mb-4">

                                        <label class="detail-label">
                                            Masukkan Ukuran Tubuh
                                        </label>

                                        <p class="small text-muted">
                                            Masukkan ukuran dalam sentimeter (cm).
                                            Gunakan pita ukur dan isi sesuai ukuran tubuh.
                                        </p>

                                        @if($profiles->isNotEmpty())
                                            <div class="mb-4">
                                                <label class="detail-label">Gunakan Profil Ukuran Tersimpan</label>

                                                <select id="savedMeasurementProfile" class="detail-select">
                                                    <option value="">-- Pilih Profil Ukuran --</option>

                                                    @foreach($profiles as $profile)
                                                        <option
                                                            value="{{ $profile->id }}"
                                                            data-measurements="{{ json_encode($profile->only([
                                                                'lingkar_dada',
                                                                'lingkar_pinggang',
                                                                'lingkar_pinggul',
                                                                'tinggi_pinggul',
                                                                'lebar_bahu',
                                                                'panjang_badan',
                                                                'panjang_muka',
                                                                'panjang_punggung',
                                                                'panjang_dress',
                                                                'panjang_bawahan',
                                                                'lingkar_pisak',
                                                                'lingkar_paha',
                                                                'lingkar_bawah_celana',
                                                                'lingkar_ketiak',
                                                                'panjang_lengan',
                                                                'lingkar_lengan_atas',
                                                                'lingkar_pergelangan_tangan',
                                                                'tinggi_puncak_dada',
                                                                'jarak_puncak_dada',
                                                                'lingkar_leher'
                                                            ])) }}">
                                                            {{ $profile->profile_name }} ({{ $profile->owner }})
                                                        </option>
                                                    @endforeach
                                                </select>

                                                <small class="text-muted d-block mt-2">
                                                    Pilih profil untuk mengisi ukuran secara otomatis.
                                                    Kamu masih bisa mengubah ukurannya.
                                                </small>
                                            </div>
                                        @endif

                                        @foreach($catalog->measurements->sortBy('sort_order') as $measurement)
                                            <div class="mb-3">

                                                <label class="detail-label">
                                                    {{ $measurement->measurement_label }}
                                                    ({{ $measurement->unit }})
                                                    @if($measurement->is_required)
                                                        <span class="text-danger">*</span>
                                                    @endif
                                                </label>

                                                <input
                                                    type="number"
                                                    step="0.1"
                                                    min="1"
                                                    max="500"
                                                    name="custom_measurements[{{ $measurement->measurement_name }}]"
                                                    class="detail-input custom-measurement-input"
                                                    data-measurement-name="{{ $measurement->measurement_name }}"
                                                    value="{{ old('custom_measurements.' . $measurement->measurement_name) }}"
                                                    data-required="{{ $measurement->is_required ? '1' : '0' }}"
                                                    placeholder="Contoh: 90"
                                                    disabled>

                                                @error('custom_measurements.' . $measurement->measurement_name)
                                                    <div class="detail-error">{{ $message }}</div>
                                                @enderror

                                            </div>
                                        @endforeach

                                    </div>
                                @endif

                                {{-- Jumlah --}}
                                <div class="mb-4">
                                    <label class="detail-label">Jumlah Produk</label>

                                    <input
                                        type="number"
                                        name="quantity"
                                        class="detail-input"
                                        value="{{ old('quantity', 1) }}"
                                        min="1"
                                        max="99"
                                        required>
                                </div>

                                <button type="submit" class="btn-add-cart">
                                    <i class="bi bi-bag-plus me-2"></i>
                                    Tambah ke Keranjang
                                </button>

                            </form>

                        @else

                            <div class="detail-note mb-3">
                                Silakan login terlebih dahulu untuk menambahkan produk ke keranjang.
                            </div>

                            <a href="{{ route('login') }}"
                               class="btn-add-cart d-block text-center text-decoration-none">
                                Login untuk Membeli
                            </a>

                        @endauth

                    @else

                        <div class="detail-note">
                            Harga produk belum tersedia.
                        </div>

                    @endif

                @else

                    <div class="detail-note mb-3">
                        Layanan Custom Tailoring memerlukan konsultasi terlebih dahulu.
                        Kamu dapat berkonsultasi melalui WhatsApp atau datang langsung
                        ke Silhouette & Co. dengan melakukan booking kunjungan.
                    </div>

                    <div class="d-grid gap-2">
                        <button type="button"
                                class="btn-add-cart"
                                onclick="alert('Silakan hubungi WhatsApp Silhouette & Co. untuk konsultasi.')">
                            <i class="bi bi-whatsapp me-2"></i>
                            Konsultasi melalui WhatsApp
                        </button>

                        <a href="{{ route('booking.index') }}"
                        class="btn-add-cart d-block text-center text-decoration-none">
                            <i class="bi bi-calendar-check me-2"></i>
                            Booking Kunjungan
                        </a>
                    </div>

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

{{-- ULASAN PRODUK --}}
<section class="container my-5">
    <div class="p-4 p-md-5 bg-white rounded-4 shadow-sm">

        <div class="mb-4">
            <h2 style="font-family:'Playfair Display',serif; color:#39332f;">
                Ulasan Pelanggan
            </h2>

            <p class="text-muted mb-2">
                Lihat pengalaman pelanggan yang telah memesan produk ini.
            </p>

            <div class="d-flex align-items-center gap-2">
                <span style="font-size:28px; color:#c49a55;">
                    ★
                </span>

                <strong style="font-size:25px; color:#39332f;">
                    {{ number_format($averageRating, 1) }}
                </strong>

                <span class="text-muted">
                    dari {{ $reviewCount }} ulasan
                </span>
            </div>
        </div>

        <hr style="border-color:#eadfd9;">

        {{-- FORM ULASAN UNTUK ITEM PESANAN YANG SELESAI --}}
        @auth
            @if($eligibleOrderItems->isNotEmpty())
                <div class="mb-4">
                    <h5 style="color:#39332f;">Berikan Ulasanmu</h5>

                    <p class="small text-muted">
                        Terima kasih telah memesan produk ini.
                        Bagikan pengalamanmu kepada pelanggan lainnya.
                    </p>

                    @foreach($eligibleOrderItems as $item)
                        <form
                            action="{{ route('customer.reviews.store') }}"
                            method="POST"
                            class="p-3 mb-3 rounded-3"
                            style="background:#faf7f3;">

                            @csrf

                            <input
                                type="hidden"
                                name="order_item_id"
                                value="{{ $item->id }}">

                            <p class="small text-muted mb-3">
                                Nomor pesanan: {{ $item->order->order_number }}
                            </p>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    Berikan Rating
                                </label>

                                <select
                                    name="rating"
                                    class="form-select"
                                    required>

                                    <option value="">-- Pilih Rating --</option>
                                    <option value="5">★★★★★ - Sangat Baik</option>
                                    <option value="4">★★★★ - Baik</option>
                                    <option value="3">★★★ - Cukup</option>
                                    <option value="2">★★ - Kurang</option>
                                    <option value="1">★ - Sangat Kurang</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    Komentar
                                </label>

                                <textarea
                                    name="comment"
                                    class="form-control"
                                    rows="3"
                                    maxlength="1000"
                                    placeholder="Ceritakan pengalamanmu menggunakan produk ini...">{{ old('comment') }}</textarea>
                            </div>

                            <button
                                type="submit"
                                class="btn"
                                style="background:#d9b9b3; color:#39332f;">
                                Kirim Ulasan
                            </button>
                        </form>
                    @endforeach
                </div>

                <hr style="border-color:#eadfd9;">
            @endif
        @else
            <div class="alert mb-4" style="background:#f8efec; color:#74675f;">
                Silakan
                <a href="{{ route('login') }}" style="color:#9b8178;">
                    login
                </a>
                    Kamu dapat memberikan ulasan setelah pesanan produk ini selesai.
            </div>
        @endauth

        {{-- DAFTAR ULASAN --}}
        
{{-- ULASAN PRODUK --}}
<section class="container my-5">
    <div class="p-4 p-md-5 bg-white rounded-4 shadow-sm">

        {{-- PESAN BERHASIL / ERROR --}}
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
                {{ $errors->first() }}
            </div>
        @endif

        {{-- HEADER ULASAN --}}
        <div class="mb-4">
            <h2 style="font-family:'Playfair Display',serif; color:#39332f;">
                Ulasan Pelanggan
            </h2>

            <p class="text-muted mb-2">
                Lihat pengalaman pelanggan yang telah memesan produk ini.
            </p>

            <div class="d-flex align-items-center gap-2">
                <span style="font-size:28px; color:#c49a55;">★</span>

                <strong style="font-size:25px; color:#39332f;">
                    {{ number_format($averageRating, 1) }}
                </strong>

                <span class="text-muted">
                    dari {{ $reviewCount }} ulasan
                </span>
            </div>
        </div>

        <hr style="border-color:#eadfd9;">

        {{-- FORM ULASAN --}}
        @auth
            @if($eligibleOrderItems->isNotEmpty())
                <div class="mb-4">
                    <h5 style="color:#39332f;">Berikan Ulasanmu</h5>

                    <p class="small text-muted">
                        Bagikan pengalamanmu kepada pelanggan lainnya.
                    </p>

                    @foreach($eligibleOrderItems as $item)
                        <form
                            action="{{ route('customer.reviews.store') }}"
                            method="POST"
                            class="p-3 mb-3 rounded-3"
                            style="background:#faf7f3;">

                            @csrf

                            <input
                                type="hidden"
                                name="order_item_id"
                                value="{{ $item->id }}">

                            <p class="small text-muted mb-3">
                                Nomor pesanan: {{ $item->order->order_number }}
                            </p>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    Berikan Rating
                                </label>

                                <select name="rating" class="form-select" required>
                                    <option value="">-- Pilih Rating --</option>
                                    <option value="5">★★★★★ - Sangat Baik</option>
                                    <option value="4">★★★★ - Baik</option>
                                    <option value="3">★★★ - Cukup</option>
                                    <option value="2">★★ - Kurang</option>
                                    <option value="1">★ - Sangat Kurang</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    Komentar
                                </label>

                                <textarea
                                    name="comment"
                                    class="form-control"
                                    rows="3"
                                    maxlength="1000"
                                    placeholder="Ceritakan pengalamanmu menggunakan produk ini...">{{ old('comment') }}</textarea>
                            </div>

                            <button
                                type="submit"
                                class="btn"
                                style="background:#d9b9b3; color:#39332f;">
                                Kirim Ulasan
                            </button>
                        </form>
                    @endforeach
                </div>

                <hr style="border-color:#eadfd9;">
            @else
                <div class="detail-note mb-4">
                    Kamu dapat memberikan ulasan setelah pesanan produk ini selesai.
                </div>
            @endif

        @else
            <div class="alert mb-4" style="background:#f8efec; color:#74675f;">
                Silakan
                <a href="{{ route('login') }}" style="color:#9b8178;">
                    login
                </a>
                untuk memberikan ulasan setelah pesananmu selesai.
            </div>
        @endauth

        {{-- DAFTAR ULASAN --}}
        @forelse($reviews as $review)
            <div class="py-4 border-bottom">

                <div class="d-flex justify-content-between flex-wrap gap-2">
                    <div>
                        <strong style="color:#39332f;">
                            {{ $review->user->name ?? 'Pelanggan' }}
                        </strong>

                        <div style="color:#c49a55; font-size:18px;">
                            {{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}
                        </div>
                    </div>

                    <small class="text-muted">
                        {{ $review->created_at->format('d M Y') }}
                    </small>
                </div>

                @if($review->comment)
                    <p class="mt-3 mb-2" style="color:#74675f;">
                        {{ $review->comment }}
                    </p>
                @endif

                {{-- EDIT DAN HAPUS ULASAN MILIK SENDIRI --}}
                @auth
                    @if($review->user_id === auth()->id())
                        <div class="mt-3">

                            <form
                                action="{{ route('customer.reviews.update', $review->id) }}"
                                method="POST"
                                class="mb-2">

                                @csrf
                                @method('PUT')

                                <div class="mb-2">
                                    <label class="form-label small fw-semibold">
                                        Ubah Rating
                                    </label>

                                    <select name="rating" class="form-select form-select-sm">
                                        @for($i = 5; $i >= 1; $i--)
                                            <option
                                                value="{{ $i }}"
                                                {{ $review->rating == $i ? 'selected' : '' }}>
                                                {{ $i }} Bintang
                                            </option>
                                        @endfor
                                    </select>
                                </div>

                                <div class="mb-2">
                                    <label class="form-label small fw-semibold">
                                        Ubah Komentar
                                    </label>

                                    <textarea
                                        name="comment"
                                        class="form-control form-control-sm"
                                        rows="2"
                                        maxlength="1000">{{ $review->comment }}</textarea>
                                </div>

                                <button
                                    type="submit"
                                    class="btn btn-sm"
                                    style="background:#d9b9b3; color:#39332f;">
                                    Simpan Perubahan
                                </button>
                            </form>

                            <form
                                action="{{ route('customer.reviews.destroy', $review->id) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus ulasan ini?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    Hapus Ulasan
                                </button>
                            </form>

                        </div>
                    @endif
                @endauth

            </div>

        @empty
            <div class="text-center py-5">
                <i class="bi bi-chat-square-heart"
                   style="font-size:40px; color:#d9b9b3;"></i>

                <h5 class="mt-3" style="color:#39332f;">
                    Belum Ada Ulasan
                </h5>

                <p class="text-muted mb-0">
                    Jadilah pelanggan pertama yang memberikan ulasan untuk produk ini.
                </p>
            </div>
        @endforelse

    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const sizeOptions = document.querySelectorAll('input[name="size_type"]');
    const standardPanel = document.getElementById('standardSizePanel');
    const customPanel = document.getElementById('customSizePanel');
    const standardSelect = document.getElementById('standardSizeSelect');
    const customInputs = document.querySelectorAll('.custom-measurement-input');

    const savedProfileSelect = document.getElementById('savedMeasurementProfile');

    const profileFieldMap = {
        lingkar_dada: 'lingkar_dada',
        lingkar_pinggang: 'lingkar_pinggang',
        lingkar_pinggul: 'lingkar_pinggul',
        tinggi_pinggul: 'tinggi_pinggul',
        lebar_bahu: 'lebar_bahu',

        panjang_baju: 'panjang_badan',
        panjang_gamis: 'panjang_badan',
        panjang_atasan: 'panjang_badan',

        panjang_dress: 'panjang_dress',
        panjang_rok: 'panjang_bawahan',
        panjang_celana: 'panjang_bawahan',

        lingkar_pisak: 'lingkar_pisak',
        lingkar_paha: 'lingkar_paha',
        lingkar_bawah_celana: 'lingkar_bawah_celana',
        lingkar_ketiak: 'lingkar_ketiak',

        panjang_lengan: 'panjang_lengan',
        lingkar_lengan_atas: 'lingkar_lengan_atas',
        lingkar_pergelangan_tangan: 'lingkar_pergelangan_tangan',

        tinggi_puncak_dada: 'tinggi_puncak_dada',
        jarak_puncak_dada: 'jarak_puncak_dada',
        lingkar_leher: 'lingkar_leher'
    };

    if (savedProfileSelect) {
        savedProfileSelect.addEventListener('change', function () {
            const selectedOption = this.options[this.selectedIndex];

            if (!this.value) {
                return;
            }

            const measurements = JSON.parse(
                selectedOption.dataset.measurements
            );

            customInputs.forEach(function (input) {
                const measurementName = input.dataset.measurementName;
                const profileField = profileFieldMap[measurementName];

                if (profileField && measurements[profileField] !== null) {
                    input.value = measurements[profileField] ?? '';
                }
            });
        });
    }

    function updateSizePanel() {
        const selected = document.querySelector('input[name="size_type"]:checked');
        const sizeType = selected ? selected.value : 'standard';

        if (standardPanel) {
            standardPanel.style.display = sizeType === 'standard' ? 'block' : 'none';
        }

        if (standardSelect) {
            standardSelect.disabled = sizeType !== 'standard';
            standardSelect.required = sizeType === 'standard';
        }

        if (customPanel) {
            customPanel.style.display = sizeType === 'custom' ? 'block' : 'none';
        }

        customInputs.forEach(function (input) {
            const isCustom = sizeType === 'custom';

            input.disabled = !isCustom;
            input.required = isCustom && input.dataset.required === '1';
        });
    }

    sizeOptions.forEach(function (option) {
        option.addEventListener('change', updateSizePanel);
    });

    updateSizePanel();
});
</script>

@endsection
