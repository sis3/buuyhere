@extends('client.home.layouts.app')

@section('title', 'Blog | buyhere')
@section('meta-description', 'Guides d\'achat, comparatifs et conseils pour bien choisir et entretenir vos appareils électroniques.')

@section('styles')
<style>
    :root {
        --sodafill: #1B5778;
        --sodafill-dark: #123F58;
        --sodafill-light: rgba(27, 87, 120, 0.1);
    }

    /* === STYLE EXACT SHOPIFY === */
    body {
        font-family: 'Assistant', sans-serif;
        background-color: #ffffff;
        margin: 0;
        padding: 0;
    }

    .main-blog {
        max-width: 1200px;
        margin: 0 auto;
        padding: 30px 20px 50px;
    }

    /* === TITRE === */
    .title--primary {
        font-size: 2.2rem;
        font-weight: 600;
        color: #000;
        text-align: center;
        margin: 0 0 30px 0;
        padding: 0;
        line-height: 1.2;
    }

    /* === GRILLE D'ARTICLES === */
    .blog-articles {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin: 30px 0;
    }

    @media screen and (max-width: 990px) {
        .blog-articles {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media screen and (max-width: 750px) {
        .blog-articles {
            grid-template-columns: 1fr;
        }
    }

    /* === ARTICLE CARD - EXACTEMENT COMME SHOPIFY === */
    .blog-articles__article {
        margin: 0;
        padding: 0;
    }

    .article-card-wrapper {
        display: block;
        text-decoration: none;
        color: inherit;
        height: 100%;
    }

    .card {
        background-color: #fff;
        border: 1px solid #e9e9e9;
        border-radius: 0;
        overflow: hidden;
        transition: all 0.25s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .card:hover {
        border-color: var(--sodafill);
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }

    .card__inner {
        position: relative;
        width: 100%;
        background-color: #f8f8f8;
    }

    .ratio {
        display: block;
        position: relative;
        overflow: hidden;
    }

    .ratio::before {
        content: "";
        display: block;
        padding-bottom: 56.25%; /* 16:9 */
    }

    .card__media {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
    }

    .media {
        display: block;
        width: 100%;
        height: 100%;
        overflow: hidden;
    }

    .media img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s ease;
    }

    .card:hover .media img {
        transform: scale(1.03);
    }

    /* === CONTENU DE LA CARTE === */
    .card__content {
        padding: 20px;
        background: #fff;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }

    .card__information {
        flex-grow: 1;
    }

    .card__heading {
        margin: 0 0 10px 0;
        font-size: 1.3rem;
        font-weight: 600;
        line-height: 1.4;
        color: #000;
        text-decoration: none;
        transition: color 0.2s ease;
    }

    .card__heading a {
        color: inherit;
        text-decoration: none;
    }

    .card:hover .card__heading {
        color: var(--sodafill);
    }

    .article-card__info {
        font-size: 0.85rem;
        color: #8a8a8a;
        margin-bottom: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .circle-divider {
        position: relative;
    }

    .circle-divider:not(:last-child)::after {
        content: "•";
        margin: 0 8px;
        color: var(--sodafill);
    }

    .article-card__excerpt {
        font-size: 0.95rem;
        line-height: 1.6;
        color: #555;
        margin: 0 0 15px 0;
    }

    .article-card__footer {
        border-top: 1px solid #e9e9e9;
        padding-top: 15px;
        margin-top: auto;
        min-height: 1px;
    }

    /* === PAGINATION - EXACTEMENT COMME SHOPIFY === */
    .pagination-wrapper {
        margin-top: 50px;
        display: flex;
        justify-content: center;
    }

    .pagination {
        display: flex;
        flex-wrap: wrap;
        gap: 5px;
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .page-item {
        margin: 0;
    }

    .page-link {
        display: flex;
        align-items: center;
        justify-content: center;
        min-width: 45px;
        height: 45px;
        padding: 0 5px;
        border: 1px solid #e9e9e9;
        background: #fff;
        color: #333;
        font-size: 1rem;
        font-weight: 400;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .page-link:hover {
        border-color: var(--sodafill);
        color: var(--sodafill);
    }

    .page-item.active .page-link {
        background: var(--sodafill);
        border-color: var(--sodafill);
        color: #fff;
    }

    .page-item.disabled .page-link {
        opacity: 0.5;
        cursor: not-allowed;
        pointer-events: none;
    }

    /* === MESSAGE AUCUN ARTICLE === */
    .blog-empty {
        text-align: center;
        padding: 60px 20px;
        background: #f9f9f9;
        border: 1px solid #e9e9e9;
        max-width: 600px;
        margin: 40px auto;
    }

    .blog-empty p {
        margin: 10px 0 0;
        color: #666;
        font-size: 1rem;
    }

    /* === ANIMATIONS === */
    .scroll-trigger {
        opacity: 0;
        transform: translateY(20px);
        transition: opacity 0.5s ease, transform 0.5s ease;
    }

    .scroll-trigger.animate--fade-in,
    .scroll-trigger.animate--slide-in {
        opacity: 1;
        transform: translateY(0);
    }
</style>
@endsection

@section('content')
<div class="main-blog">
    <h1 class="title--primary scroll-trigger animate--fade-in">
        Article
    </h1>

    @if($articles->count() > 0)
        <div class="blog-articles">
            @foreach($articles as $article)
                <div class="blog-articles__article scroll-trigger animate--slide-in"
                     data-cascade
                     style="--animation-order: {{ $loop->iteration }};">
                    <a href="{{ route('client.articles.show', $article->slug) }}" class="article-card-wrapper">
                        <div class="card">
                            <div class="card__inner ratio">
                                <div class="card__media">
                                    <div class="media">
                                        <img src="{{ $article->image_url }}"
                                             alt="{!! $article->title !!}"
                                             loading="lazy">
                                    </div>
                                </div>
                            </div>
                            <div class="card__content">
                                <div class="card__information">
                                    <h3 class="card__heading">{!! $article->title !!}</h3>
                                    <div class="article-card__info">
                                        <span class="circle-divider">
                                            <time datetime="{{ $article->created_at->format('Y-m-d') }}">
                                                {{ $article->created_at->format('F d, Y') }}
                                            </time>
                                        </span>
                                    </div>
                                    <p class="article-card__excerpt">
                                        {!! Str::limit(strip_tags($article->content), 120) !!}
                                    </p>
                                </div>
                                <div class="article-card__footer"></div>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>

        @if($articles->hasPages())
            <div class="pagination-wrapper">
                <nav class="pagination" role="navigation" aria-label="Pagination">
                    <ul class="pagination__list list-unstyled" role="list">
                        {{-- Previous Page Link --}}
                        @if($articles->onFirstPage())
                            <li class="page-item disabled" aria-disabled="true">
                                <span class="page-link" aria-hidden="true">‹</span>
                            </li>
                        @else
                            <li class="page-item">
                                <a href="{{ $articles->previousPageUrl() }}" class="page-link" rel="prev" aria-label="Previous page">‹</a>
                            </li>
                        @endif

                        {{-- Pagination Elements --}}
                        @foreach($articles->getUrlRange(1, $articles->lastPage()) as $page => $url)
                            @if($page == $articles->currentPage())
                                <li class="page-item active" aria-current="page">
                                    <span class="page-link">{{ $page }}</span>
                                </li>
                            @else
                                <li class="page-item">
                                    <a href="{{ $url }}" class="page-link">{{ $page }}</a>
                                </li>
                            @endif
                        @endforeach

                        {{-- Next Page Link --}}
                        @if($articles->hasMorePages())
                            <li class="page-item">
                                <a href="{{ $articles->nextPageUrl() }}" class="page-link" rel="next" aria-label="Next page">›</a>
                            </li>
                        @else
                            <li class="page-item disabled" aria-disabled="true">
                                <span class="page-link" aria-hidden="true">›</span>
                            </li>
                        @endif
                    </ul>
                </nav>
            </div>
        @endif
    @else
        <div class="blog-empty">
            <p>Aucun article pour le moment.</p>
        </div>
    @endif
</div>
@endsection
