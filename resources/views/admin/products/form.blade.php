@extends('admin.layouts.app')

@php
    $editing = $product->exists;
    $gallery = $editing ? $product->imageProducts : collect();
    $pending = $editing ? ($product->pending_stock_alerts_count ?? 0) : 0;
@endphp

@section('title', $editing ? $product->name : 'Nouveau produit')
@section('breadcrumb')<a href="{{ route('admin.products.index') }}">Produits</a> / {{ $editing ? 'Modifier' : 'Nouveau' }}@endsection
@section('page_title', $editing ? $product->name : 'Nouveau produit')
@section('page_actions')
    @if($editing)
        <a href="{{ route('products.show', $product->slug) }}" target="_blank" rel="noopener" class="btn btn-light"><i class="fas fa-arrow-up-right-from-square me-1"></i>Voir sur le site</a>
    @endif
@endsection

@section('styles')
<style>
.pf-grid { display: grid; grid-template-columns: minmax(0, 1fr) 360px; gap: 1.25rem; align-items: start; }
.pf-side { display: flex; flex-direction: column; gap: 1.25rem; position: sticky; top: 84px; }
.pf-drop { position: relative; display: grid; place-items: center; text-align: center; min-height: 190px; border: 2px dashed #C3D0DA; border-radius: 14px; background: #FAFBFC; cursor: pointer; transition: border-color .2s, background .2s; overflow: hidden; }
.pf-drop:hover, .pf-drop.is-over { border-color: var(--ad-petrol); background: #F1F7FA; }
.pf-drop input { position: absolute; inset: 0; opacity: 0; cursor: pointer; }
.pf-drop img { max-height: 220px; max-width: 100%; object-fit: contain; padding: .75rem; }
.pf-drop__hint { color: var(--ad-steel); font-size: .9rem; padding: 1rem; }
.pf-drop__hint i { font-size: 1.6rem; color: var(--ad-petrol); display: block; margin-bottom: .5rem; }
.pf-gallery { display: grid; grid-template-columns: repeat(auto-fill, minmax(96px, 1fr)); gap: .6rem; }
.pf-thumb { position: relative; aspect-ratio: 1; border: 1px solid var(--ad-line); border-radius: 12px; background: #F5F8FA; overflow: hidden; }
.pf-thumb img { width: 100%; height: 100%; object-fit: contain; padding: 4px; transition: opacity .2s; }
.pf-thumb label { position: absolute; top: 5px; right: 5px; width: 26px; height: 26px; border-radius: 50%; background: #fff; display: grid; place-items: center; cursor: pointer; box-shadow: 0 1px 3px rgba(0,0,0,.2); font-size: .75rem; color: #A12F23; margin: 0; }
.pf-thumb input { display: none; }
.pf-thumb input:checked ~ img { opacity: .25; }
.pf-thumb input:checked ~ label { background: #A12F23; color: #fff; }
.pf-add { display: grid; place-items: center; aspect-ratio: 1; border: 2px dashed #C3D0DA; border-radius: 12px; color: var(--ad-petrol); cursor: pointer; position: relative; font-size: .8rem; text-align: center; }
.pf-add:hover { border-color: var(--ad-petrol); background: #F1F7FA; }
.pf-add input { position: absolute; inset: 0; opacity: 0; cursor: pointer; }
.pf-cats { max-height: 330px; overflow-y: auto; border: 1px solid var(--ad-line); border-radius: 12px; padding: .35rem; }
.pf-cat { display: flex; align-items: center; gap: .5rem; padding: .35rem .5rem; border-radius: 8px; }
.pf-cat:hover { background: #F5F8FA; }
.pf-cat label { font-weight: 500; margin: 0; flex: 1; cursor: pointer; display: flex; gap: .5rem; align-items: center; }
.pf-cat .pf-main { font-size: .75rem; color: var(--ad-steel); display: none; gap: .25rem; align-items: center; cursor: pointer; white-space: nowrap; }
.pf-cat.is-checked .pf-main { display: inline-flex; }
.pf-cat.is-checked { background: #EEF5F9; }
.pf-cat[data-depth="0"] label { font-weight: 650; }
.pf-switch { display: flex; align-items: flex-start; justify-content: space-between; gap: 1rem; padding: .7rem 0; border-bottom: 1px solid #EEF2F5; }
.pf-switch:last-child { border-bottom: 0; padding-bottom: 0; }
.pf-switch strong { display: block; font-size: .95rem; }
.pf-switch span { font-size: .85rem; color: var(--ad-steel); }
.pf-alertbox { display: flex; flex-wrap: wrap; gap: .85rem; align-items: center; padding: .9rem 1rem; border-radius: 12px; background: #FDEBDD; color: #7A3E0F; margin-bottom: 1.25rem; }
.pf-alertbox i { font-size: 1.2rem; }
.pf-alertbox > div { flex: 1 1 260px; }
.pf-savebar { position: sticky; bottom: 0; z-index: 10; display: flex; justify-content: flex-end; gap: .6rem; padding: .85rem 1.25rem; margin: 1.25rem -1.75rem -1.75rem; background: rgba(255,255,255,.94); backdrop-filter: blur(8px); border-top: 1px solid var(--ad-line); }
@media (max-width: 1199.98px) { .pf-grid { grid-template-columns: 1fr; } .pf-side { position: static; } }
@media (max-width: 991.98px) { .pf-savebar { margin: 1rem -1.1rem -1.1rem; } }
</style>
@endsection

@section('content')
@if($pending)
    <div class="pf-alertbox">
        <i class="fas fa-bell"></i>
        <div class="flex-grow-1">
            <strong>{{ $pending }} personne{{ $pending > 1 ? 's attendent' : ' attend' }} ce produit.</strong>
            {{ $product->is_purchasable ? 'Il est disponible : envoyez-leur l\'alerte.' : 'Dès que vous ajoutez du stock (et décochez « Arrive bientôt »), les emails partent tout seuls.' }}
        </div>
        @if($product->is_purchasable)
            <form method="POST" action="{{ route('admin.stock-alerts.notify-product', $product) }}">@csrf<button class="btn btn-sm btn-primary">Prévenir maintenant</button></form>
        @else
            <a class="btn btn-sm btn-light" href="{{ route('admin.stock-alerts.index', ['filter' => 'all', 'product' => $product->id]) }}">Voir la liste</a>
        @endif
    </div>
@endif

<form method="POST" action="{{ $editing ? route('admin.products.update', $product) : route('admin.products.store') }}" enctype="multipart/form-data" id="productForm">
    @csrf
    @if($editing) @method('PUT') @endif

    <div class="pf-grid">
        <div class="d-flex flex-column gap-3">
            <div class="ad-card">
                <div class="ad-card__head"><h2><i class="fas fa-pen"></i>Informations</h2></div>
                <div class="ad-card__body">
                    <div class="mb-3">
                        <label for="name" class="form-label">Nom du produit</label>
                        <input type="text" name="name" id="name" class="form-control form-control-lg @error('name') is-invalid @enderror" value="{{ old('name', $product->name) }}" required maxlength="255" placeholder="Ex : Mini ventilateur USB rechargeable">
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="vendor" class="form-label">Marque <span class="ad-muted fw-normal">(facultatif)</span></label>
                            <input type="text" name="vendor" id="vendor" class="form-control @error('vendor') is-invalid @enderror" value="{{ old('vendor', $product->vendor) }}" maxlength="120">
                            @error('vendor')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label for="sku" class="form-label">Référence <span class="ad-muted fw-normal">(facultatif)</span></label>
                            <input type="text" name="sku" id="sku" class="form-control @error('sku') is-invalid @enderror" value="{{ old('sku', $product->sku) }}" maxlength="80" placeholder="Ex : BH-0042">
                            @error('sku')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <label for="description" class="form-label">Description</label>
                    <textarea name="description" id="description" rows="8" class="form-control @error('description') is-invalid @enderror" data-rich-editor placeholder="À quoi sert ce produit, ce qu'il y a dans la boîte, les dimensions…">{{ old('description', $product->description) }}</textarea>
                    @error('description')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="ad-card">
                <div class="ad-card__head"><h2><i class="fas fa-image"></i>Photos</h2><span class="small ad-muted">JPG, PNG ou WebP, 4 Mo maximum</span></div>
                <div class="ad-card__body">
                    <label class="form-label">Photo principale</label>
                    <div class="pf-drop mb-3" id="pfDrop">
                        <input type="file" name="image" accept="image/*" id="pfImage" aria-label="Photo principale">
                        @if($editing && $product->image)
                            <img src="{{ $product->image_url }}" alt="" id="pfPreview">
                        @else
                            <img src="" alt="" id="pfPreview" hidden>
                            <div class="pf-drop__hint" id="pfHint"><i class="fas fa-cloud-arrow-up"></i>Glissez une photo ici ou cliquez pour choisir</div>
                        @endif
                    </div>
                    @error('image')<div class="text-danger small mb-2">{{ $message }}</div>@enderror

                    <label class="form-label">Autres photos</label>
                    <div class="pf-gallery" id="pfGallery">
                        @foreach($gallery as $image)
                            <div class="pf-thumb">
                                <input type="checkbox" name="remove_images[]" value="{{ $image->id }}" id="rm{{ $image->id }}">
                                <img src="{{ $image->full_url }}" alt="">
                                <label for="rm{{ $image->id }}" title="Retirer cette photo"><i class="fas fa-trash"></i></label>
                            </div>
                        @endforeach
                        <label class="pf-add"><input type="file" name="gallery[]" accept="image/*" multiple id="pfGalleryInput"><span><i class="fas fa-plus d-block mb-1"></i>Ajouter</span></label>
                    </div>
                    @error('gallery.*')<div class="text-danger small mt-2">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>

        <div class="pf-side">
            <div class="ad-card">
                <div class="ad-card__head"><h2><i class="fas fa-eye"></i>Visibilité</h2></div>
                <div class="ad-card__body py-2">
                    <div class="pf-switch">
                        <div><strong>En ligne</strong><span>Visible sur le site</span></div>
                        <div class="form-check form-switch m-0"><input class="form-check-input" type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active)) aria-label="En ligne"></div>
                    </div>
                    <div class="pf-switch">
                        <div><strong>Arrive bientôt</strong><span>Affiché mais pas encore en vente. Les clients peuvent demander une alerte.</span></div>
                        <div class="form-check form-switch m-0"><input class="form-check-input" type="checkbox" name="is_coming_soon" value="1" @checked(old('is_coming_soon', $product->is_coming_soon)) aria-label="Arrive bientôt"></div>
                    </div>
                    <div class="pf-switch">
                        <div><strong>Coup de cœur</strong><span>Mis en avant sur l'accueil</span></div>
                        <div class="form-check form-switch m-0"><input class="form-check-input" type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured)) aria-label="Coup de cœur"></div>
                    </div>
                </div>
            </div>

            <div class="ad-card">
                <div class="ad-card__head"><h2><i class="fas fa-tag"></i>Prix et stock</h2></div>
                <div class="ad-card__body">
                    <div class="row g-2">
                        <div class="col-6">
                            <label for="price" class="form-label">Prix (FCFA)</label>
                            <input type="number" name="price" id="price" step="1" min="0" class="form-control @error('price') is-invalid @enderror" value="{{ old('price', $product->price !== null ? (int) $product->price : '') }}" required>
                            @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-6">
                            <label for="compare_at_price" class="form-label">Prix barré</label>
                            <input type="number" name="compare_at_price" id="compare_at_price" step="1" min="0" class="form-control @error('compare_at_price') is-invalid @enderror" value="{{ old('compare_at_price', $product->compare_at_price ? (int) $product->compare_at_price : '') }}" placeholder="Promo">
                            @error('compare_at_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label for="quantity" class="form-label">Quantité en stock</label>
                            <input type="number" name="quantity" id="quantity" min="0" step="1" class="form-control @error('quantity') is-invalid @enderror" value="{{ old('quantity', $product->quantity ?? 0) }}" required>
                            @error('quantity')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <div class="form-text">À 0, le produit s'affiche « épuisé » et les clients peuvent demander à être prévenus.</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="ad-card">
                <div class="ad-card__head">
                    <h2><i class="fas fa-sitemap"></i>Catégories</h2>
                    <a href="{{ route('admin.categories.create') }}" target="_blank" class="small text-decoration-none">Nouvelle</a>
                </div>
                <div class="ad-card__body">
                    @if($categoryOptions->isEmpty())
                        <p class="ad-muted mb-0">Aucune catégorie. <a href="{{ route('admin.categories.create') }}">Créez-en une</a> pour ranger vos produits.</p>
                    @else
                        <input type="search" class="form-control form-control-sm mb-2" placeholder="Filtrer les catégories" id="pfCatFilter" aria-label="Filtrer les catégories">
                        <div class="pf-cats" id="pfCats">
                            @foreach($categoryOptions as $opt)
                                @php $c = $opt['category']; $checked = $selectedCategories->contains($c->id); @endphp
                                <div class="pf-cat {{ $checked ? 'is-checked' : '' }}" data-depth="{{ $opt['depth'] }}" style="padding-left: {{ 0.5 + $opt['depth'] * 1.15 }}rem" data-name="{{ Str::lower($c->name) }}" data-parent="{{ $c->parent_id }}" data-id="{{ $c->id }}">
                                    <label>
                                        <input class="form-check-input m-0" type="checkbox" name="categories[]" value="{{ $c->id }}" @checked($checked)>
                                        @if($opt['depth'] === 0 && $c->icon)<i class="fas {{ $c->icon }} ad-muted"></i>@endif{{ $c->name }}
                                    </label>
                                    <label class="pf-main" title="Catégorie principale (fil d'Ariane, cartes produit)">
                                        <input type="radio" name="main_category" value="{{ $c->id }}" @checked((string) $mainCategory === (string) $c->id)>principale
                                    </label>
                                </div>
                            @endforeach
                        </div>
                        <div class="form-text">Cochez la sous-catégorie : sa catégorie parente est cochée aussi.</div>
                    @endif
                    @error('categories')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>
    </div>

    <div class="pf-savebar">
        <a href="{{ route('admin.products.index') }}" class="btn btn-light">Annuler</a>
        <button type="submit" class="btn btn-primary px-4"><i class="fas fa-check me-1"></i>{{ $editing ? 'Enregistrer' : 'Créer le produit' }}</button>
    </div>
</form>

@if($editing)
    <form method="POST" action="{{ route('admin.products.destroy', $product) }}" class="mt-4 text-end" data-confirm="Supprimer définitivement « {{ $product->name }} » ?">
        @csrf @method('DELETE')
        <button class="btn btn-link text-danger text-decoration-none"><i class="fas fa-trash me-1"></i>Supprimer ce produit</button>
    </form>
@endif
@endsection

@section('scripts')
@include('admin.partials.rich-editor')
<script>
(function () {
    // Aperçu de la photo principale
    var input = document.getElementById('pfImage'), preview = document.getElementById('pfPreview'), hint = document.getElementById('pfHint'), drop = document.getElementById('pfDrop');
    input.addEventListener('change', function () {
        var f = input.files[0];
        if (!f) return;
        preview.src = URL.createObjectURL(f); preview.hidden = false;
        if (hint) hint.hidden = true;
    });
    ['dragenter', 'dragover'].forEach(function (ev) { drop.addEventListener(ev, function () { drop.classList.add('is-over'); }); });
    ['dragleave', 'drop'].forEach(function (ev) { drop.addEventListener(ev, function () { drop.classList.remove('is-over'); }); });

    // Aperçu des photos supplémentaires
    var gInput = document.getElementById('pfGalleryInput');
    gInput.addEventListener('change', function () {
        document.querySelectorAll('.pf-thumb[data-new]').forEach(function (el) { el.remove(); });
        Array.prototype.forEach.call(gInput.files, function (f) {
            var d = document.createElement('div'); d.className = 'pf-thumb'; d.dataset.new = '1';
            var img = document.createElement('img'); img.src = URL.createObjectURL(f); d.appendChild(img);
            gInput.closest('.pf-add').before(d);
        });
    });

    // Catégories : cocher une sous-catégorie coche aussi ses parents ; choix de la principale
    var cats = document.getElementById('pfCats');
    if (cats) {
        var rows = {}; cats.querySelectorAll('.pf-cat').forEach(function (r) { rows[r.dataset.id] = r; });
        var refresh = function () {
            var checked = cats.querySelectorAll('input[name="categories[]"]:checked');
            cats.querySelectorAll('.pf-cat').forEach(function (r) { r.classList.toggle('is-checked', r.querySelector('input[type=checkbox]').checked); });
            var main = cats.querySelector('input[name="main_category"]:checked');
            if ((!main || !main.closest('.pf-cat').classList.contains('is-checked')) && checked.length) {
                // la plus précise (la plus profonde) devient principale
                var deepest = Array.prototype.slice.call(checked).sort(function (a, b) { return b.closest('.pf-cat').dataset.depth - a.closest('.pf-cat').dataset.depth; })[0];
                deepest.closest('.pf-cat').querySelector('input[type=radio]').checked = true;
            }
        };
        cats.addEventListener('change', function (e) {
            if (e.target.name === 'categories[]' && e.target.checked) {
                var row = e.target.closest('.pf-cat');
                while (row && row.dataset.parent && rows[row.dataset.parent]) {
                    row = rows[row.dataset.parent];
                    row.querySelector('input[type=checkbox]').checked = true;
                }
            }
            refresh();
        });
        refresh();
        document.getElementById('pfCatFilter').addEventListener('input', function (e) {
            var q = e.target.value.toLowerCase().trim();
            cats.querySelectorAll('.pf-cat').forEach(function (r) { r.hidden = q && r.dataset.name.indexOf(q) === -1; });
        });
    }
})();
</script>
@endsection
