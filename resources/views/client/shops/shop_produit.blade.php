@extends('client.home.layouts.app')

@php
    $category = $category ?? null;
    $categoryNode = $categoryNode ?? null;
    $ancestors = $ancestors ?? collect();
    $tree = $tree ?? collect();
    $parent = $ancestors->last();
    // Sous-catégories à afficher : enfants de la catégorie, sinon ses sœurs, sinon les catégories principales
    $subcats = $categoryNode && $categoryNode->children->isNotEmpty()
        ? $categoryNode->children
        : ($category ? collect() : $tree);
    $siblingsNode = $parentNode ?? null;
    $sidebarList = $categoryNode && $categoryNode->children->isNotEmpty()
        ? $categoryNode->children
        : ($siblingsNode ? $siblingsNode->children : $tree);

    $baseUrl = $category ? route('categories.show', $category->slug) : route('chopp.roduit');
    $pageTitle = request('search')
        ? 'Résultats pour « ' . request('search') . ' »'
        : ($category->name ?? (request('promo') ? 'Promotions' : (request('featured') ? 'Nos coups de cœur' : 'Toute la boutique')));
    $active = collect(request()->only(['search', 'min_price', 'max_price', 'featured', 'promo', 'dispo']))->filter(fn ($v) => $v !== null && $v !== '');
    $sorts = ['' => 'Les plus récents', 'price_asc' => 'Prix croissant', 'price_desc' => 'Prix décroissant', 'name_asc' => 'Nom de A à Z'];
    $keep = fn (array $except) => array_filter(request()->except(array_merge($except, ['page'])), fn ($v) => is_string($v) && $v !== '');
@endphp

@section('title', $pageTitle . ' | buyhere')
@section('meta-description', $category?->meta_description ?: ($category?->description ? Str::limit(strip_tags($category->description), 155) : 'Gadgets en tout genre sur buyhere : maison, téléphonie, audio, beauté, auto, jeux et idées cadeaux. Paiement à la livraison.'))

@section('styles')
<style>
.bh-shop { display: grid; grid-template-columns: 260px minmax(0, 1fr); gap: 2rem; align-items: start; }
.bh-shop > * { min-width: 0; }
.bh-filters { position: sticky; top: calc(var(--bh-header-h) + 64px); background: #fff; border: 1px solid var(--bh-line); border-radius: var(--bh-radius); padding: 1.2rem; }
.bh-filters h2 { font-family: var(--bh-font); font-size: .95rem; font-weight: 700; margin: 0 0 .65rem; }
.bh-filters hr { border-color: var(--bh-line); opacity: 1; margin: 1.1rem 0; }
.bh-back { display: inline-flex; align-items: center; gap: .45rem; font-size: .9rem; font-weight: 600; text-decoration: none; margin-bottom: .6rem; }
.bh-filter-list { list-style: none; padding: 0; margin: 0; }
.bh-filter-list a { display: flex; align-items: center; gap: .6rem; padding: .45rem .55rem; border-radius: 8px; color: #3A424B; text-decoration: none; font-size: .95rem; transition: background .2s, color .2s, padding .25s var(--bh-ease); }
.bh-filter-list a i { width: 1.1rem; text-align: center; color: var(--bh-steel); }
.bh-filter-list a small { margin-left: auto; color: #98A1A9; font-size: .8rem; }
.bh-filter-list a:hover { background: var(--bh-paper); color: var(--bh-petrol); padding-left: .8rem; }
.bh-filter-list a.active { background: rgba(27, 87, 120, .09); color: var(--bh-petrol); font-weight: 650; }
.bh-price-range { display: grid; grid-template-columns: 1fr 1fr; gap: .5rem; }
.bh-price-range .form-control { padding: .5rem .65rem; font-size: .9rem; }
.bh-switch { display: flex; align-items: center; justify-content: space-between; gap: .75rem; padding: .35rem 0; font-size: .95rem; color: #3A424B; text-decoration: none; }
.bh-switch:hover { color: var(--bh-petrol); }
.bh-switch span.knob { width: 38px; height: 22px; border-radius: 999px; background: #D5DDE3; position: relative; flex-shrink: 0; transition: background .25s; }
.bh-switch span.knob::after { content: ""; position: absolute; top: 3px; left: 3px; width: 16px; height: 16px; border-radius: 50%; background: #fff; transition: transform .3s var(--bh-ease); box-shadow: 0 1px 2px rgba(0,0,0,.2); }
.bh-switch.on span.knob { background: var(--bh-petrol); }
.bh-switch.on span.knob::after { transform: translateX(16px); }

.bh-subcats { display: flex; gap: .6rem; overflow-x: auto; padding-bottom: .35rem; margin-bottom: 1.25rem; scrollbar-width: thin; }
.bh-subcat { flex: 0 0 auto; display: inline-flex; align-items: center; gap: .55rem; padding: .55rem .95rem .55rem .6rem; background: #fff; border: 1px solid var(--bh-line); border-radius: 999px; color: var(--bh-ink); text-decoration: none; font-weight: 600; font-size: .925rem; transition: border-color .2s, transform .3s var(--bh-ease), box-shadow .3s; }
.bh-subcat span.ic { width: 30px; height: 30px; border-radius: 50%; background: rgba(27, 87, 120, .08); color: var(--bh-petrol); display: grid; place-items: center; font-size: .85rem; transition: background .2s, color .2s; }
.bh-subcat:hover { border-color: var(--bh-petrol); transform: translateY(-2px); box-shadow: 0 10px 20px -16px rgba(14, 34, 51, .6); color: var(--bh-ink); }
.bh-subcat:hover span.ic { background: var(--bh-petrol); color: #fff; }

.bh-toolbar { display: flex; align-items: center; justify-content: space-between; gap: 1rem; flex-wrap: wrap; margin-bottom: 1.1rem; }
.bh-toolbar__count { color: var(--bh-steel); }
.bh-toolbar__count strong { color: var(--bh-ink); }
.bh-toolbar .form-select { width: auto; min-width: 200px; border-radius: 999px; }
.bh-chips { display: flex; gap: .5rem; flex-wrap: wrap; margin-bottom: 1.1rem; }
.bh-chip { display: inline-flex; align-items: center; gap: .45rem; padding: .35rem .5rem .35rem .8rem; border-radius: 999px; background: #fff; border: 1px solid var(--bh-line); font-size: .875rem; color: var(--bh-ink); text-decoration: none; }
.bh-chip i { width: 20px; height: 20px; display: grid; place-items: center; border-radius: 50%; background: var(--bh-paper); font-size: .7rem; transition: background .2s, color .2s; }
.bh-chip:hover i { background: #C0392B; color: #fff; }
.bh-empty { text-align: center; padding: 3.5rem 1rem; background: #fff; border: 1px dashed var(--bh-line); border-radius: var(--bh-radius); }
.bh-empty i { font-size: 2.2rem; color: var(--bh-steel); margin-bottom: 1rem; }
.bh-filters-toggle { display: none; }
@media (max-width: 991.98px) {
    .bh-shop { grid-template-columns: 1fr; }
    .bh-filters-wrap { display: none; }
    .bh-filters-wrap.show { display: block; }
    .bh-filters { position: static; }
    .bh-filters-toggle { display: inline-flex; }
}
@media (max-width: 575.98px) {
    .bh-toolbar .form-select { min-width: 0; width: 100%; }
    .bh-toolbar > form { flex: 1 1 100%; }
}
</style>
@endsection

@section('content')
<header class="bh-pagehead">
    <div class="container position-relative" style="z-index:1">
        <nav aria-label="Fil d'Ariane">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Accueil</a></li>
                <li class="breadcrumb-item"><a href="{{ route('chopp.roduit') }}">Boutique</a></li>
                @foreach($ancestors as $ancestor)
                    <li class="breadcrumb-item"><a href="{{ $ancestor->url }}">{{ $ancestor->name }}</a></li>
                @endforeach
                @if($category)
                    <li class="breadcrumb-item active" aria-current="page">{{ $category->name }}</li>
                @endif
            </ol>
        </nav>
        <h1>@if($category && $category->icon)<i class="fas {{ $category->icon }} me-2" style="color:var(--bh-signal);font-size:.8em"></i>@endif{{ $pageTitle }}</h1>
        <p>{{ $category?->description ? Str::limit(strip_tags($category->description), 180) : 'Vous payez à la livraison. Un produit épuisé ? Demandez à être prévenu dès son retour.' }}</p>
    </div>
</header>

<div class="container py-4 py-lg-5">
    <div class="bh-shop">
        {{-- Filtres --}}
        <aside class="bh-filters-wrap" id="bhFilters">
            <div class="bh-filters">
                @if($category)
                    <a href="{{ $parent ? $parent->url : route('chopp.roduit') }}" class="bh-back"><i class="fas fa-arrow-left"></i>{{ $parent ? $parent->name : 'Toutes les catégories' }}</a>
                @endif
                <h2>{{ $category ? ($categoryNode && $categoryNode->children->isNotEmpty() ? 'Sous-catégories' : 'Dans la même catégorie') : 'Catégories' }}</h2>
                <ul class="bh-filter-list">
                    @if($category && $categoryNode && $categoryNode->children->isNotEmpty())
                        <li><a href="{{ $category->url }}" class="active"><i class="fas fa-grip"></i>Tout {{ Str::lcfirst($category->name) }}</a></li>
                    @endif
                    @foreach($sidebarList as $node)
                        <li><a href="{{ $node->url }}" class="{{ $category && $category->id === $node->id ? 'active' : '' }}"><i class="fas {{ $node->icon_class }}"></i>{{ $node->name }}@if($node->products_count)<small>{{ $node->products_count }}</small>@endif</a></li>
                    @endforeach
                </ul>

                <hr>
                <h2>Budget (FCFA)</h2>
                <form action="{{ $baseUrl }}" method="GET">
                    @foreach($keep(['min_price', 'max_price']) as $k => $v)
                        <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                    @endforeach
                    <div class="bh-price-range mb-2">
                        <input type="number" min="0" step="500" name="min_price" class="form-control" placeholder="Min" value="{{ request('min_price') }}" aria-label="Prix minimum">
                        <input type="number" min="0" step="500" name="max_price" class="form-control" placeholder="Max" value="{{ request('max_price') }}" aria-label="Prix maximum">
                    </div>
                    <button type="submit" class="bh-btn bh-btn--primary bh-btn--block" style="padding:.6rem 1rem">Appliquer</button>
                </form>

                <hr>
                @foreach(['dispo' => 'Disponible tout de suite', 'promo' => 'En promotion', 'featured' => 'Coups de cœur'] as $key => $label)
                    <a class="bh-switch {{ request($key) ? 'on' : '' }}" href="{{ $baseUrl . (($q = http_build_query(request($key) ? $keep([$key]) : array_merge($keep([$key]), [$key => 1]))) ? '?' . $q : '') }}">
                        {{ $label }}<span class="knob" aria-hidden="true"></span>
                    </a>
                @endforeach
            </div>
        </aside>

        {{-- Produits --}}
        <div>
            @if($subcats->isNotEmpty())
                <nav class="bh-subcats" aria-label="{{ $category ? 'Sous-catégories' : 'Catégories' }}">
                    @foreach($subcats as $node)
                        <a href="{{ $node->url }}" class="bh-subcat" data-reveal><span class="ic"><i class="fas {{ $node->icon_class }}"></i></span>{{ $node->name }}</a>
                    @endforeach
                </nav>
            @endif

            <div class="bh-toolbar">
                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="bh-btn bh-btn--ghost bh-filters-toggle" style="padding:.55rem 1rem" onclick="document.getElementById('bhFilters').classList.toggle('show')">
                        <i class="fas fa-sliders"></i>Filtres
                    </button>
                    <span class="bh-toolbar__count"><strong>{{ $products->total() }}</strong> produit{{ $products->total() > 1 ? 's' : '' }}</span>
                </div>
                <form action="{{ $baseUrl }}" method="GET">
                    @foreach($keep(['sort']) as $k => $v)
                        <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                    @endforeach
                    <label for="sort" class="visually-hidden">Trier par</label>
                    <select name="sort" id="sort" class="form-select" onchange="this.form.submit()">
                        @foreach($sorts as $value => $label)
                            <option value="{{ $value }}" @selected(request('sort', '') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </form>
            </div>

            @if($active->isNotEmpty())
                @php $chipUrl = fn ($key) => $baseUrl . (($q = http_build_query($keep([$key]))) ? '?' . $q : ''); @endphp
                <div class="bh-chips" aria-label="Filtres actifs">
                    @if(request('search'))<a class="bh-chip" href="{{ $chipUrl('search') }}">« {{ request('search') }} »<i class="fas fa-xmark"></i></a>@endif
                    @if(request('min_price'))<a class="bh-chip" href="{{ $chipUrl('min_price') }}">À partir de {{ \App\Support\Money::format(request('min_price')) }}<i class="fas fa-xmark"></i></a>@endif
                    @if(request('max_price'))<a class="bh-chip" href="{{ $chipUrl('max_price') }}">Jusqu'à {{ \App\Support\Money::format(request('max_price')) }}<i class="fas fa-xmark"></i></a>@endif
                    @if(request('dispo'))<a class="bh-chip" href="{{ $chipUrl('dispo') }}">Disponible tout de suite<i class="fas fa-xmark"></i></a>@endif
                    @if(request('promo'))<a class="bh-chip" href="{{ $chipUrl('promo') }}">En promotion<i class="fas fa-xmark"></i></a>@endif
                    @if(request('featured'))<a class="bh-chip" href="{{ $chipUrl('featured') }}">Coups de cœur<i class="fas fa-xmark"></i></a>@endif
                    <a class="bh-link small align-self-center ms-1" href="{{ $baseUrl }}">Tout effacer</a>
                </div>
            @endif

            @if($products->count())
                <div class="bh-grid">
                    @foreach($products as $product)
                        @include('client.partials.product-card', ['product' => $product])
                    @endforeach
                </div>
                <div class="d-flex justify-content-center mt-4">
                    {{ $products->links('pagination::bootstrap-5') }}
                </div>
            @else
                <div class="bh-empty">
                    <i class="fas fa-magnifying-glass d-block"></i>
                    <h2 class="h5">{{ $category && $active->isEmpty() ? 'Pas encore de produit dans cette catégorie' : 'Aucun produit ne correspond' }}</h2>
                    <p class="text-muted mb-3">{{ $category && $active->isEmpty() ? 'De nouveaux produits arrivent régulièrement. Jetez un œil aux autres catégories en attendant.' : 'Essayez un autre mot, élargissez votre budget ou retirez un filtre.' }}</p>
                    <a href="{{ route('chopp.roduit') }}" class="bh-btn bh-btn--primary">Voir toute la boutique</a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
