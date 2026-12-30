@extends('admin.layouts.app')

@section('title', 'Carte des boutiques')

@section('content_header')
<h1>Carte des boutiques</h1>
<a href="{{ route('admin.shops.index') }}" class="btn btn-secondary float-right">
    <i class="fas fa-list"></i> Retour à la liste
</a>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        <div id="map" style="height: 600px; width: 100%; border-radius: 5px;"></div>

        <div class="row mt-3">
            @foreach($shops as $shop)
            <div class="col-md-3 mb-3">
                <div class="card shop-card" data-lat="{{ $shop->latitude }}" data-lng="{{ $shop->longitude }}"
                    data-name="{{ $shop->name }}">
                    @if($shop->image_url)
                    <img src="{{ $shop->image_url }}" class="card-img-top" alt="{{ $shop->name }}"
                        style="height: 150px; object-fit: cover;">
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $shop->name }}</h5>
                        <p class="card-text">
                            <small class="text-muted">
                                <i class="fas fa-map-marker-alt"></i> {{ $shop->city }}
                            </small>
                        </p>
                        <a href="{{ route('admin.shops.show', $shop) }}" class="btn btn-sm btn-primary">
                            <i class="fas fa-eye"></i> Voir
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@stop

@section('js')
<script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />

<script>
    document.addEventListener('DOMContentLoaded', function() {
    // Initialiser la carte centrée sur la France
    const map = L.map('map').setView([46.603354, 1.888334], 6);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    // Ajouter les marqueurs pour chaque boutique
    const shops = @json($shops);
    const markers = [];

    shops.forEach(shop => {
        if (shop.latitude && shop.longitude) {
            const marker = L.marker([shop.latitude, shop.longitude]).addTo(map);
            marker.bindPopup(`
                <b>${shop.name}</b><br>
                ${shop.address}<br>
                ${shop.postal_code} ${shop.city}<br>
                <a href="/admin/shops/${shop.id}" class="btn btn-sm btn-primary mt-2">
                    <i class="fas fa-eye"></i> Voir détails
                </a>
            `);

            // Stocker la référence du marqueur
            markers.push(marker);

            // Ajouter un événement de clic sur les cartes pour centrer la carte
            document.querySelectorAll('.shop-card').forEach(card => {
                if (card.dataset.lat == shop.latitude && card.dataset.lng == shop.longitude) {
                    card.addEventListener('click', function() {
                        map.setView([shop.latitude, shop.longitude], 15);
                        marker.openPopup();
                    });
                }
            });
        }
    });

    // Ajuster la vue pour afficher tous les marqueurs si nécessaire
    if (markers.length > 0) {
        const group = new L.featureGroup(markers);
        map.fitBounds(group.getBounds().pad(0.1));
    }
});
</script>

<style>
    .shop-card {
        cursor: pointer;
        transition: transform 0.2s;
    }

    .shop-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }
</style>
@stop
