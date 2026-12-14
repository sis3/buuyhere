@extends('client.home.layouts.app')

@section('title', 'Nos points de vente | buyhere')
@section('meta-description', 'Trouvez un point de vente buyhere près de chez vous : adresses, horaires et itinéraires.')

@section('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.css" />
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.Default.css" />
<link rel="stylesheet" href="https://unpkg.com/leaflet-control-geocoder@2.4.0/dist/Control.Geocoder.css" />

<style>
    .shop-map-container {
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    }

    #shopMap {
        height: 600px;
        width: 100%;
    }

    .shop-card {
        transition: all 0.3s ease;
        border: 2px solid transparent;
        margin-bottom: 15px;
        cursor: pointer;
    }

    .shop-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        border-color: #1B5778;
    }

    .shop-card.active {
        border-color: #1B5778;
        background-color: rgba(27, 87, 120, 0.05);
    }

    .shop-status {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 15px;
        font-size: 12px;
        font-weight: bold;
        text-transform: uppercase;
    }

    .shop-status.open {
        background-color: #d4edda;
        color: #1B5778;
    }

    .shop-status.closed {
        background-color: #f8d7da;
        color: #721c24;
    }

    .distance-badge {
        background-color: #1B5778;
        color: white;
        padding: 3px 8px;
        border-radius: 10px;
        font-size: 12px;
        font-weight: bold;
    }

    .filter-container {
        background: white;
        border-radius: 10px;
        padding: 20px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        margin-bottom: 20px;
    }

    .shop-info-window {
        min-width: 280px;
        max-width: 350px;
    }

    .shop-info-window h5 {
        color: #1B5778;
        margin-bottom: 10px;
    }

    .shop-info-window .btn-map {
        display: inline-block;
        padding: 6px 12px;
        margin-right: 5px;
        border-radius: 4px;
        text-decoration: none;
        font-size: 13px;
        transition: all 0.3s;
    }

    .shop-info-window .btn-details {
        background: #1B5778;
        color: white;
        border: none;
    }

    .shop-info-window .btn-route {
        background: #1B5778;
        color: white;
        border: none;
    }

    .leaflet-popup-content {
        margin: 15px;
    }

    .location-btn {
        position: absolute;
        top: 10px;
        right: 10px;
        z-index: 1000;
        background: white;
        border: 1px solid #ccc;
        border-radius: 4px;
        padding: 8px 12px;
        cursor: pointer;
    }

    .location-btn:hover {
        background: #f8f9fa;
    }

    .no-shops-message {
        text-align: center;
        padding: 40px;
        background: #f8f9fa;
        border-radius: 10px;
    }

    .shop-marker {
        width: 40px;
        height: 40px;
        background: #1B5778;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: bold;
        border: 3px solid white;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
    }

    .user-marker {
        background: #ff6b6b;
    }

    @media (max-width: 768px) {
        #shopMap {
            height: 400px;
        }

        .shop-info-window {
            min-width: 200px;
            max-width: 250px;
        }
    }
</style>
@endsection

@section('content')
<div class="container-fluid py-5 bg-light">
    <div class="container">
        <!-- En-tête de page -->
        <div class="row mb-5">
            <div class="col-12 text-center">
                <h1 class="display-4 fw-bold mb-3" style="color: #1B5778">
                    <i class="fas fa-map-marker-alt me-2"></i>Nos points de vente buyhere
                </h1>
                <p class="lead text-muted">
                    Découvrez nos boutiques partenaires et points de vente en Côte d'ivoire.
                    Voyez les appareils en vrai, repartez avec vos accessoires ou demandez conseil sur place.
                </p>
            </div>
        </div>

        <!-- Filtres et recherche -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="filter-container">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-search"></i>
                                </span>
                                <input type="text" id="searchInput" class="form-control"
                                    placeholder="Rechercher par ville, code postal ou nom...">
                            </div>
                        </div>

                        <div class="col-md-3">
                            <select id="cityFilter" class="form-select">
                                <option value="">Toutes les villes</option>
                                @foreach($cities as $city)
                                <option value="{{ $city }}">{{ $city }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3">
                            <select id="statusFilter" class="form-select">
                                <option value="">Toutes les boutiques</option>
                                <option value="open">Ouvertes maintenant</option>
                                <option value="closed">Fermées actuellement</option>
                            </select>
                        </div>

                        <div class="col-md-2">
                            <button id="resetFilters" class="btn btn-outline-secondary w-100">
                                <i class="fas fa-redo me-1"></i>Réinitialiser
                            </button>
                        </div>
                    </div>

                    <!-- Localisation utilisateur -->
                    <div class="row mt-3">
                        <div class="col-12">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <button id="locateMe" class="btn btn-primary btn-sm">
                                        <i class="fas fa-location-arrow me-1"></i>Me localiser
                                    </button>
                                    <button id="showAllShops" class="btn btn-outline-primary btn-sm ms-2">
                                        <i class="fas fa-globe-europe me-1"></i>Toute la Côte d'ivoire
                                    </button>
                                </div>
                                <div class="text-muted small">
                                    <span id="shopCount">{{ $shops->count() }}</span> boutiques trouvées
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contenu principal -->
        <div class="row">
            <!-- Liste des boutiques -->
            <div class="col-lg-4 mb-4 mb-lg-0">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header text-white" style="background-color: #1B5778">
                        <h5 class="mb-0">
                            <i class="fas fa-store me-2"></i>Nos boutiques
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="list-group list-group-flush" id="shopList">
                            @forelse($shops as $shop)
                            <div class="list-group-item shop-card" data-shop-id="{{ $shop->id }}"
                                data-lat="{{ $shop->latitude }}" data-lng="{{ $shop->longitude }}"
                                data-city="{{ $shop->city }}"
                                data-status="{{ $shop->is_open_now ? 'open' : 'closed' }}">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div class="flex-grow-1">
                                        <h6 class="fw-bold mb-1 " style="color: #1B5778">
                                            {{ $shop->name }}
                                        </h6>
                                        <p class="text-muted small mb-2">
                                            <i class="fas fa-map-marker-alt me-1"></i>
                                            {{ $shop->city }} ({{ $shop->postal_code }})
                                        </p>
                                        <div class="d-flex align-items-center mb-2">
                                            <span class="shop-status {{ $shop->is_open_now ? 'open' : 'closed' }}">
                                                {{ $shop->is_open_now ? 'OUVERT' : 'FERMÉ' }}
                                            </span>
                                            <span class="ms-2 small text-muted">
                                                <i class="fas fa-clock me-1"></i>{{ $shop->opening_hours }}
                                            </span>
                                        </div>
                                        <p class="small text-muted mb-2">
                                            <i class="fas fa-calendar me-1"></i>
                                            {{ $shop->opening_days_formatted }}
                                        </p>
                                        @if($shop->distance)
                                        <div class="distance-badge">
                                            <i class="fas fa-road me-1"></i>{{ $shop->distance }} km
                                        </div>
                                        @endif
                                    </div>
                                    <div class="ms-3">
                                        <a href="{{ route('shops.show', $shop->slug) }}"
                                            class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            @empty
                            <div class="list-group-item">
                                <div class="no-shops-message">
                                    <i class="fas fa-store fa-3x text-muted mb-3"></i>
                                    <h5>Aucune boutique trouvée</h5>
                                    <p class="text-muted">
                                        Essayez de modifier vos filtres ou sélectionnez une autre ville.
                                    </p>
                                </div>
                            </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <!-- Carte OpenStreetMap -->
            <div class="col-lg-8">
                <div class="shop-map-container">
                    <div id="shopMap"></div>
                    <button id="centerMap" class="location-btn">
                        <i class="fas fa-crosshairs"></i> Centrer
                    </button>
                </div>

                <!-- Informations carte -->
                <div class="row mt-3">
                    <div class="col-md-6">
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Comment utiliser la carte :</strong>
                            <ul class="mb-0 mt-2 small">
                                <li>Cliquez sur un marqueur pour voir les détails</li>
                                <li>Utilisez la loupe pour chercher une adresse</li>
                                <li>Cliquez sur "Me localiser" pour vous centrer sur la carte</li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="alert alert-success">
                            <i class="fas fa-store me-2"></i>
                            <strong>Services en boutique :</strong>
                            <ul class="mb-0 mt-2 small">
                                <li>Démonstrations gratuites</li>
                                <li>Démonstration des appareils</li>
                                <li>Conseils personnalisés</li>
                                <li>Service après-vente</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Informations supplémentaires -->
        <div class="row mt-5">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4 text-center">
                                <div class="mb-3">
                                    <i class="fas fa-clock fa-2x  mb-3" style="color: #1B5778"></i>
                                    <h5>Horaires standard</h5>
                                    <p class="text-muted">
                                        La plupart de nos boutiques sont ouvertes du lundi au samedi,
                                        de 9h00 à 19h00. Consultez les horaires spécifiques pour chaque boutique.
                                    </p>
                                </div>
                            </div>
                            <div class="col-md-4 text-center">
                                <div class="mb-3">
                                    <i class="fas fa-phone fa-2x  mb-3" style="color: #1B5778"></i>
                                    <h5>Contactez-nous</h5>
                                    <p class="text-muted">
                                        Besoin d'aide ? Contactez notre service client au
                                        <a style="color: #1B5778" href="tel:+2250789461730">+2250789461730</a>
                                        ou par email à
                                        <a style="color: #1B5778"
                                            href="https://wa.me/{{ config('shop.whatsapp') }}" target="_blank" rel="noopener">WhatsApp</a>
                                    </p>
                                </div>
                            </div>
                            <div class="col-md-4 text-center">
                                <div class="mb-3">
                                    <i class="fas fa-truck fa-2x  mb-3" style="color: #1B5778"></i>
                                    <h5>Livraison</h5>
                                    <p class="text-muted">
                                        Commandez en ligne et retirez en boutique gratuitement.
                                        Livraison à domicile disponible pour les produits en stock.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js"></script>
<script src="https://unpkg.com/leaflet-control-geocoder@2.4.0/dist/Control.Geocoder.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
    // Initialisation de la carte OpenStreetMap - Centrée sur la Côte d'Ivoire (Yamoussoukro)
    const defaultLat = 5.3600;
    const defaultLng = -4.0080;
    const defaultZoom = 15;

    const map = L.map('shopMap').setView([defaultLat, defaultLng], 7); // Zoom niveau 7 pour voir tout le pays

    // Ajout des tuiles OpenStreetMap
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributeurs',
        maxZoom: 19,
    }).addTo(map);

    // Ajout du contrôle de recherche
    L.Control.geocoder({
        defaultMarkGeocode: false,
        placeholder: 'Rechercher une adresse...',
        collapsed: true,
    }).on('markgeocode', function(e) {
        map.setView(e.geocode.center, 13);
    }).addTo(map);

    // Cluster de marqueurs
    const markers = L.markerClusterGroup({
        maxClusterRadius: 50,
        spiderfyOnMaxZoom: true,
        showCoverageOnHover: false,
        zoomToBoundsOnClick: true,
        chunkedLoading: true,
        chunkInterval: 100
    });

    // Icône personnalisée pour les boutiques
    const shopIcon = L.divIcon({
        html: '<div class="shop-marker"><i class="fas fa-store"></i></div>',
        className: 'custom-shop-marker',
        iconSize: [40, 40],
        iconAnchor: [20, 40],
        popupAnchor: [0, -40]
    });

    // Icône pour la position de l'utilisateur
    const userIcon = L.divIcon({
        html: '<div class="shop-marker user-marker"><i class="fas fa-user"></i></div>',
        className: 'custom-user-marker',
        iconSize: [40, 40],
        iconAnchor: [20, 40]
    });

    // Marqueur de l'utilisateur
    let userMarker = null;
    let userPosition = null;

    // Stocker tous les marqueurs pour filtrage
    let allMarkers = [];
    let allShops = @json($mapData);

    // Ajouter les marqueurs des boutiques
    allShops.forEach(shop => {
        if (shop.latitude && shop.longitude) {
            const marker = L.marker([shop.latitude, shop.longitude], { icon: shopIcon })
                .bindPopup(shop.popup_content)
                .on('popupopen', function() {
                    // Mettre en surbrillance la carte correspondante
                    highlightShopCard(shop.id);
                })
                .on('click', function() {
                    // Ouvrir automatiquement le popup
                    this.openPopup();
                });

            marker.shopData = shop;
            allMarkers.push(marker);
            markers.addLayer(marker);
        }
    });

    // Ajouter les marqueurs groupés à la carte
    map.addLayer(markers);

    // Fonction pour mettre en surbrillance une carte boutique
    function highlightShopCard(shopId) {
        // Retirer la classe active de toutes les cartes
        document.querySelectorAll('.shop-card').forEach(card => {
            card.classList.remove('active');
        });

        // Ajouter la classe active à la carte correspondante
        const shopCard = document.querySelector(`.shop-card[data-shop-id="${shopId}"]`);
        if (shopCard) {
            shopCard.classList.add('active');
            shopCard.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    }

    // Fonction pour filtrer les marqueurs
    function filterMarkers() {
        const searchTerm = document.getElementById('searchInput').value.toLowerCase();
        const cityFilter = document.getElementById('cityFilter').value;
        const statusFilter = document.getElementById('statusFilter').value;

        // Cacher tous les marqueurs d'abord
        markers.clearLayers();

        let visibleCount = 0;
        const filteredMarkers = allMarkers.filter(marker => {
            const shop = marker.shopData;
            let visible = true;

            // Filtre par recherche
            if (searchTerm && !shop.name.toLowerCase().includes(searchTerm) &&
                !shop.address.toLowerCase().includes(searchTerm) &&
                !shop.city.toLowerCase().includes(searchTerm)) {
                visible = false;
            }

            // Filtre par ville
            if (cityFilter && shop.city !== cityFilter) {
                visible = false;
            }

            // Filtre par statut
            if (statusFilter) {
                if (statusFilter === 'open' && !shop.is_open_now) {
                    visible = false;
                }
                if (statusFilter === 'closed' && shop.is_open_now) {
                    visible = false;
                }
            }

            if (visible) {
                markers.addLayer(marker);
                visibleCount++;
            }

            return visible;
        });

        // Mettre à jour le compteur
        document.getElementById('shopCount').textContent = visibleCount;

        // Ajuster la vue si nécessaire
        if (filteredMarkers.length > 0) {
            const group = new L.featureGroup(filteredMarkers);
            map.fitBounds(group.getBounds().pad(0.1));
        }

        // Filtrer également la liste
        filterShopList();
    }

    // Fonction pour filtrer la liste des boutiques
    function filterShopList() {
        const searchTerm = document.getElementById('searchInput').value.toLowerCase();
        const cityFilter = document.getElementById('cityFilter').value;
        const statusFilter = document.getElementById('statusFilter').value;

        document.querySelectorAll('.shop-card').forEach(card => {
            const shopId = card.dataset.shopId;
            const city = card.dataset.city;
            const status = card.dataset.status;

            let visible = true;

            // Filtre par ville
            if (cityFilter && city !== cityFilter) {
                visible = false;
            }

            // Filtre par statut
            if (statusFilter && status !== statusFilter) {
                visible = false;
            }

            // Filtre par recherche (recherche dans le texte de la carte)
            if (searchTerm) {
                const cardText = card.textContent.toLowerCase();
                if (!cardText.includes(searchTerm)) {
                    visible = false;
                }
            }

            // Afficher/masquer la carte
            card.style.display = visible ? 'block' : 'none';
        });
    }

    // Écouteurs d'événements pour les filtres
    document.getElementById('searchInput').addEventListener('input', filterMarkers);
    document.getElementById('cityFilter').addEventListener('change', filterMarkers);
    document.getElementById('statusFilter').addEventListener('change', filterMarkers);

    // Réinitialiser les filtres
    document.getElementById('resetFilters').addEventListener('click', function() {
        document.getElementById('searchInput').value = '';
        document.getElementById('cityFilter').value = '';
        document.getElementById('statusFilter').value = '';
        filterMarkers();
    });

    // Centrer la carte sur toutes les boutiques
    document.getElementById('showAllShops').addEventListener('click', function() {
        if (allMarkers.length > 0) {
            const group = new L.featureGroup(allMarkers);
            map.fitBounds(group.getBounds().pad(0.1));
        }
    });

    // Centrer la carte sur la Côte d'Ivoire
    document.getElementById('centerMap').addEventListener('click', function() {
        map.setView([defaultLat, defaultLng], 7);
    });

    // Localisation de l'utilisateur
    document.getElementById('locateMe').addEventListener('click', function() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                function(position) {
                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;

                    userPosition = { lat, lng };

                    // Supprimer l'ancien marqueur si existe
                    if (userMarker) {
                        map.removeLayer(userMarker);
                    }

                    // Ajouter un nouveau marqueur
                    userMarker = L.marker([lat, lng], { icon: userIcon })
                        .addTo(map)
                        .bindPopup('Votre position actuelle')
                        .openPopup();

                    // Centrer la carte sur l'utilisateur
                    map.setView([lat, lng], 13);

                    // Calculer les distances et trier les boutiques
                    calculateDistances(lat, lng);
                },
                function(error) {
                    alert('Impossible d\'obtenir votre localisation. Veuillez vérifier les permissions de géolocalisation.');
                    console.error('Erreur de géolocalisation:', error);
                }
            );
        } else {
            alert('La géolocalisation n\'est pas supportée par votre navigateur.');
        }
    });

    // Calculer les distances depuis la position de l'utilisateur
    function calculateDistances(lat, lng) {
        allShops.forEach(shop => {
            if (shop.latitude && shop.longitude) {
                const distance = calculateDistance(lat, lng, shop.latitude, shop.longitude);
                shop.distance = distance;
            }
        });

        // Mettre à jour l'affichage
        updateShopDistances();
    }

    // Formule de distance haversine
    function calculateDistance(lat1, lon1, lat2, lon2) {
        const R = 6371; // Rayon de la Terre en km
        const dLat = (lat2 - lat1) * Math.PI / 180;
        const dLon = (lon2 - lon1) * Math.PI / 180;
        const a = Math.sin(dLat/2) * Math.sin(dLat/2) +
                  Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                  Math.sin(dLon/2) * Math.sin(dLon/2);
        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
        return Math.round(R * c * 10) / 10; // Arrondir à 1 décimale
    }

    // Mettre à jour l'affichage des distances
    function updateShopDistances() {
        document.querySelectorAll('.shop-card').forEach(card => {
            const shopId = parseInt(card.dataset.shopId);
            const shop = allShops.find(s => s.id === shopId);

            if (shop && shop.distance) {
                // Chercher ou créer le badge de distance
                let distanceBadge = card.querySelector('.distance-badge');
                if (!distanceBadge) {
                    distanceBadge = document.createElement('div');
                    distanceBadge.className = 'distance-badge mt-2';
                    card.querySelector('.flex-grow-1').appendChild(distanceBadge);
                }

                distanceBadge.innerHTML = `<i class="fas fa-road me-1"></i>${shop.distance} km`;
            }
        });
    }

    // Gestion du clic sur les cartes boutique
    document.querySelectorAll('.shop-card').forEach(card => {
        card.addEventListener('click', function() {
            const lat = parseFloat(this.dataset.lat);
            const lng = parseFloat(this.dataset.lng);
            const shopId = this.dataset.shopId;

            // Trouver le marqueur correspondant
            const marker = allMarkers.find(m => m.shopData.id == shopId);
            if (marker) {
                // Centrer la carte sur le marqueur
                map.setView([lat, lng], 15);

                // Ouvrir le popup
                marker.openPopup();

                // Mettre en surbrillance la carte
                highlightShopCard(shopId);
            }
        });
    });

    // Initialiser les filtres
    filterMarkers();
});
</script>
@endsection
