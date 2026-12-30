@extends('admin.layouts.app')

@section('title', 'Nouvelle boutique')

@section('content_header')
<h1>Nouvelle boutique</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.shops.store') }}" method="POST" enctype="multipart/form-data" id="shop-form">
            @csrf

            <div class="row">
                <div class="col-md-8">
                    <div class="form-group">
                        <label for="name">Nom de la boutique *</label>
                        <input type="text" name="name" id="name"
                            class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                        @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea name="description" id="description"
                            class="form-control @error('description') is-invalid @enderror"
                            rows="3">{{ old('description') }}</textarea>
                        @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- AJOUT DU CHAMP COUNTRY -->
                    <div class="form-group">
                        <label for="country">Pays *</label>
                        <select name="country" id="country" class="form-control @error('country') is-invalid @enderror" required>
                            <option value="">Sélectionnez un pays</option>
                            <option value="Mali" {{ old('country') == 'Mali' ? 'selected' : '' }}>Mali</option>
                            <option value="France" {{ old('country') == 'France' ? 'selected' : '' }}>France</option>
                            <option value="Senegal" {{ old('country') == 'Senegal' ? 'selected' : '' }}>Sénégal</option>
                            <option value="Cote d'Ivoire" {{ old('country') == "Cote d'Ivoire" ? 'selected' : '' }}>Côte d'Ivoire</option>
                            <option value="Burkina Faso" {{ old('country') == 'Burkina Faso' ? 'selected' : '' }}>Burkina Faso</option>
                            <option value="Guinee" {{ old('country') == 'Guinee' ? 'selected' : '' }}>Guinée</option>
                            <!-- Ajoutez d'autres pays si nécessaire -->
                        </select>
                        @error('country')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="address">Adresse *</label>
                                <input type="text" name="address" id="address"
                                    class="form-control @error('address') is-invalid @enderror"
                                    value="{{ old('address') }}" required>
                                @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="postal_code">Code postal *</label>
                                <input type="text" name="postal_code" id="postal_code"
                                    class="form-control @error('postal_code') is-invalid @enderror"
                                    value="{{ old('postal_code') }}" required>
                                @error('postal_code')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="city">Ville *</label>
                                <input type="text" name="city" id="city"
                                    class="form-control @error('city') is-invalid @enderror" value="{{ old('city') }}"
                                    required>
                                @error('city')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="phone">Téléphone</label>
                                <input type="text" name="phone" id="phone"
                                    class="form-control @error('phone') is-invalid @enderror"
                                    value="{{ old('phone') }}">
                                @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" name="email" id="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    value="{{ old('email') }}">
                                @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label for="image">Image de la boutique</label>
                        <input type="file" name="image" id="image"
                            class="form-control-file @error('image') is-invalid @enderror"
                            accept="image/jpeg,image/png,image/jpg,image/gif,image/webp">
                        @error('image')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted">
                            Formats acceptés: JPG, PNG, GIF, WebP<br>
                            Max: 2MB
                        </small>
                    </div>

                    <div class="form-group">
                        <label>Coordonnées GPS</label>
                        <button type="button" id="geocode-btn" class="btn btn-sm btn-outline-info mb-2">
                            <i class="fas fa-map-marker-alt"></i> Géolocaliser automatiquement
                        </button>
                        <div class="row">
                            <div class="col-6">
                                <input type="text" name="latitude" id="latitude"
                                    class="form-control @error('latitude') is-invalid @enderror"
                                    value="{{ old('latitude') }}" placeholder="Latitude">
                                @error('latitude')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-6">
                                <input type="text" name="longitude" id="longitude"
                                    class="form-control @error('longitude') is-invalid @enderror"
                                    value="{{ old('longitude') }}" placeholder="Longitude">
                                @error('longitude')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <small class="form-text text-muted">Remplis automatiquement via le bouton ou manuellement</small>
                    </div>

                    <div class="form-group">
                        <label>Jours d'ouverture</label><br>
                        @foreach($days as $key => $day)
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="day_{{ $key }}"
                                name="opening_days[]" value="{{ $key }}" {{ in_array($key, old('opening_days', [])) ? 'checked' : '' }}>
                            <label class="form-check-label" for="day_{{ $key }}">{{ $day }}</label>
                        </div>
                        @endforeach
                        @error('opening_days')
                        <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-6">
                            <div class="form-group">
                                <label for="opening_time">Ouverture</label>
                                <input type="time" name="opening_time" id="opening_time"
                                    class="form-control @error('opening_time') is-invalid @enderror"
                                    value="{{ old('opening_time') }}">
                                @error('opening_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <label for="closing_time">Fermeture</label>
                                <input type="time" name="closing_time" id="closing_time"
                                    class="form-control @error('closing_time') is-invalid @enderror"
                                    value="{{ old('closing_time') }}">
                                @error('closing_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="form-check form-switch">
                            <input type="checkbox" class="form-check-input" id="is_active" name="is_active"
                                value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">Boutique active</label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Enregistrer
                </button>
                <a href="{{ route('admin.shops.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@stop

@section('js')
<script>
    document.getElementById('geocode-btn').addEventListener('click', function() {
        const address = document.getElementById('address').value;
        const postalCode = document.getElementById('postal_code').value;
        const city = document.getElementById('city').value;
        const country = document.getElementById('country').value;

        if (!address || !postalCode || !city || !country) {
            alert('Veuillez remplir l\'adresse, le code postal, la ville et le pays');
            return;
        }

        const originalText = this.innerHTML;
        const originalState = this.disabled;

        this.disabled = true;
        this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Géolocalisation...';

        fetch('{{ route("admin.shops.geocode") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                address: address,
                postal_code: postalCode,
                city: city,
                country: country
            })
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Erreur réseau');
            }
            return response.json();
        })
        .then(data => {
            if (data.error) {
                alert(data.error);
            } else {
                document.getElementById('latitude').value = data.latitude;
                document.getElementById('longitude').value = data.longitude;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Erreur lors de la géolocalisation. Veuillez vérifier votre connexion.');
        })
        .finally(() => {
            this.disabled = false;
            this.innerHTML = '<i class="fas fa-map-marker-alt"></i> Géolocaliser automatiquement';
        });
    });
</script>
@stop
