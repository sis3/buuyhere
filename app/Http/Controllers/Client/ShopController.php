<?php

namespace App\Http\Controllers\Client;
use App\Http\Controllers\Controller;
use App\Models\Shop;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    /**
     * Afficher toutes les boutiques avec carte
     */
    public function index(Request $request)
    {
        $shops = Shop::where('is_active', '1');

        // Filtres
        if ($request->has('city') && $request->city) {
            $shops->where('city', 'like', '%' . $request->city . '%');
        }

        if ($request->has('postal_code') && $request->postal_code) {
            $shops->where('postal_code', 'like', $request->postal_code . '%');
        }

        // Boutiques ouvertes maintenant
        if ($request->has('open_now') && $request->open_now) {
            $shops->openNow();
        }

        $shops = $shops->orderBy('city')->orderBy('name')->get();

        // Villes uniques pour le filtre
        $cities = Shop::where('is_active', '1')->distinct()->pluck('city')->sort();

        // Données pour la carte
        $mapData = $shops->map(function ($shop) {
            return $shop->toMapMarker();
        });

        // Centre par défaut (Paris)
        $defaultLat = 48.8566;
        $defaultLng = 2.3522;

        // Si localisation disponible, centrer sur l'utilisateur
        if ($request->has('lat') && $request->has('lng')) {
            $defaultLat = $request->lat;
            $defaultLng = $request->lng;

            // Calculer les distances
            $shops = Shop::getWithDistance($defaultLat, $defaultLng);
        }

        return view('client.shops.index', compact('shops', 'cities', 'mapData', 'defaultLat', 'defaultLng'));
    }

    /**
     * Afficher une boutique spécifique
     */
    public function show($slug)
    {
        $shop = Shop::where('slug', $slug)->firstOrFail();

        // Boutiques à proximité (moins de 50km)
        $nearbyShops = Shop::where('id', '!=', $shop->id)
            //->active()
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get()
            ->map(function ($nearbyShop) use ($shop) {
                $nearbyShop->distance = $nearbyShop->calculateDistance(
                    $shop->latitude,
                    $shop->longitude
                );
                return $nearbyShop;
            })
            ->filter(function ($nearbyShop) {
                return $nearbyShop->distance !== null && $nearbyShop->distance <= 50;
            })
            ->sortBy('distance')
            ->take(3);

        return view('client.shops.show', compact('shop', 'nearbyShops'));
    }

    /**
     * API pour les marqueurs de carte
     */
    public function apiMarkers()
    {
        $shops = Shop::active()
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get()
            ->map(function ($shop) {
                return $shop->toMapMarker();
            });

        return response()->json($shops);
    }

    /**
     * API pour les boutiques à proximité
     */
    public function apiNearby(Request $request)
    {
        $request->validate([
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
            'radius' => 'nullable|numeric|min:1|max:200'
        ]);

        $radius = $request->radius ?? 50;
        $shops = Shop::nearby($request->lat, $request->lng, $radius)
            ->get()
            ->map(function ($shop) {
                return array_merge($shop->toMapMarker(), [
                    'distance' => round($shop->distance, 1)
                ]);
            });

        return response()->json([
            'success' => true,
            'count' => $shops->count(),
            'shops' => $shops,
            'center' => ['lat' => $request->lat, 'lng' => $request->lng],
            'radius' => $radius
        ]);
    }

    /**
     * Recherche de boutiques
     */
    public function apiSearch(Request $request)
    {
        $request->validate([
            'q' => 'nullable|string|min:2',
            'city' => 'nullable|string',
            'open_now' => 'nullable|boolean'
        ]);

        $query = Shop::active();

        if ($request->has('q') && $request->q) {
            $query->search($request->q);
        }

        if ($request->has('city') && $request->city) {
            $query->where('city', 'like', '%' . $request->city . '%');
        }

        if ($request->has('open_now') && $request->open_now) {
            $query->openNow();
        }

        $shops = $query->get()->map(function ($shop) {
            return $shop->toMapMarker();
        });

        return response()->json([
            'success' => true,
            'count' => $shops->count(),
            'shops' => $shops
        ]);
    }

    /**
     * Géocodage d'adresse (pour les boutiques sans coordonnées)
     */
    public function geocode(Request $request)
    {
        $request->validate([
            'address' => 'required|string'
        ]);

        // Utilisation du service OpenStreetMap Nominatim
        $address = urlencode($request->address);
        $url = "https://nominatim.openstreetmap.org/search?format=json&q={$address}&limit=1";

        try {
            $client = new \GuzzleHttp\Client([
                'headers' => [
                    'User-Agent' => 'SodaXpress/1.0',
                    'Accept' => 'application/json',
                ]
            ]);

            $response = $client->get($url);
            $data = json_decode($response->getBody(), true);

            if (!empty($data)) {
                return response()->json([
                    'success' => true,
                    'latitude' => $data[0]['lat'],
                    'longitude' => $data[0]['lon'],
                    'display_name' => $data[0]['display_name']
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Adresse non trouvée'
            ], 404);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de géocodage: ' . $e->getMessage()
            ], 500);
        }
    }
}
