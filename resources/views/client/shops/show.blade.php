@extends('client.home.layouts.app')

@section('title', $shop->name . ' | buyhere')
@section('meta-description', $shop->description)

@section('content')
<div class="container py-5">
    <!-- Image et header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="position-relative rounded overflow-hidden shadow-sm" style="height: 400px;">
                <img src="{{ $shop->image_url }}"
                     alt="{{ $shop->name }}"
                     class="w-100 h-100 object-fit-cover"
                     onerror="this.src='{{ asset('assets/slid/3.png') }}'">
                <div class="position-absolute bottom-0 start-0 p-4" style="background: linear-gradient(to top, rgba(0,0,0,0.7), transparent); width: 100%;">
                    <h1 class="text-white display-4 fw-bold">{{ $shop->name }}</h1>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Informations boutique -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <p class="lead">{{ $shop->description }}</p>

                    <div class="row mt-4">
                        <div class="col-md-6">
                            <h5><i class="fas fa-map-marker-alt text-primary me-2"></i>Adresse</h5>
                            <p class="fs-5">{{ $shop->full_address }}</p>

                            @if($shop->phone)
                            <h5 class="mt-4"><i class="fas fa-phone text-primary me-2"></i>Téléphone</h5>
                            <p class="fs-5">
                                <a href="tel:{{ $shop->phone }}" class="text-decoration-none">
                                    {{ $shop->phone }}
                                </a>
                            </p>
                            @endif
                        </div>

                        <div class="col-md-6">
                            <h5><i class="fas fa-clock text-primary me-2"></i>Horaires</h5>
                            <p class="fs-5">{{ $shop->opening_hours }}</p>
                            <p class="text-muted">{{ $shop->opening_days_formatted }}</p>

                            <div class="mt-3">
                                <span class="shop-status {{ $shop->is_open_now ? 'open' : 'closed' }}">
                                    {{ $shop->is_open_now ? 'OUVERT ACTUELLEMENT' : 'FERMÉ ACTUELLEMENT' }}
                                </span>
                            </div>

                            <p class="mt-2 small text-muted">{{ $shop->next_opening }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Carte de localisation -->
            @if($shop->latitude && $shop->longitude)
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="card-title mb-3">
                        <i class="fas fa-map text-primary me-2"></i>Localisation
                    </h5>
                    <div id="singleShopMap" style="height: 400px; border-radius: 8px;"></div>
                </div>
            </div>
            @else
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body text-center py-5">
                    <i class="fas fa-map-marker-alt fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Localisation non disponible</h5>
                    <p class="text-muted">Les coordonnées GPS de cette boutique ne sont pas renseignées.</p>
                </div>
            </div>
            @endif
        </div>

        <!-- Actions et informations -->
        <div class="col-lg-4">
            <!-- Mini galerie d'images -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="card-title mb-3">
                        <i class="fas fa-images text-primary me-2"></i>Photos
                    </h5>
                    <div class="row g-2">
                        <div class="col-12">
                            <img src="{{ $shop->image_url }}"
                                 alt="{{ $shop->name }}"
                                 class="img-fluid rounded w-100"
                                 style="height: 200px; object-fit: cover;"
                                 onerror="this.src='{{ asset('assets/slid/2.png') }}'">
                        </div>
                        <!-- Vous pouvez ajouter plus d'images ici si vous avez un système de galerie -->
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="card-title mb-3">
                        <i class="fas fa-directions text-primary me-2"></i>Comment s'y rendre
                    </h5>

                    @if($shop->google_maps_url)
                    <a href="{{ $shop->google_maps_url }}" target="_blank"
                       class="btn btn-outline-primary w-100 mb-2">
                        <i class="fab fa-google me-2"></i>Google Maps
                    </a>
                    @endif

                    @if($shop->openstreetmap_url)
                    <a href="{{ $shop->openstreetmap_url }}" target="_blank"
                       class="btn btn-outline-success w-100 mb-2">
                        <i class="fas fa-map me-2"></i>OpenStreetMap
                    </a>
                    @endif

                    @if($shop->waze_url)
                    <a href="{{ $shop->waze_url }}" target="_blank"
                       class="btn btn-outline-info w-100 mb-2">
                        <i class="fab fa-waze me-2"></i>Waze
                    </a>
                    @endif

                    @if($shop->phone)
                    <a href="tel:{{ $shop->phone }}" class="btn btn-primary w-100 mb-2">
                        <i class="fas fa-phone me-2"></i>Appeler la boutique
                    </a>
                    @endif

                    @if($shop->email)
                    <a href="mailto:{{ $shop->email }}" class="btn btn-outline-secondary w-100">
                        <i class="fas fa-envelope me-2"></i>Envoyer un email
                    </a>
                    @endif
                </div>
            </div>

            <!-- Boutiques à proximité -->
            @if($nearbyShops->count() > 0)
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title mb-3">
                        <i class="fas fa-store text-primary me-2"></i>Boutiques à proximité
                    </h5>

                    @foreach($nearbyShops as $nearbyShop)
                    <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                        <div class="me-3">
                            <img src="{{ $nearbyShop->image_url }}"
                                 alt="{{ $nearbyShop->name }}"
                                 class="rounded-circle"
                                 style="width: 50px; height: 50px; object-fit: cover;"
                                 onerror="this.src='{{ asset('assets/slid/4.jpg') }}'">
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-1">{{ $nearbyShop->name }}</h6>
                            <p class="small text-muted mb-1">
                                {{ $nearbyShop->city }} ({{ $nearbyShop->postal_code }})
                            </p>
                            <p class="small text-muted mb-0">
                                <i class="fas fa-road me-1"></i>
                                {{ $nearbyShop->distance }} km
                            </p>
                        </div>
                        <div>
                            <a href="{{ route('shops.show', $nearbyShop->slug) }}"
                               class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    .object-fit-cover {
        object-fit: cover;
    }
    .shop-status {
        display: inline-block;
        padding: 8px 16px;
        border-radius: 20px;
        font-weight: bold;
        font-size: 14px;
    }
    .shop-status.open {
        background-color: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }
    .shop-status.closed {
        background-color: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }
</style>
@endpush

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Carte pour une boutique unique (seulement si les coordonnées existent)
    @if($shop->latitude && $shop->longitude)
    const shopLat = {{ $shop->latitude }};
    const shopLng = {{ $shop->longitude }};

    // Vérifier que les coordonnées sont valides
    if (!isNaN(shopLat) && !isNaN(shopLng) && shopLat !== 0 && shopLng !== 0) {
        const map = L.map('singleShopMap').setView([shopLat, shopLng], 15);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);

        // Marqueur de la boutique
        const shopIcon = L.divIcon({
            html: '<div style="background: #1B5778; color: white; border-radius: 50%; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; border: 3px solid white; box-shadow: 0 2px 5px rgba(0,0,0,0.3);"><i class="fas fa-store"></i></div>',
            className: 'custom-shop-marker',
            iconSize: [40, 40],
            iconAnchor: [20, 40],
            popupAnchor: [0, -40]
        });

        const marker = L.marker([shopLat, shopLng], { icon: shopIcon })
            .addTo(map)
            .bindPopup(`
                <div style="min-width: 200px;">
                    <h6 class="mb-1" style="color: #1B5778;">{{ $shop->name }}</h6>
                    <p class="mb-1 small">{{ $shop->address }}</p>
                    <p class="mb-1 small">{{ $shop->city }}, {{ $shop->postal_code }}</p>
                    <p class="mb-1 small"><i class="fas fa-clock"></i> {{ $shop->opening_hours }}</p>
                    <a href="{{ route('shops.show', $shop->slug) }}" class="btn btn-sm btn-primary mt-1 w-100">
                        Voir les détails
                    </a>
                </div>
            `);

        // Ajuster la vue pour s'assurer que le marqueur est visible
        map.setView([shopLat, shopLng], 15);

        // Ouvrir le popup automatiquement
        marker.openPopup();
    } else {
        document.getElementById('singleShopMap').innerHTML = `
            <div class="text-center py-5">
                <i class="fas fa-exclamation-triangle fa-3x text-warning mb-3"></i>
                <h5 class="text-muted">Coordonnées GPS invalides</h5>
                <p class="text-muted">Les coordonnées de cette boutique ne sont pas valides.</p>
            </div>
        `;
    }
    @endif
});
</script>
@endpush
@endsection
