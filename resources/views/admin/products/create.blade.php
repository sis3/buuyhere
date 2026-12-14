@extends('adminlte::page')

@section('title', 'Nouveau produit')

@section('content_header')
    <h1>Nouveau produit</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row">
                    <div class="col-md-8">
                        <div class="form-group">
                            <label for="name">Nom du produit *</label>
                            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name') }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="description">Description *</label>
                            <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror"
                                      rows="6" required>{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="price">Prix (F CFA) *</label>
                            <input type="number" step="0.01" min="0" name="price" id="price"
                                   class="form-control @error('price') is-invalid @enderror"
                                   value="{{ old('price') }}" required>
                            @error('price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="type">Rayon</label>
                            <select name="type" id="type" class="form-control @error('type') is-invalid @enderror">
                                <option value="">— Choisir un rayon —</option>
                                @foreach(config('shop.product_types', []) as $key => $rayon)
                                    <option value="{{ $key }}" @selected(old('type') == $key)>{{ $rayon['label'] }}</option>
                                @endforeach
                            </select>
                            @error('type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="vendor">Marque</label>
                            <input type="text" name="vendor" id="vendor" maxlength="120" placeholder="Ex : Samsung, JBL, Xiaomi"
                                   class="form-control @error('vendor') is-invalid @enderror"
                                   value="{{ old('vendor') }}">
                            @error('vendor')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="compare_at_price">Prix barré (F CFA)</label>
                            <input type="number" step="0.01" min="0" name="compare_at_price" id="compare_at_price"
                                   class="form-control @error('compare_at_price') is-invalid @enderror"
                                   value="{{ old('compare_at_price') }}">
                            <small class="form-text text-muted">Laissez vide s'il n'y a pas de promotion. Doit être plus élevé que le prix.</small>
                            @error('compare_at_price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="quantity">Quantité en stock *</label>
                            <input type="number" min="0" name="quantity" id="quantity"
                                   class="form-control @error('quantity') is-invalid @enderror"
                                   value="{{ old('quantity', 0) }}" required>
                            @error('quantity')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="image">Image du produit</label>
                            <input type="file" name="image" id="image" class="form-control-file @error('image') is-invalid @enderror">
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">Format recommandé: 800x800px. Max: 2MB</small>
                        </div>

                        <div class="form-group">
                            <div class="custom-control custom-switch">
                                <input type="checkbox" class="custom-control-input" id="is_featured" name="is_featured" value="1"
                                       {{ old('is_featured') ? 'checked' : '' }}>
                                <label class="custom-control-label" for="is_featured">Produit phare</label>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="custom-control custom-switch">
                                <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1"
                                       {{ old('is_active', true) ? 'checked' : '' }}>
                                <label class="custom-control-label" for="is_active">Actif</label>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="custom-control custom-switch">
                                <input type="checkbox" class="custom-control-input" id="is_coming_soon" name="is_coming_soon" value="1"
                                       {{ old('is_coming_soon') ? 'checked' : '' }}>
                                <label class="custom-control-label" for="is_coming_soon">Arrive bientôt</label>
                            </div>
                            <small class="form-text text-muted">Affiche le badge « Arrive bientôt » sur la boutique et désactive l'ajout au panier.</small>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Enregistrer
                    </button>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Annuler
                    </a>
                </div>
            </form>
        </div>
    </div>
@stop
