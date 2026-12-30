{{-- Carte produit buyhere. Variables : $product (App\Models\Product) --}}
@php
    $cardCategory = $product->display_category;
@endphp
<article class="bh-card" data-reveal data-fly-from>
    <a href="{{ route('products.show', $product->slug) }}" class="bh-card__media" tabindex="-1" aria-hidden="true">
        <span class="bh-card__tags">
            @if($product->is_coming_soon)
                <span class="bh-tag bh-tag--soon"><i class="fas fa-clock"></i> Bientôt</span>
            @elseif($product->quantity <= 0)
                <span class="bh-tag bh-tag--out">Épuisé</span>
            @else
                @if($product->has_discount)
                    <span class="bh-tag bh-tag--deal">-{{ (int) $product->discount_percentage }} %</span>
                @endif
                @if($product->quantity <= 5)
                    <span class="bh-tag bh-tag--low">Plus que {{ $product->quantity }}</span>
                @endif
            @endif
        </span>
        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy">
    </a>
    <div class="bh-card__body">
        @if($product->vendor || $cardCategory)
            <span class="bh-card__brand">{{ $product->vendor ?: $cardCategory->name }}</span>
        @endif
        <a href="{{ route('products.show', $product->slug) }}" class="bh-card__title">{{ $product->name }}</a>
        <div class="bh-card__foot">
            <div>
                @if($product->has_discount)
                    <span class="bh-price-old">{{ $product->formatted_original_price }}</span>
                @endif
                <span class="bh-price">{{ $product->formatted_price }}</span>
            </div>
            @if($product->is_purchasable)
                <form action="{{ route('cart.add', $product) }}" method="POST" data-ajax-cart data-image="{{ $product->image_url }}">
                    @csrf
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit" class="bh-add" aria-label="Ajouter {{ $product->name }} au panier" title="Ajouter au panier">
                        <i class="fas fa-cart-plus"></i>
                    </button>
                </form>
            @else
                <a href="{{ route('products.show', $product->slug) }}#alerte" class="bh-add bh-add--notify" aria-label="Être prévenu quand {{ $product->name }} sera disponible" title="Me prévenir quand il arrive">
                    <i class="fas fa-bell"></i>
                </a>
            @endif
        </div>
    </div>
</article>
