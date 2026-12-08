
@extends('layouts.app')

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
        box-shadow: 0 5px 15px rgba(164,119,112,.25);
    }

    /* Consultation Section */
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

    /* WhatsApp Button */
    .btn-whatsapp {
        background: #25D366;
        color: white;
        border: 1px solid #25D366;
        transition: all .3s ease;
    }

    .btn-whatsapp:hover {
        background: #1da851;
        color: white;
        border-color: #1da851;
        transform: translateY(-4px);
        box-shadow: 0 7px 18px rgba(37,211,102,.3);
    }

    /* Booking Button */
    .btn-booking {
        background: white;
        color: #51413d;
        border: 1px solid #a47770;
        transition: all .3s ease;
    }

    .btn-booking:hover {
        background: #a47770;
        color: white;
        border-color: #a47770;
        transform: translateY(-4px);
        box-shadow: 0 7px 18px rgba(164,119,112,.3);
    }

    /* Efek saat tombol diklik */
    .btn-whatsapp:active,
    .btn-booking:active {
        transform: translateY(-1px) scale(.97);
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

    <!-- Hero -->
    <section class="catalog-hero">
        <div class="container">
            <p class="text-uppercase mb-2">Silhouette & Co.</p>
            <h1>Our Collection</h1>
            <p class="mt-3">
                Discover beautiful creations, thoughtfully crafted just for you.
            </p>
        </div>
    </section>

    <!-- Daftar Katalog -->
    <section class="container py-5">

        <div class="text-center mb-5">
            <h2 class="catalog-title">Explore Our Catalog</h2>
            <p class="text-muted">
                Find your favorite style and make it uniquely yours.
            </p>
        </div>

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
                                <span class="text-muted">No Image Available</span>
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

                            <p class="catalog-price">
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
                    <h5 class="catalog-title">Our collection is coming soon</h5>
                    <p class="text-muted">
                        Belum ada katalog yang tersedia saat ini.
                    </p>
                </div>

            @endforelse

        </div>

    </section>

</div>

<!-- Consultation Section -->
<section class="consultation-section">

    <div class="container">

        <!-- Judul dan Deskripsi -->
        <div class="text-center mb-5">

            <h2 class="catalog-title">
                Have Something Special in Mind?
            </h2>

            <p class="text-muted consultation-description">
                Whether you have your own design in mind or need outfits
                made in larger quantities, Silhouette & Co. is ready to
                bring your ideas to life. Share your inspiration with us
                through WhatsApp or visit our store for a personal
                consultation. Let us create something beautiful just for you.
            </p>

        </div>

        <!-- Card Pilihan Konsultasi -->
        <div class="consultation-card p-4 p-md-5 text-center mx-auto rounded-4">

            <h4 class="catalog-title mb-4">
                Choose Your Consultation
            </h4>

            <div class="d-flex flex-wrap justify-content-center gap-3">

                <!-- WhatsApp -->
                <a
                    href="https://wa.me/6283168248624?text=Halo%20Silhouette%20%26%20Co.%2C%20saya%20ingin%20konsultasi."
                    target="_blank"
                    rel="noopener noreferrer"
                    class="btn btn-whatsapp rounded-pill px-4 py-2"
                >
                    <i class="bi bi-whatsapp"></i>
                    WhatsApp
                </a>

                <!-- Booking Kunjungan -->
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
