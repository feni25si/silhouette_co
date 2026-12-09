
@extends('layouts.app')

@section('title', 'Home | Silhouette & Co.')

@section('content')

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

@endsection
