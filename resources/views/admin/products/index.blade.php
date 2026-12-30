@extends('admin.layouts.app')

@section('title', 'Produits')
@section('page_title', 'Produits')
@section('page_subtitle', $products->total() . ' produit' . ($products->total() > 1 ? 's' : '') . (request()->hasAny(['search', 'category', 'stock', 'featured']) ? ' trouvés avec ces filtres' : ' au catalogue'))
@section('page_actions')
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary"><i class="fas fa-plus me-1"></i>Nouveau produit</a>
@endsection

@section('content')
<div class="ad-card mb-3">
    <form class="ad-card__body d-flex flex-wrap gap-2 align-items-center" method="GET" action="{{ route('admin.products.index') }}">
        <div class="ad-search d-flex" style="background:#fff;border-color:var(--ad-line);width:min(320px,100%)">
            <i class="fas fa-magnifying-glass"></i>
            <input type="search" name="search" value="{{ request('search') }}" placeholder="Nom, référence ou marque" aria-label="Rechercher">
        </div>
        <select name="category" class="form-select" style="width:auto;min-width:220px" aria-label="Catégorie" onchange="this.form.submit()">
            <option value="">Toutes les catégories</option>
            <option value="none" @selected(request('category') === 'none')>Sans catégorie</option>
            @foreach($categoryOptions as $opt)
                <option value="{{ $opt['category']->id }}" @selected((string) request('category') === (string) $opt['category']->id)>{{ str_repeat('— ', $opt['depth']) . $opt['category']->name }}</option>
            @endforeach
        </select>
        <select name="stock" class="form-select" style="width:auto" aria-label="Disponibilité" onchange="this.form.submit()">
            <option value="">Tous les stocks</option>
            @foreach($stockFilters as $key => $label)
                <option value="{{ $key }}" @selected(request('stock') === $key)>{{ $label }}</option>
            @endforeach
        </select>
        <label class="form-check form-switch m-0 ms-1">
            <input class="form-check-input" type="checkbox" name="featured" value="1" @checked(request('featured')) onchange="this.form.submit()">
            <span class="form-check-label">Coups de cœur</span>
        </label>
        <button class="btn btn-light">Filtrer</button>
        @if(request()->hasAny(['search', 'category', 'stock', 'featured']))
            <a href="{{ route('admin.products.index') }}" class="small text-decoration-none ms-1">Effacer les filtres</a>
        @endif
    </form>
</div>

<div class="ad-card">
    @if($products->isEmpty())
        <div class="ad-empty">
            <i class="fas fa-box-open d-block"></i>
            <p class="mb-3">Aucun produit ne correspond.</p>
            <a href="{{ route('admin.products.create') }}" class="btn btn-primary">Ajouter un produit</a>
        </div>
    @else
        <div class="table-responsive">
            <table class="ad-table">
                <thead>
                    <tr><th>Produit</th><th>Catégorie</th><th class="text-end">Prix</th><th>Stock</th><th>Alertes</th><th>Visibilité</th><th class="text-end">Actions</th></tr>
                </thead>
                <tbody>
                @foreach($products as $product)
                    @php $cat = $product->display_category; @endphp
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <img src="{{ $product->image_url }}" alt="" class="ad-thumb">
                                <div style="min-width:0">
                                    <a href="{{ route('admin.products.edit', $product) }}" class="fw-semibold text-decoration-none">{{ $product->name }}</a>
                                    <div class="small ad-muted">{{ collect([$product->vendor, $product->sku])->filter()->implode(' · ') ?: 'Sans marque' }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="small">
                            @if($cat)
                                <a href="{{ route('admin.products.index', ['category' => $cat->id]) }}" class="text-decoration-none">{{ $cat->name }}</a>
                                @if($product->categories->count() > 1)<span class="ad-muted">+{{ $product->categories->count() - 1 }}</span>@endif
                            @else
                                <span class="ad-pill ad-pill--warn">À ranger</span>
                            @endif
                        </td>
                        <td class="text-end text-nowrap">
                            <span class="fw-semibold">{{ $product->formatted_price }}</span>
                            @if($product->has_discount)<div class="small ad-muted text-decoration-line-through">{{ $product->formatted_original_price }}</div>@endif
                        </td>
                        <td>
                            @if($product->is_coming_soon)
                                <span class="ad-pill ad-pill--info"><i class="fas fa-clock"></i>Arrive bientôt</span>
                            @elseif($product->quantity <= 0)
                                <span class="ad-pill ad-pill--danger">Épuisé</span>
                            @elseif($product->quantity <= 5)
                                <span class="ad-pill ad-pill--warn">{{ $product->quantity }} restant{{ $product->quantity > 1 ? 's' : '' }}</span>
                            @else
                                <span class="ad-pill ad-pill--ok">{{ $product->quantity }} en stock</span>
                            @endif
                        </td>
                        <td>
                            @if($product->pending_stock_alerts_count)
                                <a href="{{ route('admin.stock-alerts.index', ['filter' => 'all', 'product' => $product->id]) }}" class="ad-pill ad-pill--deal text-decoration-none" title="Personnes qui attendent ce produit"><i class="fas fa-bell"></i>{{ $product->pending_stock_alerts_count }}</a>
                            @else
                                <span class="ad-muted small">—</span>
                            @endif
                        </td>
                        <td>
                            @if($product->is_active)
                                <span class="ad-pill ad-pill--ok"><i class="fas fa-eye"></i>En ligne</span>
                            @else
                                <span class="ad-pill ad-pill--muted"><i class="fas fa-eye-slash"></i>Masqué</span>
                            @endif
                        </td>
                        <td class="text-end text-nowrap">
                            <form action="{{ route('admin.products.toggle-featured', $product) }}" method="POST" class="d-inline">
                                @csrf
                                <button class="btn btn-light btn-icon btn-sm" title="{{ $product->is_featured ? 'Retirer des coups de cœur' : 'Mettre en coup de cœur' }}" aria-label="Coup de cœur">
                                    <i class="{{ $product->is_featured ? 'fas text-warning' : 'far' }} fa-star"></i>
                                </button>
                            </form>
                            <a href="{{ route('products.show', $product->slug) }}" target="_blank" rel="noopener" class="btn btn-light btn-icon btn-sm" title="Voir sur le site" aria-label="Voir sur le site"><i class="fas fa-arrow-up-right-from-square"></i></a>
                            <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-light btn-icon btn-sm" title="Modifier" aria-label="Modifier"><i class="fas fa-pen"></i></a>
                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="d-inline" data-confirm="Supprimer « {{ $product->name }} » ? Cette action est définitive.">
                                @csrf @method('DELETE')
                                <button class="btn btn-light btn-icon btn-sm text-danger" title="Supprimer" aria-label="Supprimer"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        @if($products->hasPages())
            <div class="p-3 border-top d-flex justify-content-center">{{ $products->links('pagination::bootstrap-5') }}</div>
        @endif
    @endif
</div>
@endsection
