<?php

namespace Database\Seeders;

use App\Models\Shop;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Points de vente de démonstration buyhere. Adresses fictives : modifiez-les dans Admin > Points de vente.
 */
class ShopSeeder extends Seeder
{
    public function run()
    {
        $weekdays = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday'];

        $shops = [
            [
                'name' => 'buyhere Cocody',
                'description' => 'Boutique principale : tous les gadgets en vitrine, retrait des commandes et conseils.',
                'address' => 'Boulevard Latrille, près du carrefour Duncan',
                'city' => 'Abidjan',
                'postal_code' => '00225',
                'country' => "Côte d'Ivoire",
                'latitude' => 5.3600,
                'longitude' => -3.9900,
                'opening_time' => '09:00',
                'closing_time' => '19:00',
                'opening_days' => $weekdays,
            ],
            [
                'name' => 'buyhere Plateau',
                'description' => 'Point de retrait au centre des affaires, pratique pour passer après le travail.',
                'address' => 'Avenue Chardy',
                'city' => 'Abidjan',
                'postal_code' => '00225',
                'country' => "Côte d'Ivoire",
                'latitude' => 5.3236,
                'longitude' => -4.0190,
                'opening_time' => '08:30',
                'closing_time' => '18:00',
                'opening_days' => ['monday', 'tuesday', 'wednesday', 'thursday', 'friday'],
            ],
            [
                'name' => 'buyhere Bamako ACI 2000',
                'description' => 'Retrait des commandes et démonstration des produits à Bamako.',
                'address' => 'Hamdallaye ACI 2000',
                'city' => 'Bamako',
                'postal_code' => '00223',
                'country' => 'Mali',
                'latitude' => 12.6250,
                'longitude' => -8.0300,
                'opening_time' => '09:00',
                'closing_time' => '19:00',
                'opening_days' => $weekdays,
            ],
        ];

        foreach ($shops as $shop) {
            Shop::updateOrCreate(
                ['slug' => Str::slug($shop['name'])],
                $shop + ['phone' => config('shop.phone'), 'email' => config('shop.email'), 'is_active' => true]
            );
        }
    }
}
