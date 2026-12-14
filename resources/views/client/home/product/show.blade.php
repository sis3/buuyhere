@extends('client.home.layouts.app')

@php
    $rayons = config('shop.product_types', []);
    $rayon = $product->type && isset($rayons[$product->type]) ? $rayons[$product->type] : null;
    $maxQty = min($product->quantity, (int) config('shop.max_quantity_per_item', 10));
    $images = $productData->images->filter(fn ($img) => ! empty($img->full_url))->values();
    if ($images->isEmpty()) {
        $images = collect([(object) ['full_url' => $product->image_url, 'alt_text' => $product->name]]);
    }
    $labels = ['Type' => 'Rayon', 'SKU' => 'Référence', 'Brand' => 'Marque', 'Weight' => 'Poids', 'Dimensions' => 'Dimensions'];
    $specs = collect($productData->specifications ?? [])->mapWithKeys(function ($value, $key) use ($labels, $rayons) {
        if ($key === 'Type' && isset($rayons[$value])) { $value = $rayons[$value]['label']; }
        return [$labels[$key] ?? $key => $value];
    });
    $reference = $product->sku ?? 'BH-' . str_pad($product->id, 6, '0', STR_PAD_LEFT);
@endphp

@section('title', $product->name . ' | buyhere')
@section('meta-description', $product->meta_description ?? Str::limit(strip_tags($product->description), 160))
@section('og-image', $product->image_url)

@section('styles')
<style>
.bh-product { display: grid; grid-template-columns: 1.1fr 1fr; gap: 3rem; align-items: start; }
.bh-gallery { position: sticky; top: calc(var(--bh-header-h) + 70px); }
.bh-gallery__main {
    position: relative; aspect-ratio: 1 / 1; border-radius: var(--bh-radius-lg); overflow: hidden; cursor: zoom-in;
    background: radial-gradient(circle at 50% 45%, #FFFFFF 0%, #EAF0F4 70%); border: 1px solid var(--bh-line);
}
.bh-gallery__main img { width: 100%; height: 100%; object-fit: contain; padding: 2rem; transition: transform .5s var(--bh-ease), opacity .25s; transform-origin: var(--zx, 50%) var(--zy, 50%); }
.bh-gallery__main.is-zooming img { transform: scale(1.8); }
.bh-gallery__main .bh-card__tags { top: 1rem; left: 1rem; }
.bh-thumbs { display: flex; gap: .6rem; margin-top: .8rem; overflow-x: auto; padding-bottom: .25rem; }
.bh-thumbs button { flex: 0 0 76px; height: 76px; border-radius: 12px; border: 2px solid transparent; background: #fff; padding: 4px; transition: border-color .2s, transform .25s var(--bh-ease); }
.bh-thumbs button img { width: 100%; height: 100%; object-fit: contain; }
.bh-thumbs button:hover { transform: translateY(-2px); }
.bh-thumbs button.active { border-color: var(--bh-petrol); }

.bh-info__brand { display: inline-flex; align-items: center; gap: .45rem; color: var(--bh-petrol); font-weight: 650; text-decoration: none; margin-bottom: .6rem; }
.bh-info h1 { font-size: clamp(1.7rem, 3vw, 2.4rem); margin-bottom: .75rem; }
.bh-rating { color: #E3A008; font-size: .9rem; margin-bottom: 1rem; }
.bh-rating span { color: var(--bh-steel); margin-left: .35rem; }
.bh-buybox { background: #fff; border: 1px solid var(--bh-line); border-radius: var(--bh-radius-lg); padding: 1.5rem; margin: 1.25rem 0; }
.bh-buybox__price { display: flex; align-items: baseline; gap: .75rem; flex-wrap: wrap; }
.bh-buybox__price .bh-price { font-size: 2rem; }
.bh-buybox__price .bh-price-old { display: inline; font-size: 1.05rem; }
.bh-save { background: #FDEBDD; color: #A3561A; font-weight: 700; font-size: .85rem; padding: .2rem .55rem; border-radius: 6px; }
.bh-stock { display: inline-flex; align-items: center; gap: .5rem; font-weight: 600; font-size: .95rem; margin: .9rem 0 1.25rem; }
.bh-stock::before { content: ""; width: 9px; height: 9px; border-radius: 50%; background: currentColor; box-shadow: 0 0 0 0 currentColor; animation: bh-pulse 2s infinite; }
.bh-stock--in { color: var(--bh-ok); }
.bh-stock--low { color: #C26A1E; }
.bh-stock--out { color: #9AA3AB; }
.bh-stock--out::before, .bh-stock--soon::before { animation: none; }
.bh-stock--soon { color: var(--bh-petrol); }
@keyframes bh-pulse { 0% { box-shadow: 0 0 0 0 rgba(31, 138, 91, .45); } 70% { box-shadow: 0 0 0 8px rgba(31, 138, 91, 0); } 100% { box-shadow: 0 0 0 0 rgba(31, 138, 91, 0); } }
.bh-qty { display: inline-flex; align-items: center; border: 1.5px solid var(--bh-line); border-radius: 999px; overflow: hidden; height: 50px; }
.bh-qty button { width: 46px; height: 100%; border: 0; background: transparent; font-size: 1rem; color: var(--bh-ink); transition: background .2s; }
.bh-qty button:hover:not(:disabled) { background: var(--bh-paper); }
.bh-qty button:disabled { color: #C3CBD2; }
.bh-qty input { width: 48px; border: 0; text-align: center; font-weight: 700; font-family: var(--bh-font-display); -moz-appearance: textfield; }
.bh-qty input::-webkit-outer-spin-button, .bh-qty input::-webkit-inner-spin-button { -webkit-appearance: none; }
.bh-buyrow { display: flex; gap: .75rem; flex-wrap: wrap; align-items: center; }
.bh-buyrow .bh-btn { height: 50px; flex: 1 1 180px; }
.bh-perks { list-style: none; padding: 0; margin: 1.25rem 0 0; display: grid; gap: .6rem; font-size: .95rem; color: #3A424B; }
.bh-perks i { width: 1.4rem; color: var(--bh-petrol); }
.bh-short { color: #3A424B; font-size: 1.05rem; }
.bh-ref { font-size: .85rem; color: var(--bh-steel); }

.bh-tabs { margin-top: 4rem; }
.bh-tabs .nav-tabs { border-bottom: 1px solid var(--bh-line); gap: 1.5rem; }
.bh-tabs .nav-link { border: 0; padding: .8rem 0; color: var(--bh-steel); font-weight: 650; position: relative; background: none; }
.bh-tabs .nav-link::after { content: ""; position: absolute; left: 0; right: 0; bottom: -1px; height: 3px; border-radius: 3px; background: var(--bh-petrol); transform: scaleX(0); transition: transform .35s var(--bh-ease); }
.bh-tabs .nav-link.active { color: var(--bh-ink); background: none; }
.bh-tabs .nav-link.active::after { transform: scaleX(1); }
.bh-tabs .tab-content { padding: 2rem 0; }
.bh-description { max-width: 75ch; line-height: 1.7; color: #2F363E; }
.bh-description img { border-radius: var(--bh-radius); }
.bh-specs { width: 100%; max-width: 680px; border-collapse: collapse; }
.bh-specs th, .bh-specs td { padding: .8rem 0; border-bottom: 1px solid var(--bh-line); vertical-align: top; }
.bh-specs th { width: 40%; color: var(--bh-steel); font-weight: 500; }
.bh-specs td { font-weight: 600; }

.bh-zoom { position: fixed; inset: 0; z-index: 2000; background: rgba(14, 34, 51, .92); display: none; place-items: center; padding: 2rem; cursor: zoom-out; }
.bh-zoom.show { display: grid; animation: bh-fade .3s ease both; }
.bh-zoom img { max-height: 90vh; max-width: 92vw; object-fit: contain; animation: bh-zoom-in .4s var(--bh-ease) both; }
.bh-zoom button { position: absolute; top: 1rem; right: 1rem; width: 44px; height: 44px; border-radius: 50%; border: 0; background: #fff; font-size: 1.1rem; }
@keyframes bh-fade { from { opacity: 0; } }
@keyframes bh-zoom-in { from { transform: scale(.9); opacity: 0; } }

@media (max-width: 991.98px) {
    .bh-product { grid-template-columns: 1fr; gap: 1.5rem; }
    .bh-gallery { position: static; }
}
</style>
@endsection

@section('content')
<div class="container py-4">
    <nav aria-label="Fil d'Ariane" class="mb-3">
        <ol class="breadcrumb small mb-0">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Accueil</a></li>
            <li class="breadcrumb-item"><a href="{{ route('chopp.roduit') }}" class="text-decoration-none">Boutique</a></li>
            @if($rayon)
                <li class="breadcrumb-item"><a href="{{ route('chopp.roduit', ['type' => $product->type]) }}" class="text-decoration-none">{{ $rayon['short'] }}</a></li>
            @endif
            <li class="breadcrumb-item active" aria-current="page">{{ Str::limit($product->name, 40) }}</li>
        </ol>
    </nav>

    <div class="bh-product">
        {{-- Photos --}}
        <div class="bh-gallery">
            <div class="bh-gallery__main" id="bhMain" data-fly-from>
                <span class="bh-card__tags">
                    @if($product->is_coming_soon)
                        <span class="bh-tag bh-tag--soon"><i class="fas fa-clock"></i> Bientôt disponible</span>
                    @elseif($product->has_discount)
                        <span class="bh-tag bh-tag--deal">-{{ (int) $product->discount_percentage }} %</span>
                    @endif
                </span>
                <img src="{{ $images->first()->full_url }}" alt="{{ $product->name }}" id="mainImage">
            </div>
            @if($images->count() > 1)
                <div class="bh-thumbs" role="list">
                    @foreach($images as $i => $image)
                        <button type="button" class="{{ $i === 0 ? 'active' : '' }}" data-src="{{ $image->full_url }}" aria-label="Photo {{ $i + 1 }}" role="listitem">
                            <img src="{{ $image->full_url }}" alt="" loading="lazy">
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Infos et achat --}}
        <div class="bh-info">
            @if($product->vendor)
                <a href="{{ route('chopp.roduit', ['search' => $product->vendor]) }}" class="bh-info__brand"><i class="fas fa-tag"></i>{{ $product->vendor }}</a>
            @elseif($rayon)
                <a href="{{ route('chopp.roduit', ['type' => $product->type]) }}" class="bh-info__brand"><i class="fas {{ $rayon['icon'] }}"></i>{{ $rayon['short'] }}</a>
            @endif

            <h1>{{ $product->name }}</h1>

            @if(($product->average_rating ?? 0) > 0)
                <div class="bh-rating" aria-label="Note {{ $product->average_rating }} sur 5">
                    @for($i = 1; $i <= 5; $i++)
                        @if($i <= floor($product->average_rating))<i class="fas fa-star"></i>
                        @elseif($i - 0.5 <= $product->average_rating)<i class="fas fa-star-half-stroke"></i>
                        @else<i class="far fa-star"></i>@endif
                    @endfor
                    <span>{{ $product->reviews_count ?? 0 }} avis</span>
                </div>
            @endif

            <p class="bh-short">{!! $product->short_description ?? e(Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags(str_replace('<', ' <', $product->description)))), 180)) !!}</p>

            <div class="bh-buybox">
                <div class="bh-buybox__price">
                    <span class="bh-price">{{ $product->formatted_price }}</span>
                    @if($product->has_discount)
                        <span class="bh-price-old">{{ $product->formatted_original_price }}</span>
                        <span class="bh-save">Vous économisez {{ \App\Support\Money::format($product->compare_at_price - $product->price) }}</span>
                    @endif
                </div>

                @if($product->is_coming_soon)
                    <div class="bh-stock bh-stock--soon">Bientôt disponible</div>
                @elseif($product->quantity > 10)
                    <div class="bh-stock bh-stock--in">En stock, prêt à être livré</div>
                @elseif($product->quantity > 0)
                    <div class="bh-stock bh-stock--low">Plus que {{ $product->quantity }} en stock</div>
                @else
                    <div class="bh-stock bh-stock--out">Épuisé pour le moment</div>
                @endif

                @if($product->is_purchasable)
                    <form action="{{ route('cart.add', $product) }}" method="POST" id="addToCartForm" data-ajax-cart data-image="{{ $product->image_url }}">
                        @csrf
                        <div class="bh-buyrow">
                            <div class="bh-qty">
                                <button type="button" data-qty="-1" aria-label="Retirer un">−</button>
                                <input type="number" name="quantity" id="quantity" value="1" min="1" max="{{ $maxQty }}" aria-label="Quantité" inputmode="numeric">
                                <button type="button" data-qty="1" aria-label="Ajouter un">+</button>
                            </div>
                            <button type="submit" class="bh-btn bh-btn--primary"><i class="fas fa-cart-plus"></i>Ajouter au panier</button>
                        </div>
                        <button type="submit" name="buy_now" value="1" class="bh-btn bh-btn--ghost bh-btn--block mt-2" style="height:50px">
                            <i class="fas fa-bolt"></i>Commander maintenant
                        </button>
                    </form>
                @elseif($product->is_coming_soon)
                    <p class="mb-0 text-muted">Ce produit arrive bientôt. Écrivez-nous sur WhatsApp pour être prévenu dès qu'il est disponible.</p>
                @else
                    <p class="mb-0 text-muted">Ce produit est épuisé. Écrivez-nous sur WhatsApp pour savoir quand il revient.</p>
                @endif

                <button type="button" class="bh-btn bh-btn--whatsapp bh-btn--block mt-2" style="height:50px" id="bhAskWa">
                    <i class="fab fa-whatsapp"></i>Poser une question sur ce produit
                </button>

                <ul class="bh-perks">
                    <li><i class="fas fa-hand-holding-dollar"></i>Paiement à la livraison, après vérification</li>
                    <li><i class="fas fa-truck-fast"></i>Livraison rapide, on vous appelle avant de passer</li>
                    <li><i class="fas fa-user-check"></i>Commande possible sans créer de compte</li>
                </ul>
            </div>

            <p class="bh-ref mb-0"><i class="fas fa-barcode me-1"></i>Référence : {{ $reference }}</p>
        </div>
    </div>

    {{-- Détails --}}
    <section class="bh-tabs">
        <ul class="nav nav-tabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-description" type="button" role="tab">Description</button>
            </li>
            @if($specs->isNotEmpty())
                <li class="nav-item" role="presentation">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-specs" type="button" role="tab">Caractéristiques</button>
                </li>
            @endif
            <li class="nav-item" role="presentation">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-delivery" type="button" role="tab">Livraison et retours</button>
            </li>
        </ul>
        <div class="tab-content">
            <div class="tab-pane fade show active" id="tab-description" role="tabpanel">
                <div class="bh-description">{!! $product->description !!}</div>
            </div>
            @if($specs->isNotEmpty())
                <div class="tab-pane fade" id="tab-specs" role="tabpanel">
                    <table class="bh-specs">
                        @foreach($specs as $label => $value)
                            <tr><th scope="row">{{ $label }}</th><td>{{ $value }}</td></tr>
                        @endforeach
                    </table>
                </div>
            @endif
            <div class="tab-pane fade" id="tab-delivery" role="tabpanel">
                <div class="bh-description">
                    <p><strong>Livraison.</strong> Après votre commande, on vous appelle pour confirmer l'adresse et l'heure de passage. Vous payez au livreur, une fois le produit entre vos mains.</p>
                    <p class="mb-0"><strong>Un souci ?</strong> Écrivez-nous sur WhatsApp avec votre numéro de commande et on cherche une solution avec vous. Les conditions de retour sont détaillées dans nos <a href="{{ route('terms.of.use') }}">conditions d'utilisation</a>.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Produits similaires --}}
    @if($relatedProducts->isNotEmpty())
        <section class="bh-section--tight pt-0" aria-labelledby="related-title">
            <div class="bh-section__head">
                <h2 id="related-title">Vous aimerez aussi</h2>
            </div>
            <div class="bh-grid">
                @foreach($relatedProducts as $related)
                    @php $relatedImage = \App\Models\Product::resolveImageUrl($related->image); @endphp
                    <article class="bh-card" data-reveal data-fly-from>
                        <a href="{{ route('products.show', $related->slug) }}" class="bh-card__media" tabindex="-1" aria-hidden="true">
                            @if($related->has_discount)
                                <span class="bh-card__tags"><span class="bh-tag bh-tag--deal">Promo</span></span>
                            @endif
                            <img src="{{ $relatedImage }}" alt="{{ $related->name }}" loading="lazy">
                        </a>
                        <div class="bh-card__body">
                            <a href="{{ route('products.show', $related->slug) }}" class="bh-card__title">{{ $related->name }}</a>
                            <div class="bh-card__foot">
                                <div>
                                    @if($related->has_discount)
                                        <span class="bh-price-old">{{ \App\Support\Money::format($related->original_price) }}</span>
                                    @endif
                                    <span class="bh-price">{{ \App\Support\Money::format($related->price) }}</span>
                                </div>
                                <form action="{{ route('cart.add', $related->id) }}" method="POST" data-ajax-cart data-image="{{ $relatedImage }}">
                                    @csrf
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="bh-add" aria-label="Ajouter {{ $related->name }} au panier"><i class="fas fa-cart-plus"></i></button>
                                </form>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @endif
</div>

<div class="bh-zoom" id="bhZoom" role="dialog" aria-label="Photo agrandie">
    <button type="button" aria-label="Fermer"><i class="fas fa-xmark"></i></button>
    <img src="" alt="{{ $product->name }}">
</div>
@endsection

@section('scripts')
<script>
(function () {
    var main = document.getElementById('bhMain');
    var mainImg = document.getElementById('mainImage');
    var zoom = document.getElementById('bhZoom');
    var fine = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

    // Miniatures
    document.querySelectorAll('.bh-thumbs button').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.querySelectorAll('.bh-thumbs button').forEach(function (b) { b.classList.remove('active'); });
            btn.classList.add('active');
            mainImg.style.opacity = 0;
            setTimeout(function () { mainImg.src = btn.dataset.src; mainImg.style.opacity = 1; }, 180);
        });
    });

    // Loupe au survol (souris uniquement)
    if (fine) {
        main.addEventListener('mousemove', function (e) {
            var r = main.getBoundingClientRect();
            main.style.setProperty('--zx', ((e.clientX - r.left) / r.width * 100) + '%');
            main.style.setProperty('--zy', ((e.clientY - r.top) / r.height * 100) + '%');
            main.classList.add('is-zooming');
        });
        main.addEventListener('mouseleave', function () { main.classList.remove('is-zooming'); });
    }

    // Plein écran
    function openZoom() { zoom.querySelector('img').src = mainImg.src; zoom.classList.add('show'); document.body.style.overflow = 'hidden'; }
    function closeZoom() { zoom.classList.remove('show'); document.body.style.overflow = ''; }
    main.addEventListener('click', openZoom);
    zoom.addEventListener('click', closeZoom);
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeZoom(); });

    // Quantité
    var qty = document.getElementById('quantity');
    if (qty) {
        var min = 1, max = parseInt(qty.max, 10) || 1;
        var minus = document.querySelector('[data-qty="-1"]'), plus = document.querySelector('[data-qty="1"]');
        var sync = function () {
            var v = Math.max(min, Math.min(max, parseInt(qty.value, 10) || 1));
            qty.value = v; minus.disabled = v <= min; plus.disabled = v >= max;
        };
        document.querySelectorAll('[data-qty]').forEach(function (b) {
            b.addEventListener('click', function () { qty.value = (parseInt(qty.value, 10) || 1) + parseInt(b.dataset.qty, 10); sync(); });
        });
        qty.addEventListener('change', sync);
        sync();
    }

    // Question WhatsApp
    document.getElementById('bhAskWa').addEventListener('click', function () {
        var msg = 'Bonjour buyhere, j\'ai une question sur ce produit :\n' + @json($product->name) + ' (' + @json(\App\Support\Money::format($product->price)) + ')\n' + window.location.href;
        window.open('https://wa.me/{{ config('shop.whatsapp') }}?text=' + encodeURIComponent(msg), '_blank', 'noopener');
    });
})();
</script>
@endsection
