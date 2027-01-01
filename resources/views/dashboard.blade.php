
@extends('layouts.app')

@section('title', 'Home | Silhouette & Co.')

@section('content')

<style>
    .guest-hero {
        min-height: 580px;
        display: flex;
        align-items: center;
        background:
            linear-gradient(
                90deg,
                rgba(250, 247, 242, 0.96) 0%,
                rgba(250, 247, 242, 0.82) 48%,
                rgba(250, 247, 242, 0.25) 100%
            ),
            url('{{ asset('img/dashboard/bgg.jpg') }}');
        background-size: cover;
        background-position: center;
    }

    .guest-hero .welcome-text {
        color: #9b877d;
        letter-spacing: 3px;
        font-size: 13px;
        font-weight: 600;
    }

    .guest-hero h1 {
        font-family: 'Playfair Display', serif;
        font-size: clamp(42px, 6vw, 68px);
        line-height: 1.2;
        color: #39332f;
    }

    .guest-hero p {
        color: #716760;
        font-size: 16px;
        line-height: 1.9;
        max-width: 550px;
    }

    .guest-section {
        padding: 75px 0;
    }

    .section-heading {
        font-family: 'Playfair Display', serif;
        color: #39332f;
    }

    .section-subtitle {
        color: #9b877d;
        letter-spacing: 2px;
        font-size: 13px;
        text-transform: uppercase;
    }

    .catalog-card {
        background: #fff;
        border: none;
        border-radius: 14px;
        overflow: hidden;
        height: 100%;
        transition: .3s ease;
    }

    .catalog-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 10px 25px rgba(57, 51, 47, .10);
    }

    .catalog-image {
        width: 100%;
        height: 280px;
        object-fit: cover;
        background: #eee5df;
    }

    .catalog-placeholder {
        height: 280px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #eee5df;
        color: #9b877d;
        font-size: 45px;
    }

    .catalog-name {
        font-family: 'Playfair Display', serif;
        color: #39332f;
        font-size: 21px;
    }

    .catalog-price {
        color: #9b8178;
        font-weight: 600;
    }

    .guest-description {
        color: #716760;
        line-height: 1.9;
    }

    @media (max-width: 768px) {
        .guest-hero {
            min-height: 520px;
            background-position: 60% center;
        }

        .guest-hero h1 {
            font-size: 42px;
        }

        .catalog-image,
        .catalog-placeholder {
            height: 240px;
        }
    }
</style>

<!-- HERO -->
<section class="guest-hero">
    <div class="container">
        <div class="row">
            <div class="col-lg-7">

                <p class="welcome-text text-uppercase mb-3">
                    Selamat Datang di Silhouette & Co.
                </p>

                <h1 class="mb-4">
                    Gayamu,<br>
                    Keahlian Kami.
                </h1>

                <p class="mb-4">
                    Wujudkan pakaian impianmu dengan sentuhan
                    jahitan yang detail dan personal. Temukan
                    gaya yang sesuai dengan kepribadianmu
                    bersama Silhouette & Co.
                </p>

                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('catalog.index') }}"
                       class="btn btn-brand">
                        Jelajahi Koleksi Kami
                    </a>

                    <a href="{{ route('register') }}"
                       class="btn btn-outline-dark px-4 py-2">
                        Mulai Sekarang
                    </a>
                </div>

            </div>
        </div>
    </div>
</section>


<!-- PROMO EKSKLUSIF -->
@if($promos->isNotEmpty())
<section class="guest-section" style="background: #f2e8e3;">
    <div class="container">

        <div class="text-center mb-5">
            <p class="section-subtitle mb-2">
                Penawaran Spesial
            </p>

            <h2 class="section-heading display-5 mb-3">
                Promo Eksklusif
            </h2>

            <p class="guest-description">
                Nikmati penawaran istimewa untuk koleksi pilihan
                dari Silhouette & Co.
            </p>
        </div>

        <div class="row g-4">

            @foreach($promos as $promo)
                <div class="col-lg-4 col-md-6">

                    <div class="card catalog-card">

                        @if($promo->image)
                            <img
                                src="{{ asset('storage/' . $promo->image) }}"
                                alt="{{ $promo->name }}"
                                class="catalog-image"
                            >
                        @else
                            <div class="catalog-placeholder">
                                <i class="bi bi-image"></i>
                            </div>
                        @endif

                        <div class="card-body p-4">

                            <span class="badge rounded-pill mb-3"
                                  style="background: #a47770; color: white;">
                                Promo Spesial
                            </span>

                            <p class="small text-uppercase mb-2"
                               style="color: #9b877d; letter-spacing: 1px;">
                                {{ $promo->category }}
                            </p>

                            <h5 class="catalog-name mb-2">
                                {{ $promo->name }}
                            </h5>

                            <p class="guest-description small mb-3">
                                {{ \Illuminate\Support\Str::limit($promo->description, 90) }}
                            </p>

                            <p class="catalog-price mb-1">
                                Rp {{ number_format((float) $promo->discount_price, 0, ',', '.') }}
                            </p>

                            <p class="small text-muted text-decoration-line-through mb-3">
                                Rp {{ number_format((float) $promo->price, 0, ',', '.') }}
                            </p>

                            <a href="{{ route('catalog.show', $promo->id) }}"
                               class="btn btn-brand w-100">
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


<!-- KATALOG -->
<section class="guest-section">
    <div class="container">

        <div class="text-center mb-5">
            <p class="section-subtitle mb-2">
                Koleksi Kami
            </p>

            <h2 class="section-heading display-5 mb-3">
                Temukan Koleksi Kami
            </h2>

            <p class="guest-description">
                Temukan berbagai koleksi pakaian dengan desain
                dan jahitan yang dibuat dengan penuh perhatian.
            </p>
        </div>

        <div class="row g-4">

            @forelse ($catalogs as $catalog)
                <div class="col-lg-4 col-md-6">

                    <div class="card catalog-card">

                        @if ($catalog->image)
                            <img
                                src="{{ asset('storage/' . $catalog->image) }}"
                                alt="{{ $catalog->name }}"
                                class="catalog-image"
                            >
                        @else
                            <div class="catalog-placeholder">
                                <i class="bi bi-image"></i>
                            </div>
                        @endif

                        <div class="card-body p-4">

                            <p class="small text-uppercase mb-2"
                               style="color: #9b877d; letter-spacing: 1px;">
                                {{ $catalog->category }}
                            </p>

                            <h5 class="catalog-name mb-2">
                                {{ $catalog->name }}
                            </h5>

                            <p class="guest-description small mb-3">
                                {{ \Illuminate\Support\Str::limit($catalog->description, 90) }}
                            </p>

                            <p class="catalog-price mb-3">
                                @if ($catalog->price !== null)
                                    Rp {{ number_format((float) $catalog->price, 0, ',', '.') }}
                                @else
                                    Hubungi kami
                                @endif
                            </p>

                            <a href="{{ route('catalog.show', $catalog->id) }}"
                               class="btn btn-outline-dark w-100">
                                Lihat Detail
                            </a>

                        </div>
                    </div>

                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <i class="bi bi-bag-x fs-1"
                       style="color: #9b877d;"></i>

                    <h5 class="mt-3">
                        Belum Ada Koleksi
                    </h5>

                    <p class="guest-description">
                        Koleksi kami akan segera hadir.
                    </p>
                </div>
            @endforelse

        </div>

        @if ($catalogs->isNotEmpty())
            <div class="text-center mt-5">
                <a href="{{ route('catalog.index') }}"
                   class="btn btn-brand px-4">
                    Lihat Semua Koleksi
                </a>
            </div>
        @endif

    </div>
</section>


<!-- TENTANG KAMI -->
<section id="tentang-kami" class="guest-section" style="background: #eee5df;">
    <div class="container py-5">
        <div class="row align-items-center g-5">

            <!-- Ilustrasi / foto -->
            <div class="col-lg-5">
                <div class="position-relative">
                    <img
                        src="{{ asset('img/dashboard/bgg.jpg') }}"
                        alt="Silhouette & Co."
                        class="img-fluid rounded-4 shadow-sm"
                        style="width: 100%; height: 420px; object-fit: cover;"
                    >
                    <div class="position-absolute bottom-0 start-0 m-3 p-3 rounded-3"
                         style="background: rgba(250,247,242,.94);">
                        <p class="mb-1 small text-uppercase"
                           style="letter-spacing: 2px; color: #9b877d;">
                            Silhouette & Co.
                        </p>
                        <p class="mb-0"
                           style="font-family: 'Playfair Display', serif; color: #39332f;">
                            Crafted with care, made for you.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Deskripsi -->
            <div class="col-lg-7">
                <p class="text-uppercase small mb-2"
                   style="letter-spacing: 3px; color: #9b877d;">
                    Mengenal Kami Lebih Dekat
                </p>

                <h2 class="mb-4"
                    style="font-family: 'Playfair Display', serif; color: #39332f;">
                    Tentang Silhouette & Co.
                </h2>

                <p class="mb-3" style="line-height: 1.9; color: #62564f;">
                    Silhouette & Co. hadir sebagai ruang bagi setiap individu
                    untuk mengekspresikan gaya dan kepribadian melalui busana.
                    Kami percaya bahwa pakaian bukan sekadar sesuatu yang
                    dikenakan, tetapi juga bagian dari cara seseorang
                    menunjukkan dirinya.
                </p>

                <p class="mb-4" style="line-height: 1.9; color: #62564f;">
                    Melalui pilihan desain yang elegan dan layanan jahit
                    yang dapat disesuaikan, kami ingin membantu pelanggan
                    menemukan busana yang terasa nyaman, sesuai kebutuhan,
                    dan mencerminkan karakter masing-masing.
                </p>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 h-100"
                             style="background: rgba(255,255,255,.55);">
                            <h5 style="font-family: 'Playfair Display', serif; color: #39332f;">
                                Ready Design
                            </h5>
                            <p class="small mb-0" style="line-height: 1.8; color: #62564f;">
                                Pilihan desain busana yang telah tersedia
                                dan dapat dipesan melalui sistem pre-order.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 rounded-3 h-100"
                             style="background: rgba(255,255,255,.55);">
                            <h5 style="font-family: 'Playfair Display', serif; color: #39332f;">
                                Custom Tailoring
                            </h5>
                            <p class="small mb-0" style="line-height: 1.8; color: #62564f;">
                                Layanan konsultasi untuk mewujudkan busana
                                sesuai keinginan dan kebutuhan pelanggan.
                            </p>
                        </div>
                    </div>
                </div>

                <h5 class="mb-2"
                    style="font-family: 'Playfair Display', serif; color: #39332f;">
                    Komitmen Kami
                </h5>

                <p class="mb-4" style="line-height: 1.9; color: #62564f;">
                    Kami mengutamakan perhatian terhadap detail, kenyamanan,
                    dan kebutuhan pelanggan dalam setiap proses pemesanan.
                    Karena setiap orang memiliki cerita dan gaya tersendiri,
                    setiap busana layak dibuat dengan penuh perhatian.
                </p>

                <a href="{{ route('catalog.index') }}"
                   class="btn px-4 py-2 rounded-pill"
                   style="background: #9b877d; color: white;">
                    Jelajahi Koleksi
                </a>
            </div>
        </div>
    </div>
</section>


<!-- BOOKING -->
<section class="guest-section">
    <div class="container text-center">

        <p class="section-subtitle mb-2">
            Pengalaman Personal
        </p>

        <h2 class="section-heading display-5 mb-3">
            Mari Wujudkan Pakaian Impianmu.
        </h2>

        <p class="guest-description mb-4">
            Ingin berkonsultasi dan merencanakan pakaian impianmu?
            Login terlebih dahulu untuk melakukan booking kunjungan.
        </p>

        <a href="{{ route('booking.index') }}"
           class="btn btn-brand">
            Booking Kunjungan
        </a>

    </div>
</section>

@endsection
