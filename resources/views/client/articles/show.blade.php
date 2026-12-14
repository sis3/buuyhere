@extends('client.home.layouts.app')

@section('title', $article->title . ' | buyhere')
@section('meta-description', Str::limit(strip_tags($article->content), 160))

@section('styles')
<style>
    :root {
        --sodafill: #1B5778;
        --sodafill-dark: #123F58;
        --sodafill-light: rgba(27, 87, 120, 0.1);
    }

    body {
        font-family: 'Assistant', sans-serif;
    }

    /* === HERO IMAGE CENTRÉE === */
    .centered-hero {
        max-width: 900px;
        margin: 50px auto 20px;
        padding: 0 20px;
    }

    .centered-hero .article-template__hero-adapt {
        position: relative;
        width: 100%;
        padding-bottom: 56.25%;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    }

    .centered-hero img {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s ease;
    }

    .centered-hero:hover img {
        transform: scale(1.03);
    }

    /* === HEADER === */
    .article-template__header {
        max-width: 720px;
        margin: 30px auto;
        padding: 0 20px;
        text-align: center;
    }

    .article-template__title {
        font-size: 2.5rem;
        font-weight: 700;
        line-height: 1.2;
        color: #333;
        margin-bottom: 20px;
    }

    .article-template__meta {
        display: flex;
        justify-content: center;
        color: #999;
        font-size: 0.9rem;
    }

    /* === BOUTON PARTAGE === */
    .article-template__social-sharing {
        text-align: center;
        margin: 30px 0;
    }

    .share-button__button {
        border: 1px solid #e9ecef;
        padding: 10px 20px;
        background: white;
        cursor: pointer;
        font-weight: 600;
        transition: 0.3s;
    }

    .share-button__button:hover {
        border-color: var(--sodafill);
        color: var(--sodafill);
    }

    .share-button__fallback {
        display: none;
        margin-top: 10px;
    }

    /* === CONTENU === */
    .article-template__content {
        max-width: 720px;
        margin: 40px auto;
        padding: 0 20px;
        font-size: 1.1rem;
        line-height: 1.8;
        color: #333;
    }

    .article-template__content h2 {
        font-size: 1.8rem;
        margin: 40px 0 20px;
    }

    .article-template__content h3 {
        font-size: 1.4rem;
        margin: 30px 0 15px;
    }

    .article-template__content img {
        width: 100%;
        border-radius: 8px;
        margin: 30px 0;
    }

    .article-template__content a {
        color: var(--sodafill);
        font-weight: 600;
    }

    /* === RESPONSIVE === */
    @media (max-width: 768px) {
        .article-template__title {
            font-size: 2rem;
        }
    }
</style>
@endsection

@section('content')

@if(session('success'))
<div class="container mt-4">
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
</div>
@endif

<article>

    {{-- IMAGE CENTRÉE --}}
    @if($article->image)
    <div class="centered-hero">
        <div class="article-template__hero-adapt">
            <img src="{{ $article->image_url }}"
                 alt="{{ $article->title }}">
        </div>
    </div>
    @endif

    {{-- HEADER --}}
    <header class="article-template__header">
        <h1 class="article-template__title">{!! $article->title !!}</h1>
        <div class="article-template__meta">
            {{ $article->created_at->format('d F Y') }}
        </div>
    </header>

    {{-- PARTAGE --}}
    <div class="article-template__social-sharing">
        <button class="share-button__button" onclick="toggleShareMenu()">
            Partager
        </button>

        <div class="share-button__fallback" id="shareBox">
            <input type="text" value="{{ url()->current() }}" id="shareLink" readonly>
            <button onclick="copyLink()">Copier</button>
        </div>
    </div>

    {{-- CONTENU --}}
    <div class="article-template__content">
        {!! $article->content !!}
    </div>

</article>

<script>
function toggleShareMenu() {
    let box = document.getElementById('shareBox');
    box.style.display = box.style.display === 'block' ? 'none' : 'block';
}

function copyLink() {
    let copyText = document.getElementById("shareLink");
    copyText.select();
    document.execCommand("copy");
    alert("Lien copié !");
}
</script>

@endsection
