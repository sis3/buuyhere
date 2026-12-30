@extends('client.home.layouts.app')

@section('title', 'buyhere : gadgets en tout genre livrés chez vous')
@section('meta-description', 'Gadgets en tout genre : maison, cuisine, téléphonie, audio, beauté, auto, jeux et idées cadeaux. Commandez sur buyhere et payez à la livraison.')

@php
    $navCategories = $navCategories ?? collect();
    $homeCategories = $navCategories->sortByDesc('is_featured')->take(8)->values();
    $showcase = $sliderProducts->take(5)->values();
    $picks = $featuredProducts->isNotEmpty() ? $featuredProducts : $recentProducts->take(8);
    $newest = $recentProducts->reject(fn ($p) => $picks->contains('id', $p->id))->take(8);
    if ($newest->isEmpty()) { $newest = $recentProducts->take(8); }
    // Rangées complètes de 4 cartes sur ordinateur
    $fullRows = fn ($c) => $c->count() >= 4 ? $c->take(intdiv(min($c->count(), 8), 4) * 4) : $c;
    $picks = $fullRows($picks);
    $newest = $fullRows($newest);
@endphp

@section('styles')
<style>
/* ---------- Vitrine d'accueil ---------- */
.bh-hero { position: relative; background: var(--bh-navy); color: #fff; overflow: hidden; isolation: isolate; }
.bh-hero::before {
    content: ""; position: absolute; inset: 0; z-index: -1;
    background:
        radial-gradient(60% 70% at 78% 45%, rgba(63, 180, 229, .22), transparent 70%),
        radial-gradient(50% 60% at 10% 110%, rgba(27, 87, 120, .7), transparent 70%);
}
.bh-hero__grid { display: grid; grid-template-columns: 1.05fr 1fr; gap: 2rem; align-items: center; min-height: 560px; padding: 3.5rem 0; }
.bh-hero h1 {
    color: #fff; font-size: clamp(2.3rem, 5vw, 4.1rem); font-weight: 700; letter-spacing: -.035em; line-height: 1.02;
    margin: 0 0 1.25rem; max-width: 14ch;
}
.bh-hero h1 .bh-cycle { display: block; color: var(--bh-signal); min-height: 1.2em; font-size: .62em; margin-top: .3em; white-space: nowrap; }
.bh-cycle__word { display: inline-block; animation: bh-word-in .55s var(--bh-ease) both; }
@keyframes bh-word-in { from { opacity: 0; transform: translateY(.35em); filter: blur(4px); } to { opacity: 1; transform: none; filter: none; } }
.bh-hero__lead { color: #B9C8D4; font-size: 1.125rem; max-width: 44ch; margin-bottom: 2rem; }
.bh-hero__ctas { display: flex; gap: .75rem; flex-wrap: wrap; }
.bh-hero__facts { display: flex; gap: 1.75rem; margin-top: 2.5rem; flex-wrap: wrap; color: #B9C8D4; font-size: .925rem; }
.bh-hero__facts i { color: var(--bh-signal); margin-right: .4rem; }

/* Socle animé : les deux arcs reprennent la forme du logo */
.bh-stage { position: relative; aspect-ratio: 1 / 1; width: min(100%, 500px); margin-inline: auto; }
.bh-stage__ring { position: absolute; inset: 6%; border-radius: 50%; border: 3px solid transparent; }
.bh-stage__ring--a { border-left-color: var(--bh-signal); border-right-color: rgba(63, 180, 229, .45); animation: bh-spin 14s linear infinite; }
.bh-stage__ring--b { inset: 14%; border-width: 2px; border-left-color: rgba(255, 255, 255, .25); border-right-color: rgba(255, 255, 255, .5); animation: bh-spin 20s linear infinite reverse; }
.bh-stage__glow { position: absolute; inset: 22%; border-radius: 50%; background: radial-gradient(circle, rgba(63, 180, 229, .35), transparent 68%); animation: bh-breathe 5s ease-in-out infinite; }
@keyframes bh-spin { to { transform: rotate(360deg); } }
@keyframes bh-breathe { 0%, 100% { transform: scale(.92); opacity: .75; } 50% { transform: scale(1.05); opacity: 1; } }
.bh-stage__item {
    position: absolute; inset: 20%; display: grid; place-items: center;
    opacity: 0; transform: translateY(24px) scale(.9); transition: opacity .7s var(--bh-ease), transform .9s var(--bh-ease);
    pointer-events: none;
}
.bh-stage__item.is-active { opacity: 1; transform: none; pointer-events: auto; }
.bh-stage__item img {
    width: 100%; height: 100%; object-fit: contain; border-radius: 24px;
    filter: drop-shadow(0 30px 30px rgba(0, 0, 0, .45));
    animation: bh-float 6s ease-in-out infinite;
}
@keyframes bh-float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-12px); } }
.bh-stage__caption {
    position: absolute; left: 50%; bottom: -4px; transform: translateX(-50%); width: min(92%, 380px);
    display: flex; align-items: center; gap: .85rem; padding: .7rem .7rem .7rem 1.1rem;
    background: rgba(255, 255, 255, .08); border: 1px solid rgba(255, 255, 255, .14); border-radius: 18px;
    backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px);
}
.bh-stage__caption a.bh-stage__name { color: #fff; text-decoration: none; font-weight: 650; display: block; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.bh-stage__caption .bh-price { color: var(--bh-signal); font-size: 1rem; }
.bh-stage__caption .bh-add { background: #fff; color: var(--bh-navy); }
.bh-stage__caption .bh-add:hover { background: var(--bh-signal); }
.bh-stage__dots { position: absolute; right: -6px; top: 50%; transform: translateY(-50%); display: flex; flex-direction: column; gap: .5rem; }
.bh-stage__dots button { width: 10px; height: 10px; border-radius: 999px; border: 0; background: rgba(255, 255, 255, .3); padding: 0; transition: height .35s var(--bh-ease), background .3s; }
.bh-stage__dots button.is-active { height: 28px; background: var(--bh-signal); }
.bh-stage__empty { position: absolute; inset: 27%; display: grid; place-items: center; }
.bh-stage__empty img { width: 70%; animation: bh-float 6s ease-in-out infinite; }

@media (min-width: 992px) { .bh-grid--4 { grid-template-columns: repeat(4, 1fr); } }

/* ---------- Rayons ---------- */
.bh-rayon-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem; }
.bh-rayon {
    position: relative; display: flex; align-items: center; gap: 1rem; padding: 1.25rem 1.25rem;
    background: #fff; border: 1px solid var(--bh-line); border-radius: var(--bh-radius);
    color: var(--bh-ink); text-decoration: none; overflow: hidden;
    transition: border-color .25s, transform .35s var(--bh-ease), box-shadow .35s var(--bh-ease);
}
.bh-rayon__icon {
    width: 54px; height: 54px; border-radius: 16px; flex-shrink: 0; display: grid; place-items: center;
    background: rgba(27, 87, 120, .08); color: var(--bh-petrol); font-size: 1.4rem;
    transition: background .3s, color .3s, transform .45s var(--bh-ease);
}
.bh-rayon strong { display: block; font-size: 1rem; line-height: 1.25; }
.bh-rayon span.small { color: var(--bh-steel); }
.bh-rayon:hover { border-color: var(--bh-petrol); transform: translateY(-3px); box-shadow: 0 18px 30px -24px rgba(14, 34, 51, .6); color: var(--bh-ink); }
.bh-rayon:hover .bh-rayon__icon { background: var(--bh-petrol); color: #fff; transform: rotate(-10deg) scale(1.06); }

/* ---------- Bande conseil ---------- */
.bh-band { display: grid; grid-template-columns: 1.4fr 1fr; gap: 1rem; }
.bh-band__main {
    position: relative; overflow: hidden; border-radius: var(--bh-radius-lg); padding: 2.5rem;
    background: var(--bh-petrol); color: #fff;
}
.bh-band__main h2 { color: #fff; font-size: clamp(1.5rem, 2.6vw, 2rem); max-width: 20ch; }
.bh-band__main p { color: #CFE2EE; max-width: 46ch; }
.bh-band__main::after {
    content: ""; position: absolute; right: -60px; bottom: -60px; width: 240px; height: 240px; border-radius: 50%;
    border: 3px solid rgba(255, 255, 255, .15); border-top-color: transparent; border-bottom-color: transparent;
    animation: bh-spin 18s linear infinite;
}
.bh-band__side { border-radius: var(--bh-radius-lg); padding: 2rem; background: #fff; border: 1px solid var(--bh-line); }
.bh-band__side ol { padding-left: 1.2rem; margin: 1rem 0 0; color: #3A424B; }
.bh-band__side li { margin-bottom: .5rem; }
.bh-band__side li::marker { color: var(--bh-petrol); font-weight: 700; font-family: var(--bh-font-display); }

/* ---------- Blog ---------- */
.bh-post { display: block; background: #fff; border: 1px solid var(--bh-line); border-radius: var(--bh-radius); overflow: hidden; text-decoration: none; color: var(--bh-ink); height: 100%; transition: transform .35s var(--bh-ease), box-shadow .35s; }
.bh-post:hover { transform: translateY(-3px); box-shadow: 0 18px 30px -24px rgba(14, 34, 51, .6); color: var(--bh-ink); }
.bh-post__img { aspect-ratio: 16 / 9; overflow: hidden; background: #E9EFF3; }
.bh-post__img img { width: 100%; height: 100%; object-fit: cover; transition: transform .6s var(--bh-ease); }
.bh-post:hover .bh-post__img img { transform: scale(1.05); }
.bh-post__body { padding: 1.1rem 1.2rem 1.3rem; }
.bh-post__body time { font-size: .85rem; color: var(--bh-steel); }
.bh-post__body h3 { font-size: 1.1rem; margin: .35rem 0 .5rem; }
.bh-post__body p { font-size: .925rem; color: #4A535C; margin: 0; }

.bh-empty { text-align: center; padding: 3rem 1rem; background: #fff; border: 1px dashed var(--bh-line); border-radius: var(--bh-radius); color: var(--bh-steel); }

@media (max-width: 991.98px) {
    .bh-hero__grid { grid-template-columns: 1fr; min-height: 0; padding: 2.5rem 0 3rem; }
    .bh-stage { width: min(88%, 420px); }
    .bh-rayon-grid { grid-template-columns: repeat(2, 1fr); }
    .bh-band { grid-template-columns: 1fr; }
}
@media (max-width: 575.98px) {
    .bh-rayon-grid { gap: .6rem; }
    .bh-rayon { gap: .7rem; padding: .75rem; }
    .bh-rayon__icon { width: 40px; height: 40px; border-radius: 12px; font-size: 1.05rem; }
    .bh-rayon strong { font-size: .95rem; }
    .bh-stage__dots { display: none; }
    .bh-band__main { padding: 1.75rem; }
    .bh-hero__facts { gap: 1rem; }
}
</style>
@endsection

@section('content')

{{-- Vitrine --}}
<section class="bh-hero" aria-label="À la une">
    <div class="container">
        <div class="bh-hero__grid">
            <div>
                <h1>
                    Le bon gadget, livré chez vous.
                    <span class="bh-cycle" aria-hidden="true"><span class="bh-cycle__word" id="bhCycle">{{ $navCategories->first()->name ?? 'Idées cadeaux' }}</span></span>
                </h1>
                <p class="bh-hero__lead">Pour la maison, la cuisine, le téléphone, la voiture ou pour faire plaisir : des gadgets utiles et amusants. Vous commandez en quelques clics et vous payez à la réception.</p>
                <div class="bh-hero__ctas">
                    <a href="{{ route('chopp.roduit') }}" class="bh-btn bh-btn--light"><i class="fas fa-bag-shopping"></i>Voir la boutique</a>
                    <a href="{{ route('chopp.roduit', ['featured' => 1]) }}" class="bh-btn bh-btn--ghost-light">Nos coups de cœur</a>
                </div>
                <div class="bh-hero__facts">
                    <span><i class="fas fa-hand-holding-dollar"></i>Paiement à la livraison</span>
                    <span><i class="fas fa-user-check"></i>Commande sans compte</span>
                </div>
            </div>

            <div class="bh-stage" id="bhStage">
                <span class="bh-stage__glow"></span>
                <span class="bh-stage__ring bh-stage__ring--a"></span>
                <span class="bh-stage__ring bh-stage__ring--b"></span>

                @forelse($showcase as $i => $product)
                    <div class="bh-stage__item {{ $i === 0 ? 'is-active' : '' }}" data-slide="{{ $i }}" data-fly-from>
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" @if($i > 0) loading="lazy" @endif>
                    </div>
                @empty
                    <div class="bh-stage__empty"><img src="{{ asset('assets/buyhere/icon-buyhere-light.png') }}" alt=""></div>
                @endforelse

                @foreach($showcase as $i => $product)
                    <div class="bh-stage__caption" data-caption="{{ $i }}" @if($i > 0) hidden @endif>
                        <div class="flex-grow-1 min-w-0" style="min-width:0">
                            <a href="{{ route('products.show', $product->slug) }}" class="bh-stage__name">{{ $product->name }}</a>
                            <span class="bh-price">{{ $product->formatted_price }}</span>
                        </div>
                        @if($product->is_purchasable)
                            <form action="{{ route('cart.add', $product) }}" method="POST" data-ajax-cart data-image="{{ $product->image_url }}">
                                @csrf
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="bh-add" aria-label="Ajouter {{ $product->name }} au panier"><i class="fas fa-cart-plus"></i></button>
                            </form>
                        @endif
                    </div>
                @endforeach

                @if($showcase->count() > 1)
                    <div class="bh-stage__dots" role="tablist" aria-label="Produits à la une">
                        @foreach($showcase as $i => $product)
                            <button type="button" class="{{ $i === 0 ? 'is-active' : '' }}" data-go="{{ $i }}" aria-label="Voir {{ $product->name }}"></button>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

{{-- Rayons --}}
<section class="bh-section bh-section--tight" aria-labelledby="rayons-title">
    <div class="container">
        <div class="bh-section__head">
            <div>
                <h2 id="rayons-title">Par où commencer ?</h2>
                <p>Choisissez une catégorie, on vous montre ce qu'on a.</p>
            </div>
        </div>
        <div class="bh-rayon-grid">
            @foreach($homeCategories as $cat)
                <a href="{{ $cat->url }}" class="bh-rayon" data-reveal>
                    <span class="bh-rayon__icon"><i class="fas {{ $cat->icon_class }}"></i></span>
                    <span><strong>{{ $cat->name }}</strong><span class="small d-none d-sm-inline">{{ $cat->children->take(2)->pluck('name')->implode(', ') ?: 'Voir les produits' }}</span></span>
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- Coups de cœur --}}
<section class="bh-section bh-section--tight" id="featured-products" aria-labelledby="picks-title">
    <div class="container">
        <div class="bh-section__head">
            <div>
                <h2 id="picks-title">{{ $featuredProducts->isNotEmpty() ? 'Nos coups de cœur' : 'En ce moment' }}</h2>
                <p>Les gadgets que nos clients adorent.</p>
            </div>
            <a href="{{ route('chopp.roduit', $featuredProducts->isNotEmpty() ? ['featured' => 1] : []) }}" class="bh-link">Tout voir <i class="fas fa-arrow-right"></i></a>
        </div>
        @if($picks->isNotEmpty())
            <div class="bh-grid bh-grid--4">
                @foreach($picks as $product)
                    @include('client.partials.product-card', ['product' => $product])
                @endforeach
            </div>
        @else
            <div class="bh-empty">
                <i class="fas fa-box-open fa-2x mb-3 d-block"></i>
                Les premiers produits arrivent bientôt. Ajoutez-les depuis l'administration pour qu'ils apparaissent ici.
            </div>
        @endif
    </div>
</section>

{{-- Conseil + comment commander --}}
<section class="bh-section bh-section--tight" aria-label="Commander chez buyhere">
    <div class="container">
        <div class="bh-band">
            <div class="bh-band__main" data-reveal>
                <h2>Vous cherchez un gadget précis ?</h2>
                <p>Dites-nous ce que vous cherchez et votre budget. On vous répond sur WhatsApp avec les produits qui conviennent.</p>
                <a href="https://wa.me/{{ config('shop.whatsapp') }}?text={{ rawurlencode("Bonjour buyhere, je cherche un gadget, pouvez-vous m'aider ?") }}" target="_blank" rel="noopener" class="bh-btn bh-btn--light mt-2">
                    <i class="fab fa-whatsapp"></i>Demander un conseil
                </a>
            </div>
            <div class="bh-band__side" data-reveal>
                <h3 class="h5 mb-0">Commander en 3 étapes</h3>
                <ol>
                    <li>Ajoutez vos produits au panier.</li>
                    <li>Indiquez votre nom, votre téléphone et votre adresse.</li>
                    <li>On vous appelle pour confirmer, puis vous payez à la livraison.</li>
                </ol>
            </div>
        </div>
    </div>
</section>

{{-- Nouveautés --}}
@if($newest->isNotEmpty())
<section class="bh-section bh-section--tight" aria-labelledby="new-title">
    <div class="container">
        <div class="bh-section__head">
            <div>
                <h2 id="new-title">Nouveautés</h2>
                <p>Les derniers gadgets arrivés en boutique.</p>
            </div>
            <a href="{{ route('chopp.roduit') }}" class="bh-link">Toute la boutique <i class="fas fa-arrow-right"></i></a>
        </div>
        <div class="bh-grid bh-grid--4">
            @foreach($newest as $product)
                @include('client.partials.product-card', ['product' => $product])
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Blog --}}
@if(isset($latestArticles) && $latestArticles->isNotEmpty())
<section class="bh-section" aria-labelledby="blog-title">
    <div class="container">
        <div class="bh-section__head">
            <div>
                <h2 id="blog-title">Idées et astuces</h2>
                <p>Idées cadeaux, astuces et nouveautés.</p>
            </div>
            <a href="{{ route('client.articles.index') }}" class="bh-link">Tous les articles <i class="fas fa-arrow-right"></i></a>
        </div>
        <div class="row g-3">
            @foreach($latestArticles as $article)
                <div class="col-md-4" data-reveal>
                    <a href="{{ route('client.articles.show', $article->slug) }}" class="bh-post">
                        <div class="bh-post__img">
                            @if($article->image)
                                <img src="{{ $article->image_url }}" alt="" loading="lazy">
                            @endif
                        </div>
                        <div class="bh-post__body">
                            <time datetime="{{ $article->created_at->toDateString() }}">{{ $article->created_at->translatedFormat('d F Y') }}</time>
                            <h3>{{ strip_tags($article->title) }}</h3>
                            <p>{{ Str::limit(strip_tags($article->content), 110) }}</p>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@endsection

@section('scripts')
<script>
(function () {
    var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // Mot qui change dans le titre
    var words = @json($navCategories->pluck('name')->values());
    var cycle = document.getElementById('bhCycle');
    if (cycle && words.length && !reduce) {
        var w = 0;
        cycle.textContent = words[0];
        setInterval(function () {
            w = (w + 1) % words.length;
            var next = cycle.cloneNode(false);
            next.textContent = words[w];
            cycle.replaceWith(next);
            cycle = next;
        }, 2200);
    }

    // Vitrine tournante
    var stage = document.getElementById('bhStage');
    if (!stage) return;
    var items = stage.querySelectorAll('[data-slide]');
    var captions = stage.querySelectorAll('[data-caption]');
    var dots = stage.querySelectorAll('[data-go]');
    if (items.length < 2) return;
    var current = 0, timer = null;

    function show(i) {
        current = (i + items.length) % items.length;
        items.forEach(function (el, k) { el.classList.toggle('is-active', k === current); });
        captions.forEach(function (el, k) { el.hidden = k !== current; });
        dots.forEach(function (el, k) { el.classList.toggle('is-active', k === current); });
    }
    function start() { if (!reduce) timer = setInterval(function () { show(current + 1); }, 4500); }
    function stop() { clearInterval(timer); }

    dots.forEach(function (d) { d.addEventListener('click', function () { stop(); show(+d.dataset.go); start(); }); });
    stage.addEventListener('mouseenter', stop);
    stage.addEventListener('mouseleave', start);
    stage.addEventListener('focusin', stop);
    start();
})();
</script>
@endsection
