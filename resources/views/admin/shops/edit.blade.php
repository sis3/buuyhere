@extends('admin.layouts.app')

@section('title', 'Modifier la boutique')

@section('content_header')
    <h1>Modifier la boutique : {{ $shop->name }}</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.shops.update', $shop) }}" method="POST" enctype="multipart/form-data" id="shop-form">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-8">
                        <div class="form-group">
                            <label for="name">Nom de la boutique *</label>
                            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $shop->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror"
                                      rows="3">{{ old('description', $shop->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="address">Adresse *</label>
                                    <input type="text" name="address" id="address" class="form-control @error('address') is-invalid @enderror"
                                           value="{{ old('address', $shop->address) }}" required>
                                    @error('address')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="postal_code">Code postal *</label>
                                    <input type="text" name="postal_code" id="postal_code" class="form-control @error('postal_code') is-invalid @enderror"
                                           value="{{ old('postal_code', $shop->postal_code) }}" required>
                                    @error('postal_code')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="city">Ville *</label>
                                    <input type="text" name="city" id="city" class="form-control @error('city') is-invalid @enderror"
                                           value="{{ old('city', $shop->city) }}" required>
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
                                    <input type="text" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror"
                                           value="{{ old('phone', $shop->phone) }}">
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email">Email</label>
                                    <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror"
                                           value="{{ old('email', $shop->email) }}">
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Image actuelle</label><br>
                            @if($shop->image_url)
                                <img src="{{ $shop->image_url }}" alt="{{ $shop->name }}" width="150" class="img-thumbnail mb-2">
                                <div class="custom-control custom-checkbox mb-2">
                                    <input type="checkbox" class="custom-control-input" id="remove_image" name="remove_image">
                                    <label class="custom-control-label text-danger" for="remove_image">Supprimer cette image</label>
                                </div>
                            @endif

                            <label for="image">Nouvelle image</label>
                            <input type="file" name="image" id="image" class="form-control-file @error('image') is-invalid @enderror">
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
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
                                           value="{{ old('latitude', $shop->latitude) }}" placeholder="Latitude">
                                </div>
                                <div class="col-6">
                                    <input type="text" name="longitude" id="longitude"
                                           class="form-control @error('longitude') is-invalid @enderror"
                                           value="{{ old('longitude', $shop->longitude) }}" placeholder="Longitude">
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Jours d'ouverture</label><br>
                            @foreach($days as $key => $day)
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="day_{{ $key }}"
                                           name="opening_days[]" value="{{ $key }}"
                                           {{ in_array($key, old('opening_days', $shop->opening_days ?? [])) ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="day_{{ $key }}">{{ $day }}</label>
                                </div>
                            @endforeach
                        </div>

                        <div class="row">
                            <div class="col-6">
                                <div class="form-group">
                                    <label for="opening_time">Ouverture</label>
                                    <input type="time" name="opening_time" id="opening_time"
                                           class="form-control @error('opening_time') is-invalid @enderror"
                                           value="{{ old('opening_time', $shop->opening_time ? $shop->opening_time->format('H:i') : '') }}">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label for="closing_time">Fermeture</label>
                                    <input type="time" name="closing_time" id="closing_time"
                                           class="form-control @error('closing_time') is-invalid @enderror"
                                           value="{{ old('closing_time', $shop->closing_time ? $shop->closing_time->format('H:i') : '') }}">
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="custom-control custom-switch">
                                <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1"
                                       {{ old('is_active', $shop->is_active) ? 'checked' : '' }}>
                                <label class="custom-control-label" for="is_active">Boutique active</label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Mettre à jour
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

    if (!address || !postalCode || !city) {
        alert('Veuillez remplir l\'adresse, le code postal et la ville');
        return;
    }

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
            country: 'France'
        })
    })
    .then(response => response.json())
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
        alert('Erreur lors de la géolocalisation');
    })
    .finally(() => {
        this.disabled = false;
        this.innerHTML = '<i class="fas fa-map-marker-alt"></i> Géolocaliser automatiquement';
    });
});
</script>
@stop
