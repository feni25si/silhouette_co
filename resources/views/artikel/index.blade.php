
@extends('layouts.app')

@section('content')

<style>
    .article-page {
        background: #faf7f3;
        min-height: 100vh;
        padding-bottom: 70px;
    }

    /* HERO */
    .article-hero {
        padding: 45px 20px 48px;
        text-align: center;
        background: #eee5df;
    }

    .article-hero h1 {
        font-family: 'Playfair Display', serif;
        font-size: 46px;
        color: #51443e;
    }

    .article-hero p {
        color: #887d76;
        max-width: 560px;
        margin: 12px auto 0;
        line-height: 1.8;
    }

    /* SEARCH BAR */
    .article-search-wrapper {
        position: relative;
        max-width: 530px;
        margin: 25px auto 0;
    }

    .article-search-wrapper input {
        width: 100%;
        height: 50px;
        padding: 12px 48px 12px 22px;
        border: 1px solid #dfd2ca;
        border-radius: 30px;
        background: #fffdfa;
        color: #51443e;
        font-size: 14px;
        outline: none;
        box-shadow: 0 4px 15px rgba(80, 60, 50, .04);
        transition: .3s;
    }

    .article-search-wrapper input:focus {
        border-color: #b98e91;
        box-shadow: 0 0 0 3px rgba(185, 142, 145, .12);
    }

    .article-search-wrapper input::placeholder {
        color: #a69a93;
    }

    .search-icon {
        position: absolute;
        right: 21px;
        top: 50%;
        transform: translateY(-50%);
        color: #a58b82;
        pointer-events: none;
    }

    .clear-search {
        position: absolute;
        right: 48px;
        top: 50%;
        transform: translateY(-50%);
        border: none;
        background: transparent;
        color: #a58b82;
        cursor: pointer;
        display: none;
        font-size: 18px;
    }

    /* ARTICLE LIST */
    .article-section {
        padding-top: 45px;
    }

    .article-category {
        color: #b47e83;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1.5px;
    }

    .article-section h3 {
        font-family: 'Playfair Display', serif;
        color: #51443e;
        margin-top: 7px;
    }

    .article-card {
        background: #fff;
        border: none;
        border-radius: 15px;
        overflow: hidden;
        height: 100%;
        box-shadow: 0 5px 20px rgba(80, 60, 50, .06);
        transition: .3s ease;
    }

    .article-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(80, 60, 50, .12);
    }

    .article-card img {
        width: 100%;
        height: 230px;
        object-fit: cover;
    }

    .article-card .card-body {
        padding: 24px;
    }

    .article-card h5 {
        font-family: 'Playfair Display', serif;
        color: #51443e;
        line-height: 1.4;
        margin: 12px 0;
    }

    .article-card p {
        color: #887d76;
        font-size: 13px;
    }

    .article-link {
        display: inline-block;
        padding: 9px 17px;
        border: 1px solid #51443e;
        border-radius: 7px;
        color: #51443e;
        text-decoration: none;
        font-size: 13px;
        transition: .3s;
    }

    .article-link:hover {
        background: #51443e;
        color: white;
    }

    #noArticle {
        display: none;
        color: #887d76;
        padding: 45px 0;
    }

    @media (max-width: 576px) {
        .article-hero {
            padding: 38px 18px;
        }

        .article-hero h1 {
            font-size: 34px;
        }

        .article-section {
            padding-top: 30px;
        }
    }
</style>

<div class="article-page">

    <section class="article-hero">

        <span class="article-category">
            Jurnal Silhouette & Co.
        </span>

        <h1 class="mt-3">
            Cerita di Balik Setiap Jahitan
        </h1>

        <p>
            Temukan inspirasi, tips berpakaian, panduan memilih kain,
            dan berbagai informasi menarik seputar dunia menjahit.
        </p>

        <div class="article-search-wrapper">

            <input
                type="text"
                id="articleSearch"
                placeholder="Cari artikel atau kategori..."
                autocomplete="off"
            >

            <button
                type="button"
                id="clearSearch"
                class="clear-search"
                aria-label="Hapus pencarian"
            >
                &times;
            </button>

            <span class="search-icon">
                <i class="bi bi-search"></i>
            </span>

        </div>

    </section>

    <section class="container article-section">

        <div class="mb-4">
            <span class="article-category">
                Bacaan Pilihan
            </span>

            <h3>
                Artikel Terbaru
            </h3>
        </div>

        <div class="row g-4" id="articleList">

            @foreach ($articles as $slug => $article)

                <div
                    class="col-md-4 article-item"
                    data-search="{{ strtolower($article['title'].' '.$article['category']) }}"
                >

                    <div class="card article-card">

                        <img
                            src="{{ $article['image'] }}"
                            alt="{{ $article['title'] }}"
                        >

                        <div class="card-body">

                            <span class="article-category">
                                {{ $article['category'] }}
                            </span>

                            <h5>
                                {{ $article['title'] }}
                            </h5>

                            <p>
                                {{ $article['date'] }}
                            </p>

                            <a
                                href="{{ route('artikel.show', $slug) }}"
                                class="article-link"
                            >
                                Baca Selengkapnya
                            </a>

                        </div>

                    </div>

                </div>

            @endforeach

        </div>

        <div id="noArticle" class="text-center">
            <i class="bi bi-search fs-2"></i>
            <p class="mt-3">
                Artikel yang kamu cari tidak ditemukan.
            </p>
        </div>

    </section>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('articleSearch');
    const clearButton = document.getElementById('clearSearch');
    const articles = document.querySelectorAll('.article-item');
    const noArticle = document.getElementById('noArticle');

    function searchArticles() {

        const keyword = searchInput.value.toLowerCase().trim();
        let visibleCount = 0;

        articles.forEach(function (article) {

            const text = article.dataset.search || '';
            const match = text.includes(keyword);

            article.style.display = match ? '' : 'none';

            if (match) {
                visibleCount++;
            }

        });

        clearButton.style.display = keyword ? 'block' : 'none';

        noArticle.style.display =
            visibleCount === 0 ? 'block' : 'none';
    }

    searchInput.addEventListener('input', searchArticles);

    clearButton.addEventListener('click', function () {

        searchInput.value = '';

        searchArticles();

        searchInput.focus();

    });

});
</script>

@endsection
