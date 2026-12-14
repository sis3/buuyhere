<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shop;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ShopController extends Controller
{
    public function index()
    {
        $shops = Shop::latest()->paginate(10);
        return view('admin.shops.index', compact('shops'));
    }

    public function create()
    {
        $days = [
            'monday' => 'Lundi',
            'tuesday' => 'Mardi',
            'wednesday' => 'Mercredi',
            'thursday' => 'Jeudi',
            'friday' => 'Vendredi',
            'saturday' => 'Samedi',
            'sunday' => 'Dimanche',
        ];

        return view('admin.shops.create', compact('days'));
    }

   public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'address' => 'required|string',
        'city' => 'required|string',
        'postal_code' => 'required|string',
        'country' => 'required|string',
        'phone' => 'nullable|string',
        'email' => 'nullable|email',
        'latitude' => 'nullable|numeric|between:-90,90',
        'longitude' => 'nullable|numeric|between:-180,180',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp',
        'opening_time' => 'nullable|date_format:H:i',
        'closing_time' => 'nullable|date_format:H:i',
        'opening_days' => 'nullable|array',
        'is_active' => 'boolean',
    ]);

    $data = $request->all();
    $data['slug'] = Str::slug($request->name);

    // Gestion du champ is_active
    $data['is_active'] = $request->boolean('is_active');

    // Gestion des jours d'ouverture - IMPORTANT: ne pas encoder en JSON ici
    // Laravel le fera automatiquement grâce au cast 'array'
    $data['opening_days'] = $request->has('opening_days') ? $request->opening_days : null;

    // Gestion de l'image
    if ($request->hasFile('image')) {
        $filename = time() . '_' . Str::slug($request->name) . '.' . $request->file('image')->getClientOriginalExtension();
        $data['image'] = $request->file('image')->storeAs('shops', $filename, 'public');
    }

    Shop::create($data);

    return redirect()->route('admin.shops.index')
        ->with('success', 'Boutique créée avec succès.');
}

public function update(Request $request, Shop $shop)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'address' => 'required|string',
        'city' => 'required|string',
        'postal_code' => 'required|string',
        'country' => 'required|string',
        'phone' => 'nullable|string',
        'email' => 'nullable|email',
        'latitude' => 'nullable|numeric|between:-90,90',
        'longitude' => 'nullable|numeric|between:-180,180',
        'image' => 'nullable|image|max:2048',
        'opening_time' => 'nullable|date_format:H:i',
        'closing_time' => 'nullable|date_format:H:i',
        'opening_days' => 'nullable|array',
        'is_active' => 'boolean',
    ]);

    $data = $request->except('_token', '_method');
    $data['slug'] = Str::slug($request->name);

    // Gestion du champ is_active
    $data['is_active'] = $request->boolean('is_active');

    // Gestion des jours d'ouverture
    $data['opening_days'] = $request->has('opening_days') ? $request->opening_days : null;

    if ($request->hasFile('image')) {
        // Supprimer l'ancienne image
        if ($shop->image) {
            \Storage::disk('public')->delete($shop->image);
        }
        $data['image'] = $request->file('image')->store('shops', 'public');
    } elseif ($request->has('remove_image')) {
        if ($shop->image) {
            \Storage::disk('public')->delete($shop->image);
        }
        $data['image'] = null;
    }

    $shop->update($data);

    return redirect()->route('admin.shops.index')
        ->with('success', 'Boutique mise à jour avec succès.');
}

   public function show(Shop $shop, Request $request)
{
    $days = [
        'monday' => 'Lundi',
        'tuesday' => 'Mardi',
        'wednesday' => 'Mercredi',
        'thursday' => 'Jeudi',
        'friday' => 'Vendredi',
        'saturday' => 'Samedi',
        'sunday' => 'Dimanche',
    ];

    // Optionnel : récupérer d'autres boutiques pour afficher sur une carte
    $shops = Shop::where('id', '!=', $shop->id)
        ->whereNotNull('latitude')
        ->whereNotNull('longitude')
        ->get();

    return view('admin.shops.show', compact(
        'shops',
        'days',
        //'otherShops'
        ));
}

    public function edit(Shop $shop)
    {
        $days = [
            'monday' => 'Lundi',
            'tuesday' => 'Mardi',
            'wednesday' => 'Mercredi',
            'thursday' => 'Jeudi',
            'friday' => 'Vendredi',
            'saturday' => 'Samedi',
            'sunday' => 'Dimanche',
        ];

        return view('admin.shops.edit', compact('shop', 'days'));
    }

   /*  public function update(Request $request, Shop $shop)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'address' => 'required|string',
            'city' => 'required|string',
            'postal_code' => 'required|string',
            'country' => 'required|string',
            'phone' => 'nullable|string',
            'email' => 'nullable|email',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'image' => 'nullable|image|max:2048',
            'opening_time' => 'nullable|date_format:H:i',
            'closing_time' => 'nullable|date_format:H:i',
            'opening_days' => 'nullable|array',
            'is_active' => 'boolean',
        ]);

        $data = $request->except('_token', '_method');
        $data['slug'] = Str::slug($request->name);

        if ($request->hasFile('image')) {
            // Supprimer l'ancienne image
            if ($shop->image) {
                \Storage::disk('public')->delete($shop->image);
            }
            $data['image'] = $request->file('image')->store('shops', 'public');
        } elseif ($request->has('remove_image')) {
            if ($shop->image) {
                \Storage::disk('public')->delete($shop->image);
            }
            $data['image'] = null;
        }

        // Convertir les heures
        $data['opening_time'] = $request->opening_time ?: null;
        $data['closing_time'] = $request->closing_time ?: null;

        $shop->update($data);

        return redirect()->route('admin.shops.index')
            ->with('success', 'Boutique mise à jour avec succès.');
    } */

    public function destroy(Shop $shop)
    {
        if ($shop->image) {
            \Storage::disk('public')->delete($shop->image);
        }

        $shop->delete();

        return redirect()->route('admin.shops.index')
            ->with('success', 'Boutique supprimée avec succès.');
    }

    public function geocode(Request $request)
    {
        $request->validate([
            'address' => 'required|string',
            'city' => 'required|string',
            'postal_code' => 'required|string',
        ]);

        $address = urlencode("{$request->address}, {$request->postal_code} {$request->city}, {$request->country}");

        // Utilisation de l'API Nominatim (OpenStreetMap) - Gratuite
        $url = "https://nominatim.openstreetmap.org/search?q={$address}&format=json&limit=1";

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_USERAGENT, 'Laravel-Shop-System'); // Nécessaire pour Nominatim
        $response = curl_exec($ch);
        curl_close($ch);

        $data = json_decode($response, true);

        if (!empty($data)) {
            return response()->json([
                'latitude' => $data[0]['lat'],
                'longitude' => $data[0]['lon'],
                'address' => $data[0]['display_name']
            ]);
        }

        return response()->json(['error' => 'Adresse non trouvée'], 404);
    }

    public function map()
    {
        $shops = Shop::active()->get();
        return view('admin.shops.map', compact('shops'));
    }
}
