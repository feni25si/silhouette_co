
@extends('layouts.app')

@section('title', 'Home | Silhouette & Co.')

@section('content')

{{-- HERO --}}
<section class="py-5">
    <div class="container py-5 text-center">

        <p class="text-uppercase small mb-3">
            Welcome to Silhouette & Co.
        </p>

        <h1 class="display-3 mb-4"
            style="font-family: 'Playfair Display', serif;">
            Your Style,<br>
            Our Craftsmanship.
        </h1>

        <p class="lead mb-4">
            Wujudkan pakaian impianmu dengan sentuhan
            jahitan yang detail dan personal.
        </p>

        <a href="/katalog" class="btn btn-brand">
            Explore Our Collections
        </a>

    </div>
</section>


{{-- PROMO EKSKLUSIF --}}
@if($promos->isNotEmpty())
<section class="py-5" style="background: #f2e8e3;">
    <div class="container py-4">

        <div class="text-center mb-5">
            <p class="text-uppercase small mb-2"
               style="color: #9b877d; letter-spacing: 2px;">
                Penawaran Spesial
            </p>

            <h2 class="display-5 mb-3"
                style="font-family: 'Playfair Display', serif; color: #39332f;">
                Promo Eksklusif
            </h2>

            <p class="text-muted">
                Nikmati penawaran istimewa untuk koleksi pilihan
                dari Silhouette & Co.
            </p>
        </div>

        <div class="row g-4">
            @foreach($promos as $promo)
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 border-0 shadow-sm"
                         style="border-radius: 14px; overflow: hidden;">

                        @if($promo->image)
                            <img src="{{ asset('storage/' . $promo->image) }}"
                                 alt="{{ $promo->name }}"
                                 style="width: 100%; height: 260px; object-fit: cover;">
                        @else
                            <div class="d-flex align-items-center justify-content-center"
                                 style="height: 260px; background: #eee5df;">
                                <i class="bi bi-image fs-1"
                                   style="color: #9b877d;"></i>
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

                            <h5 class="mb-2"
                                style="color: #39332f;">
                                {{ $promo->name }}
                            </h5>

                            <p class="small text-muted mb-3">
                                {{ \Illuminate\Support\Str::limit($promo->description, 90) }}
                            </p>

                            <h5 class="mb-1"
                                style="color: #9b7068;">
                                Rp{{ number_format((float) $promo->discount_price, 0, ',', '.') }}
                            </h5>

                            <p class="small text-muted text-decoration-line-through mb-3">
                                Rp{{ number_format((float) $promo->price, 0, ',', '.') }}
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

@endsection