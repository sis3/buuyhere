<?php

namespace Database\Seeders;

use App\Models\Shop;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ShopSeeder extends Seeder
{
    public function run()
    {
        $shops = [
            [
                'name' => 'Sodafill Paris',
                'description' => 'Boutique officielle Sodafill au cœur de Paris. Venez découvrir notre machine à soda portable et nos saveurs exclusives.',
                'address' => '123 Avenue des Champs-Élysées',
                'city' => 'Paris',
                'postal_code' => '75008',
                'country' => 'France',
                'phone' => '+33123456789',
                'email' => 'paris@Sodafill.com',
                'latitude' => 48.8698,
                'longitude' => 2.3078,
                'opening_time' => '09:00',
                'closing_time' => '19:00',
                'opening_days' => ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday'],
            ],
            [
                'name' => 'Sodafill Lyon',
                'description' => 'Distributeur agréé Sodafill à Lyon. Démonstrations gratuites et conseils personnalisés.',
                'address' => '45 Rue de la République',
                'city' => 'Lyon',
                'postal_code' => '69002',
                'country' => 'France',
                'phone' => '+33456789012',
                'email' => 'lyon@Sodafill.com',
                'latitude' => 45.7640,
                'longitude' => 4.8357,
                'opening_time' => '10:00',
                'closing_time' => '18:30',
                'opening_days' => ['tuesday', 'wednesday', 'thursday', 'friday', 'saturday'],
            ],
            [
                'name' => 'Sodafill Marseille',
                'description' => 'Boutique Sodafill au Vieux-Port de Marseille. Service après-vente et accessoires disponibles.',
                'address' => '78 Quai du Port',
                'city' => 'Marseille',
                'postal_code' => '13002',
                'country' => 'France',
                'phone' => '+33412345678',
                'email' => 'marseille@Sodafill.com',
                'latitude' => 43.2965,
                'longitude' => 5.3698,
                'opening_time' => '09:30',
                'closing_time' => '18:00',
                'opening_days' => ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday'],
            ],
            [
                'name' => 'Sodafill Toulouse',
                'description' => 'Magasin Sodafill à Toulouse. Large choix de sirops et accessoires pour votre machine.',
                'address' => '22 Allée Jean Jaurès',
                'city' => 'Toulouse',
                'postal_code' => '31000',
                'country' => 'France',
                'phone' => '+33512345678',
                'email' => 'toulouse@Sodafill.com',
                'latitude' => 43.6047,
                'longitude' => 1.4442,
                'opening_time' => '10:00',
                'closing_time' => '19:00',
                'opening_days' => ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday'],
            ],
            [
                'name' => 'Sodafill Lille',
                'description' => 'Point de vente Sodafill à Lille. Commandes en ligne et retrait en magasin disponible.',
                'address' => '15 Rue de la Madeleine',
                'city' => 'Lille',
                'postal_code' => '59000',
                'country' => 'France',
                'phone' => '+33312345678',
                'email' => 'lille@Sodafill.com',
                'latitude' => 50.6292,
                'longitude' => 3.0573,
                'opening_time' => '09:00',
                'closing_time' => '18:30',
                'opening_days' => ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday'],
            ],
            [
                'name' => 'Sodafill Bordeaux',
                'description' => 'Boutique Sodafill à Bordeaux. Dégustations et ateliers découverte chaque semaine.',
                'address' => '8 Rue Sainte-Catherine',
                'city' => 'Bordeaux',
                'postal_code' => '33000',
                'country' => 'France',
                'phone' => '+33598765432',
                'email' => 'bordeaux@Sodafill.com',
                'latitude' => 44.8378,
                'longitude' => -0.5792,
                'opening_time' => '09:30',
                'closing_time' => '19:30',
                'opening_days' => ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday'],
            ],
            [
                'name' => 'Sodafill Nice',
                'description' => 'Boutique Sodafill sur la Promenade des Anglais. Idéal pour les cadeaux et événements.',
                'address' => '56 Promenade des Anglais',
                'city' => 'Nice',
                'postal_code' => '06000',
                'country' => 'France',
                'phone' => '+33498765432',
                'email' => 'nice@Sodafill.com',
                'latitude' => 43.6959,
                'longitude' => 7.2717,
                'opening_time' => '10:00',
                'closing_time' => '20:00',
                'opening_days' => ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'],
            ],
            [
                'name' => 'Sodafill Strasbourg',
                'description' => 'Boutique Sodafill au centre de Strasbourg. Service en français, allemand et anglais.',
                'address' => '12 Place Kléber',
                'city' => 'Strasbourg',
                'postal_code' => '67000',
                'country' => 'France',
                'phone' => '+33398765432',
                'email' => 'strasbourg@Sodafill.com',
                'latitude' => 48.5831,
                'longitude' => 7.7478,
                'opening_time' => '09:00',
                'closing_time' => '18:00',
                'opening_days' => ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday'],
            ],
        ];

        foreach ($shops as $shopData) {
            $shopData['slug'] = Str::slug($shopData['name']);
            $shopData['image'] = 'shops/default-shop.jpg';
            $shopData['is_active'] = true;

            Shop::create($shopData);
        }
    }
}
