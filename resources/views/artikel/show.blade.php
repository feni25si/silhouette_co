
@extends('layouts.app')

@section('title', $article->title . ' | Silhouette & Co.')

@section('content')

<style>
    .article-detail {
        padding-top: 50px;
        padding-bottom: 80px;
    }

    .article-detail .article-category {
        color: #9b8178;
        font-size: 14px;
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    .article-detail h1 {
        font-family: 'Playfair Display', serif;
        font-size: 36px;
        line-height: 1.4;
        color: #39312e;
        margin-bottom: 25px;
    }

    .article-detail .article-image {
        width: 100%;
        max-height: 450px;
        object-fit: cover;
        border-radius: 16px;
        margin-bottom: 30px;
    }

    .article-content {
        font-family: 'DM Sans', sans-serif;
        font-size: 17px;
        line-height: 2;
        color: #514943;
        text-align: justify;
        margin-top: 25px;
        white-space: normal;
    }

    .article-back {
        border-radius: 8px;
        padding: 9px 18px;
        transition: 0.3s;
    }

    .article-back:hover {
        background-color: #39312e;
        color: white;
        transform: translateY(-2px);
    }

    @media (max-width: 768px) {
        .article-detail {
            padding-top: 30px;
        }

        .article-detail h1 {
            font-size: 28px;
        }

        .article-content {
            font-size: 15px;
            text-align: left;
        }
    }
</style>

<div class="container article-detail">
    <div class="row justify-content-center">
        <div class="col-lg-9">

            {{-- TOMBOL KEMBALI --}}
            <a href="{{ route('artikel.index') }}"
               class="btn btn-outline-dark article-back mb-4">
                &larr; Kembali ke Artikel
            </a>

            {{-- KATEGORI DAN TANGGAL --}}
            <div class="mb-3">
                <span class="article-category">
                    {{ $article->category }}
                </span>

                <span class="text-muted mx-2">•</span>

                <span class="text-muted">
                    {{ $article->published_at
                        ? $article->published_at->translatedFormat('d F Y')
                        : 'Tanggal belum tersedia' }}
                </span>
            </div>

            {{-- JUDUL --}}
            <h1>
                {{ $article->title }}
            </h1>

            {{-- GAMBAR --}}
            @if ($article->image)
                <img
                    src="{{ $article->image }}"
                    alt="{{ $article->title }}"
                    class="article-image"
                >
            @endif

            {{-- ISI ARTIKEL --}}
            <div class="article-content">
                {!! nl2br(e($article->content)) !!}
            </div>

        </div>
    </div>
</div>

@endsection
