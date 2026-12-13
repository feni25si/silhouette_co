
@extends('layouts.app')

@section('content')
<style>
    .article-page {
        background: #faf7f3;
        min-height: 100vh;
        padding-bottom: 70px;
    }

    .article-hero {
    padding: 40px 20px 35px;
    text-align: center;
    background: #eee5df;
    }

    .article-hero h1 {
        font-family: 'Playfair Display', serif;
        font-size: 48px;
        color: #51443e;
    }

    .article-search-wrapper {
        position: relative;
        max-width: 520px;
        margin: 45px auto 0 !important;
    }

    .article-hero p {
        margin-bottom: 0;
    }

    #articleSearch {
    margin-top: 35px;
    }

    .article-search {
        max-width: 500px;
        margin: 30px auto 0;
    }

    .article-search input {
        border: 1px solid #d9c9c0;
        border-radius: 30px;
        padding: 13px 20px;
    }

    .article-card {
        background: white;
        border: none;
        border-radius: 14px;
        overflow: hidden;
        height: 100%;
        box-shadow: 0 5px 20px rgba(80, 60, 50, .06);
        transition: .3s;
    }

    .article-card:hover {
        transform: translateY(-6px);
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

    .article-category {
        color: #b47e83;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .article-card h5 {
        font-family: 'Playfair Display', serif;
        color: #51443e;
        margin: 12px 0;
    }

    .article-card p {
        color: #887d76;
        font-size: 14px;
    }

    .article-link {
        color: #a66f76;
        text-decoration: none;
        font-weight: 600;
        font-size: 14px;
    }

    .article-link:hover {
        color: #80545a;
    }

    @media (max-width: 576px) {
        .article-hero h1 {
            font-size: 36px;
        }
    }
</style>

<div class="article-page">

    <section class="article-hero">
        <span class="article-category">Silhouette & Co. Journal</span>

        <h1 class="mt-3">Stories Behind Every Stitch</h1>

        <p>
            Discover inspiration, fashion tips, fabric knowledge,
            and everything you need to know about the art of tailoring.
        </p>

        <div class="row justify-content-center mb-5">
            <div class="col-md-6">
                <input
                    type="text"
                    id="articleSearch"
                    class="form-control form-control-lg"
                    placeholder="Cari artikel atau kategori..."
                >
            </div>
        </div>
    </section>

    <section class="container mt-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <span class="article-category">Our Journal</span>
                <h3 style="font-family: 'Playfair Display', serif; color:#51443e;">
                    Artikel Terbaru
                </h3>
            </div>
        </div>

        <div class="row g-4" id="articleList">
            @foreach ($articles as $slug => $article)
                <div class="col-md-4 article-item"
                    data-search="{{ strtolower($article['title'].' '.$article['category']) }}">

                    <div class="card h-100 border-0 shadow-sm article-card">
                        <img
                            src="{{ $article['image'] }}"
                            class="card-img-top"
                            alt="{{ $article['title'] }}"
                            style="height: 240px; object-fit: cover;"
                        >

                        <div class="card-body p-4">
                            <span class="text-muted small">
                                {{ $article['category'] }}
                            </span>

                            <h5 class="mt-2">{{ $article['title'] }}</h5>

                            <p class="text-muted small">{{ $article['date'] }}</p>

                            <a href="{{ route('artikel.show', $slug) }}"
                            class="btn btn-outline-dark mt-2">
                                Baca Selengkapnya
                            </a>
                        </div>
                    </div>
                </div>

                @endforeach
        </div>

        <div id="noArticle" class="text-center py-5 d-none">
            <p class="text-muted">No articles found.</p>
        </div>

    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('articleSearch');
    const clearButton = document.getElementById('clearSearch');
    const articles = document.querySelectorAll('.article-item');
    const noArticles = document.getElementById('noArticles');

    function searchArticles() {
        const keyword = searchInput.value.toLowerCase().trim();
        let visibleCount = 0;

        articles.forEach(function (article) {
            const text = article.dataset.search || '';
            const match = text.includes(keyword);

            article.style.display = match ? '' : 'none';

            if (match) visibleCount++;
        });

        clearButton.style.display = keyword ? 'block' : 'none';
        noArticles.style.display = visibleCount === 0 ? 'block' : 'none';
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
