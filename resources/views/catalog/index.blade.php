
@extends('layouts.app')

@section('title', 'Katalog | Silhouette & Co.')

@section('content')

<style>
    .catalog-page {
        background: #faf7f3;
        min-height: 100vh;
        padding-bottom: 70px;
    }

    .catalog-hero {
        background: #eadbd5;
        padding: 75px 20px;
        text-align: center;
    }

    .catalog-hero h1 {
        font-family: 'Playfair Display', serif;
        color: #51413d;
        font-size: 45px;
    }

    .catalog-hero p {
        color: #74615b;
    }

    .catalog-card {
        border: none;
        border-radius: 14px;
        overflow: hidden;
        background: white;
        height: 100%;
        transition: all .3s ease;
    }

    .catalog-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,.08);
    }

    .catalog-image {
        width: 100%;
        height: 280px;
        object-fit: cover;
        background: #eee5df;
    }

    .catalog-title {
        font-family: 'Playfair Display', serif;
        color: #51413d;
    }

    .catalog-category {
        color: #a47770;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .catalog-price {
        color: #98716b;
        font-weight: 600;
    }

    .old-price {
        color: #999;
        font-size: 13px;
        text-decoration: line-through;
        font-weight: normal;
    }

    .promo-label {
        background: #a47770;
        color: white;
        font-size: 12px;
        padding: 6px 12px;
        border-radius: 20px;
        display: inline-block;
    }

    .promo-section {
        background: #f2e8e3;
        padding: 55px 0;
    }

    .search-box {
        background: white;
        border: 1px solid #e4d5cf;
        border-radius: 12px;
        padding: 22px;
    }

    .form-control,
    .form-select {
        border-color: #e1d2cc;
        padding: 11px 14px;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #a47770;
        box-shadow: 0 0 0 .2rem rgba(164,119,112,.15);
    }

    .btn-catalog {
        background: #a47770;
        color: white;
        border-radius: 25px;
        padding: 9px 22px;
        transition: all .3s ease;
    }

    .btn-catalog:hover {
        background: #86605b;
        color: white;
        transform: translateY(-2px);
    }

    .btn-outline-catalog {
        border: 1px solid #a47770;
        color: #86605b;
        border-radius: 25px;
    }

    .btn-outline-catalog:hover {
        background: #a47770;
        color: white;
    }

    .pagination .page-link {
        color: #86605b;
        border-color: #e4d5cf;
        padding: 9px 15px;
    }

    .pagination .page-item.active .page-link {
        background: #a47770;
        border-color: #a47770;
        color: white;
    }

    .pagination .page-link:hover {
        background: #f2e8e3;
        color: #51413d;
    }

    .consultation-section {
        background: #faf7f3;
        padding-top: 65px;
        padding-bottom: 70px;
    }

    .consultation-description {
        max-width: 750px;
        line-height: 1.9;
        margin: 0 auto;
    }

    .consultation-card {
        background: #eadbd5;
        max-width: 850px;
        border: 1px solid rgba(164,119,112,.12);
        box-shadow: 0 5px 20px rgba(81,65,61,.05);
        transition: all .35s ease;
    }

    .consultation-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 30px rgba(81,65,61,.12);
    }

    .btn-whatsapp {
        background: #25D366;
        color: white;
        border: 1px solid #25D366;
    }

    .btn-whatsapp:hover {
        background: #1da851;
        color: white;
    }

    .btn-booking {
        background: white;
        color: #51413d;
        border: 1px solid #a47770;
    }

    .btn-booking:hover {
        background: #a47770;
        color: white;
    }

    @media (max-width: 576px) {
        .catalog-hero h1 {
            font-size: 34px;
        }

        .consultation-description {
            padding: 0 10px;
        }

        .consultation-card {
            padding: 30px 20px !important;
        }
    }
</style>

<div class="catalog-page">

    <!-- Bagian Utama -->
    <section class="catalog-hero">
        <div class="container">
            <p class="text-uppercase mb-2">Silhouette & Co.</p>
            <h1>Koleksi Kami</h1>
            <p class="mt-3">
                Temukan berbagai koleksi busana indah yang dibuat dengan penuh perhatian untukmu.
            </p>
        </div>
    </section>

    <!-- Bagian Promosi -->
    @if($promos->isNotEmpty())
        <section class="promo-section">
            <div class="container">

                <div class="text-center mb-5">
                    <span class="promo-label">Penawaran Spesial</span>
                    <h2 class="catalog-title mt-3">Promosi Eksklusif</h2>
                    <p class="text-muted">
                        Nikmati berbagai penawaran spesial dari Silhouette & Co.
                    </p>
                </div>

                <div class="row g-4">

                    @foreach($promos as $promo)

                        <div class="col-lg-4 col-md-6">
                            <div class="card catalog-card">

                                @if($promo->image)
                                    <img
                                        src="{{ asset('storage/' . $promo->image) }}"
                                        class="catalog-image"
                                        alt="{{ $promo->name }}"
                                    >
                                @else
                                    <div class="catalog-image d-flex align-items-center justify-content-center">
                                        <span class="text-muted">Gambar Tidak Tersedia</span>
                                    </div>
                                @endif

                                <div class="card-body p-4">

                                    <span class="promo-label mb-3">
                                        Promo Spesial
                                    </span>

                                    <p class="catalog-category mt-3 mb-2">
                                        {{ $promo->category }}
                                    </p>

                                    <h5 class="catalog-title">
                                        {{ $promo->name }}
                                    </h5>

                                    <p class="text-muted small">
                                        {{ Str::limit($promo->description, 90) }}
                                    </p>

                                    <p class="catalog-price mb-1">
                                        Rp {{ number_format((float) $promo->discount_price, 0, ',', '.') }}
                                    </p>

                                    <p class="old-price mb-3">
                                        Rp {{ number_format((float) $promo->price, 0, ',', '.') }}
                                    </p>

                                    <a
                                        href="{{ route('catalog.show', $promo->id) }}"
                                        class="btn btn-catalog w-100"
                                    >
                                        Lihat Detail
                                    </a>

                                </div>
                            </div>
                        </div>

                    @endforeach

                </div>
            </div>
        </section>
    @endif

    <!-- Daftar Katalog -->
    <section class="container py-5">

        <div class="text-center mb-5">
            <h2 class="catalog-title">Jelajahi Katalog Kami</h2>
            <p class="text-muted">
                Temukan gaya favoritmu dan jadikan penampilanmu lebih istimewa.
            </p>
        </div>

        <!-- Pencarian dan Filter -->
        <div class="search-box mb-5">

            <form action="{{ route('catalog.index') }}" method="GET">

                <div class="row g-3 align-items-end">

                    <!-- Pencarian -->
                    <div class="col-md-4">
                        <label class="form-label">Cari Produk</label>
                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Cari nama atau kategori produk..."
                            value="{{ request('search') }}"
                        >
                    </div>

                    <!-- Filter Kategori -->
                    <div class="col-md-3">
                        <label class="form-label">Kategori</label>
                        <select name="category" class="form-select">

                            <option value="">Semua Kategori</option>

                            @foreach($categories as $category)
                                <option
                                    value="{{ $category }}"
                                    {{ request('category') == $category ? 'selected' : '' }}
                                >
                                    {{ $category }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <!-- Pengurutan -->
                    <div class="col-md-3">
                        <label class="form-label">Urutkan Produk</label>
                        <select name="sort" class="form-select">

                            <option value="latest" {{ request('sort', 'latest') == 'latest' ? 'selected' : '' }}>
                                Terbaru
                            </option>

                            <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>
                                Harga Terendah
                            </option>

                            <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>
                                Harga Tertinggi
                            </option>

                        </select>
                    </div>

                    <!-- Tombol Cari -->
                    <div class="col-md-2 d-grid">
                        <button type="submit" class="btn btn-catalog">
                            <i class="bi bi-search"></i> Cari
                        </button>
                    </div>

                </div>

                <!-- Hapus Filter -->
                @if(request()->filled('search') || request()->filled('category') || request()->filled('sort'))
                    <div class="mt-3">
                        <a
                            href="{{ route('catalog.index') }}"
                            class="btn btn-sm btn-outline-catalog"
                        >
                            <i class="bi bi-arrow-counterclockwise"></i>
                            Hapus Filter
                        </a>
                    </div>
                @endif

            </form>

        </div>

        <!-- Informasi Jumlah Produk -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <p class="text-muted mb-0">
                Menampilkan {{ $catalogs->firstItem() ?? 0 }}
                - {{ $catalogs->lastItem() ?? 0 }}
                dari {{ $catalogs->total() }} produk
            </p>
        </div>

        <!-- Daftar Produk -->
        <div class="row g-4">

            @forelse($catalogs as $catalog)

                <div class="col-lg-4 col-md-6">

                    <div class="card catalog-card">

                        @if($catalog->image)
                            <img
                                src="{{ asset('storage/' . $catalog->image) }}"
                                class="catalog-image"
                                alt="{{ $catalog->name }}"
                            >
                        @else
                            <div class="catalog-image d-flex align-items-center justify-content-center">
                                <span class="text-muted">Gambar Tidak Tersedia</span>
                            </div>
                        @endif

                        <div class="card-body p-4">

                            <p class="catalog-category mb-2">
                                {{ $catalog->category }}
                            </p>

                            <h5 class="catalog-title">
                                {{ $catalog->name }}
                            </h5>

                            <p class="text-muted small">
                                {{ Str::limit($catalog->description, 90) }}
                            </p>

                            <p class="catalog-price mb-3">

                                @if($catalog->price !== null)
                                    Rp {{ number_format((float) $catalog->price, 0, ',', '.') }}
                                @else
                                    Harga melalui konsultasi
                                @endif

                            </p>

                            <a
                                href="{{ route('catalog.show', $catalog->id) }}"
                                class="btn btn-catalog w-100"
                            >
                                Lihat Detail
                            </a>

                        </div>
                    </div>

                </div>

            @empty

                <div class="col-12 text-center py-5">

                    <h5 class="catalog-title">
                        Produk Tidak Ditemukan
                    </h5>

                    <p class="text-muted">
                        Belum ada produk yang sesuai dengan pencarianmu.
                    </p>

                    <a
                        href="{{ route('catalog.index') }}"
                        class="btn btn-catalog mt-2"
                    >
                        Lihat Semua Produk
                    </a>

                </div>

            @endforelse

        </div>

        <!-- Pagination -->
        @if($catalogs->hasPages())
            <div class="d-flex justify-content-center mt-5">
                {{ $catalogs->withQueryString()->links('pagination::bootstrap-5') }}
            </div>
        @endif

    </section>

</div>

<!-- Bagian Konsultasi Custom Tailoring -->
<section class="consultation-section">

    <div class="container">

        <div class="text-center mb-5">

            <h2 class="catalog-title">
                Punya Desain Pakaian Impian?
            </h2>

            <p class="text-muted consultation-description">
                Ingin memiliki pakaian dengan desain sesuai keinginanmu?
                Silhouette & Co. siap membantu mewujudkannya.
                Bagikan inspirasi desainmu melalui WhatsApp atau
                kunjungi toko kami untuk berkonsultasi secara langsung.
                Mari ciptakan pakaian istimewa yang sesuai dengan
                keinginan dan gayamu.
            </p>

        </div>

        <div class="consultation-card p-4 p-md-5 text-center mx-auto rounded-4">

            <h4 class="catalog-title mb-4">
                Pilih Metode Konsultasi
            </h4>

            <div class="d-flex flex-wrap justify-content-center gap-3">

                <a
                    href="https://wa.me/6283168248624?text=Halo%20Silhouette%20%26%20Co.%2C%20saya%20ingin%20konsultasi."
                    target="_blank"
                    rel="noopener noreferrer"
                    class="btn btn-whatsapp rounded-pill px-4 py-2"
                >
                    <i class="bi bi-whatsapp"></i>
                    WhatsApp
                </a>

                <a
                    href="{{ route('booking.index') }}"
                    class="btn btn-booking rounded-pill px-4 py-2"
                >
                    <i class="bi bi-calendar-check"></i>
                    Booking Kunjungan
                </a>

            </div>

        </div>

    </div>

</section>

@endsection
