@extends('admin.layouts.app')

@php
    $editing = $category->exists;
    $icons = ['fa-mobile-screen-button', 'fa-headphones', 'fa-clock', 'fa-gamepad', 'fa-laptop', 'fa-camera', 'fa-house', 'fa-kitchen-set', 'fa-lightbulb', 'fa-plug', 'fa-spa', 'fa-car', 'fa-motorcycle', 'fa-person-running', 'fa-bicycle', 'fa-campground', 'fa-gift', 'fa-puzzle-piece', 'fa-baby', 'fa-paw', 'fa-shirt', 'fa-glasses', 'fa-pen-ruler', 'fa-briefcase', 'fa-screwdriver-wrench', 'fa-seedling', 'fa-utensils', 'fa-mug-hot', 'fa-bath', 'fa-couch', 'fa-tag', 'fa-star'];
@endphp

@section('title', $editing ? $category->name : 'Nouvelle catégorie')
@section('breadcrumb')<a href="{{ route('admin.categories.index') }}">Catégories</a> / {{ $editing ? 'Modifier' : 'Nouvelle' }}@endsection
@section('page_title', $editing ? $category->name : 'Nouvelle catégorie')
@section('page_actions')
    @if($editing && $category->is_active)
        <a href="{{ route('categories.show', $category->slug) }}" target="_blank" rel="noopener" class="btn btn-light"><i class="fas fa-arrow-up-right-from-square me-1"></i>Voir sur le site</a>
    @endif
@endsection

@section('styles')
<style>
.cf-icons { display: grid; grid-template-columns: repeat(auto-fill, minmax(42px, 1fr)); gap: .35rem; }
.cf-icons label { margin: 0; }
.cf-icons input { position: absolute; opacity: 0; }
.cf-icons span { display: grid; place-items: center; height: 42px; border: 1px solid var(--ad-line); border-radius: 10px; color: #4A535C; cursor: pointer; transition: all .2s; }
.cf-icons span:hover { border-color: var(--ad-petrol); color: var(--ad-petrol); }
.cf-icons input:checked + span { background: var(--ad-petrol); border-color: var(--ad-petrol); color: #fff; transform: scale(1.06); }
.cf-icons input:focus-visible + span { outline: 3px solid var(--ad-signal); }
.cf-preview { display: flex; align-items: center; gap: .8rem; padding: .8rem 1rem; border-radius: 12px; background: var(--ad-paper); }
.cf-preview .ct-icon { width: 42px; height: 42px; border-radius: 12px; background: var(--ad-petrol); color: #fff; display: grid; place-items: center; font-size: 1.1rem; transition: transform .3s; }
</style>
@endsection

@section('content')
<form method="POST" action="{{ $editing ? route('admin.categories.update', $category) : route('admin.categories.store') }}" enctype="multipart/form-data">
    @csrf
    @if($editing) @method('PUT') @endif
    <div class="row g-3">
        <div class="col-lg-7">
            <div class="ad-card">
                <div class="ad-card__head"><h2><i class="fas fa-pen"></i>Catégorie</h2></div>
                <div class="ad-card__body">
                    <div class="mb-3">
                        <label for="name" class="form-label">Nom</label>
                        <input type="text" id="name" name="name" class="form-control form-control-lg @error('name') is-invalid @enderror" value="{{ old('name', $category->name) }}" required maxlength="120" placeholder="Ex : Gadgets de cuisine">
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label for="parent_id" class="form-label">Rangée dans</label>
                        <select id="parent_id" name="parent_id" class="form-select @error('parent_id') is-invalid @enderror">
                            <option value="">Aucune : c'est une catégorie principale</option>
                            @foreach($options as $opt)
                                <option value="{{ $opt['category']->id }}" @selected((string) old('parent_id', $category->parent_id) === (string) $opt['category']->id)>{{ str_repeat('— ', $opt['depth']) . $opt['category']->name }}</option>
                            @endforeach
                        </select>
                        @error('parent_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="form-text">Choisissez une catégorie pour en faire une sous-catégorie.</div>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description <span class="ad-muted fw-normal">(facultatif)</span></label>
                        <textarea id="description" name="description" rows="3" class="form-control @error('description') is-invalid @enderror" maxlength="2000" placeholder="Affichée en haut de la page de la catégorie">{{ old('description', $category->description) }}</textarea>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label for="slug" class="form-label">Adresse de la page</label>
                            <div class="input-group">
                                <span class="input-group-text small">/categorie/</span>
                                <input type="text" id="slug" name="slug" class="form-control @error('slug') is-invalid @enderror" value="{{ old('slug', $category->slug) }}" placeholder="créée à partir du nom">
                            </div>
                            @error('slug')<div class="text-danger small">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label for="position" class="form-label">Ordre</label>
                            <input type="number" id="position" name="position" min="0" class="form-control" value="{{ old('position', $category->position) }}" placeholder="Auto">
                        </div>
                    </div>
                </div>
            </div>

            <div class="ad-card mt-3">
                <div class="ad-card__head"><h2><i class="fas fa-magnifying-glass"></i>Référencement Google <span class="ad-muted fw-normal small">(facultatif)</span></h2></div>
                <div class="ad-card__body">
                    <div class="mb-3">
                        <label for="meta_title" class="form-label">Titre</label>
                        <input type="text" id="meta_title" name="meta_title" class="form-control" maxlength="190" value="{{ old('meta_title', $category->meta_title) }}">
                    </div>
                    <label for="meta_description" class="form-label">Description</label>
                    <textarea id="meta_description" name="meta_description" rows="2" class="form-control" maxlength="300">{{ old('meta_description', $category->meta_description) }}</textarea>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="ad-card">
                <div class="ad-card__head"><h2><i class="fas fa-icons"></i>Icône</h2></div>
                <div class="ad-card__body">
                    <div class="cf-preview mb-3">
                        <span class="ct-icon"><i class="fas {{ old('icon', $category->icon) ?: 'fa-tag' }}" id="cfIconPreview"></i></span>
                        <div><strong id="cfNamePreview">{{ old('name', $category->name) ?: 'Nom de la catégorie' }}</strong><div class="small ad-muted">Aperçu dans le menu du site</div></div>
                    </div>
                    <div class="cf-icons mb-2" role="radiogroup" aria-label="Icône">
                        @foreach($icons as $icon)
                            <label title="{{ $icon }}"><input type="radio" name="icon" value="{{ $icon }}" @checked(old('icon', $category->icon) === $icon)><span><i class="fas {{ $icon }}"></i></span></label>
                        @endforeach
                    </div>
                    <label for="iconCustom" class="form-label small mt-2">Ou une autre icône Font Awesome</label>
                    <input type="text" id="iconCustom" class="form-control form-control-sm @error('icon') is-invalid @enderror" placeholder="ex : fa-umbrella" value="{{ in_array(old('icon', $category->icon), $icons, true) ? '' : old('icon', $category->icon) }}">
                    @error('icon')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="ad-card mt-3">
                <div class="ad-card__head"><h2><i class="fas fa-image"></i>Image <span class="ad-muted fw-normal small">(facultatif)</span></h2></div>
                <div class="ad-card__body">
                    @if($category->image)
                        <img src="{{ $category->image_url }}" alt="" class="rounded mb-2" style="max-height:120px">
                        <label class="form-check mb-2"><input type="checkbox" class="form-check-input" name="remove_image" value="1"> <span class="form-check-label">Retirer l'image</span></label>
                    @endif
                    <input type="file" name="image" accept="image/*" class="form-control @error('image') is-invalid @enderror">
                    @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="ad-card mt-3">
                <div class="ad-card__body">
                    <label class="form-check form-switch mb-2"><input type="checkbox" class="form-check-input" name="is_active" value="1" @checked(old('is_active', $category->is_active ?? true))> <span class="form-check-label">Visible sur le site</span></label>
                    <label class="form-check form-switch mb-0"><input type="checkbox" class="form-check-input" name="is_featured" value="1" @checked(old('is_featured', $category->is_featured))> <span class="form-check-label">Mise en avant sur l'accueil</span></label>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-3">
                <a href="{{ route('admin.categories.index') }}" class="btn btn-light">Annuler</a>
                <button class="btn btn-primary px-4"><i class="fas fa-check me-1"></i>{{ $editing ? 'Enregistrer' : 'Créer la catégorie' }}</button>
            </div>
        </div>
    </div>
</form>
@endsection

@section('scripts')
<script>
(function () {
    var preview = document.getElementById('cfIconPreview'), custom = document.getElementById('iconCustom');
    var setIcon = function (cls) { preview.className = 'fas ' + (cls || 'fa-tag'); preview.parentElement.animate([{ transform: 'scale(.7) rotate(-15deg)' }, { transform: 'none' }], { duration: 300, easing: 'ease-out' }); };
    document.querySelectorAll('input[name="icon"]').forEach(function (r) { r.addEventListener('change', function () { custom.value = ''; setIcon(r.value); }); });
    custom.addEventListener('input', function () {
        var v = custom.value.trim();
        document.querySelectorAll('input[name="icon"]').forEach(function (r) { r.checked = false; });
        custom.name = v ? 'icon' : '';
        if (/^fa-[a-z0-9-]+$/.test(v)) setIcon(v);
    });
    if (custom.value) custom.name = 'icon';
    document.getElementById('name').addEventListener('input', function (e) { document.getElementById('cfNamePreview').textContent = e.target.value || 'Nom de la catégorie'; });
})();
</script>
@endsection
