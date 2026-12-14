@extends('client.home.layouts.app')

@php
    $rayons = config('shop.product_types', []);
    $type = request('type');
    $rayon = $type && isset($rayons[$type]) ? $rayons[$type] : null;
    $pageTitle = request('search')
        ? 'Résultats pour « ' . request('search') . ' »'
        : ($rayon['label'] ?? (request('featured') ? 'Nos coups de cœur' : 'Toute la boutique'));
    $hasFilters = request()->hasAny(['search', 'type', 'min_price', 'max_price', 'featured']) && collect(request()->only(['search', 'type', 'min_price', 'max_price', 'featured']))->filter()->isNotEmpty();
    $sorts = [
        '' => 'Les plus récents',
        'price_asc' => 'Prix croissant',
        'price_desc' => 'Prix décroissant',
        'name_asc' => 'Nom de A à Z',
    ];
@endphp

@section('title', $pageTitle . ' | buyhere')
@section('meta-description', 'Téléphones, audio, montres connectées, gaming et accessoires sur buyhere. Paiement à la livraison.')

@section('styles')
<style>
.bh-shop { display: grid; grid-template-columns: 250px 1fr; gap: 2rem; align-items: start; }
.bh-filters { position: sticky; top: calc(var(--bh-header-h) + 70px); background: #fff; border: 1px solid var(--bh-line); border-radius: var(--bh-radius); padding: 1.25rem; }
.bh-filters h2 { font-family: var(--bh-font); font-size: .95rem; font-weight: 700; margin: 0 0 .75rem; }
.bh-filters + .bh-filters { margin-top: 1rem; }
.bh-filter-list { list-style: none; padding: 0; margin: 0 0 1.25rem; }
.bh-filter-list a { display: flex; align-items: center; gap: .6rem; padding: .45rem .55rem; border-radius: 8px; color: #3A424B; text-decoration: none; font-size: .95rem; transition: background .2s, color .2s, padding .25s var(--bh-ease); }
.bh-filter-list a i { width: 1.1rem; text-align: center; color: var(--bh-steel); }
.bh-filter-list a:hover { background: var(--bh-paper); color: var(--bh-petrol); padding-left: .8rem; }
.bh-filter-list a.active { background: rgba(27, 87, 120, .09); color: var(--bh-petrol); font-weight: 650; }
.bh-filter-list a.active i { color: var(--bh-petrol); }
.bh-price-range { display: grid; grid-template-columns: 1fr 1fr; gap: .5rem; }
.bh-price-range .form-control { padding: .5rem .65rem; font-size: .9rem; }
.bh-toolbar { display: flex; align-items: center; justify-content: space-between; gap: 1rem; flex-wrap: wrap; margin-bottom: 1.25rem; }
.bh-toolbar__count { color: var(--bh-steel); }
.bh-toolbar__count strong { color: var(--bh-ink); }
.bh-toolbar .form-select { width: auto; min-width: 200px; border-radius: 999px; }
.bh-chips { display: flex; gap: .5rem; flex-wrap: wrap; margin-bottom: 1.25rem; }
.bh-chip { display: inline-flex; align-items: center; gap: .45rem; padding: .35rem .5rem .35rem .8rem; border-radius: 999px; background: #fff; border: 1px solid var(--bh-line); font-size: .875rem; color: var(--bh-ink); text-decoration: none; animation: bh-word-in .35s var(--bh-ease) both; }
.bh-chip i { width: 20px; height: 20px; display: grid; place-items: center; border-radius: 50%; background: var(--bh-paper); font-size: .7rem; transition: background .2s, color .2s; }
.bh-chip:hover i { background: #C0392B; color: #fff; }
@keyframes bh-word-in { from { opacity: 0; transform: translateY(6px); } to { opacity: 1; transform: none; } }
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
</style>
@endsection

@section('content')
<header class="bh-pagehead">
    <div class="container position-relative" style="z-index:1">
        <nav aria-label="Fil d'Ariane">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Accueil</a></li>
                @if($rayon)
                    <li class="breadcrumb-item"><a href="{{ route('chopp.roduit') }}">Boutique</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $rayon['short'] }}</li>
                @else
                    <li class="breadcrumb-item active" aria-current="page">Boutique</li>
                @endif
            </ol>
        </nav>
        <h1>
            @if($rayon)<i class="fas {{ $rayon['icon'] }} me-2" style="color:var(--bh-signal);font-size:.8em"></i>@endif{{ $pageTitle }}
        </h1>
        <p>Tous nos prix sont TTC. Vous payez à la livraison, après avoir vu le produit.</p>
    </div>
</header>

<div class="container py-4 py-lg-5">
    <div class="bh-shop">
        {{-- Filtres --}}
        <div class="bh-filters-wrap" id="bhFilters">
            <div class="bh-filters">
                <h2>Rayons</h2>
                <ul class="bh-filter-list">
                    <li><a href="{{ route('chopp.roduit', request()->except(['type', 'page', 'featured'])) }}" class="{{ ! $type && ! request('featured') ? 'active' : '' }}"><i class="fas fa-grip"></i>Tout voir</a></li>
                    @foreach($rayons as $key => $r)
                        <li><a href="{{ route('chopp.roduit', array_merge(request()->except(['type', 'page', 'featured']), ['type' => $key])) }}" class="{{ $type === $key ? 'active' : '' }}"><i class="fas {{ $r['icon'] }}"></i>{{ $r['short'] }}</a></li>
                    @endforeach
                    <li><a href="{{ route('chopp.roduit', array_merge(request()->except(['type', 'page', 'featured']), ['featured' => 1])) }}" class="{{ request('featured') ? 'active' : '' }}"><i class="fas fa-bolt" style="color:var(--bh-deal)"></i>Coups de cœur</a></li>
                </ul>

                <h2>Budget (FCFA)</h2>
                <form action="{{ route('chopp.roduit') }}" method="GET">
                    @foreach(request()->only(['type', 'search', 'sort', 'featured']) as $k => $v)
                        @if($v !== null && $v !== '')<input type="hidden" name="{{ $k }}" value="{{ $v }}">@endif
                    @endforeach
                    <div class="bh-price-range mb-2">
                        <input type="number" min="0" step="1000" name="min_price" class="form-control" placeholder="Min" value="{{ request('min_price') }}" aria-label="Prix minimum">
                        <input type="number" min="0" step="1000" name="max_price" class="form-control" placeholder="Max" value="{{ request('max_price') }}" aria-label="Prix maximum">
                    </div>
                    <button type="submit" class="bh-btn bh-btn--primary bh-btn--block" style="padding:.6rem 1rem">Appliquer le budget</button>
                </form>
            </div>
        </div>

        {{-- Produits --}}
        <div>
            <div class="bh-toolbar">
                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="bh-btn bh-btn--ghost bh-filters-toggle" style="padding:.55rem 1rem" onclick="document.getElementById('bhFilters').classList.toggle('show')">
                        <i class="fas fa-sliders"></i>Filtres
                    </button>
                    <span class="bh-toolbar__count"><strong>{{ $products->total() }}</strong> produit{{ $products->total() > 1 ? 's' : '' }}</span>
                </div>
                <form action="{{ route('chopp.roduit') }}" method="GET">
                    @foreach(request()->except(['sort', 'page']) as $k => $v)
                        @if(is_string($v) && $v !== '')<input type="hidden" name="{{ $k }}" value="{{ $v }}">@endif
                    @endforeach
                    <label for="sort" class="visually-hidden">Trier par</label>
                    <select name="sort" id="sort" class="form-select" onchange="this.form.submit()">
                        @foreach($sorts as $value => $label)
                            <option value="{{ $value }}" @selected(request('sort', '') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </form>
            </div>

            @if($hasFilters)
                <div class="bh-chips" aria-label="Filtres actifs">
                    @if(request('search'))
                        <a class="bh-chip" href="{{ route('chopp.roduit', request()->except(['search', 'page'])) }}">« {{ request('search') }} »<i class="fas fa-xmark"></i></a>
                    @endif
                    @if($rayon)
                        <a class="bh-chip" href="{{ route('chopp.roduit', request()->except(['type', 'page'])) }}">{{ $rayon['short'] }}<i class="fas fa-xmark"></i></a>
                    @endif
                    @if(request('featured'))
                        <a class="bh-chip" href="{{ route('chopp.roduit', request()->except(['featured', 'page'])) }}">Coups de cœur<i class="fas fa-xmark"></i></a>
                    @endif
                    @if(request('min_price'))
                        <a class="bh-chip" href="{{ route('chopp.roduit', request()->except(['min_price', 'page'])) }}">À partir de {{ \App\Support\Money::format(request('min_price')) }}<i class="fas fa-xmark"></i></a>
                    @endif
                    @if(request('max_price'))
                        <a class="bh-chip" href="{{ route('chopp.roduit', request()->except(['max_price', 'page'])) }}">Jusqu'à {{ \App\Support\Money::format(request('max_price')) }}<i class="fas fa-xmark"></i></a>
                    @endif
                    <a class="bh-link small align-self-center ms-1" href="{{ route('chopp.roduit') }}">Tout effacer</a>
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
                    <h2 class="h5">Aucun produit ne correspond</h2>
                    <p class="text-muted mb-3">Essayez un autre mot, élargissez votre budget ou retirez un filtre.</p>
                    <a href="{{ route('chopp.roduit') }}" class="bh-btn bh-btn--primary">Voir toute la boutique</a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
