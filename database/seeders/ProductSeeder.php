<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

/**
 * Produits de démonstration buyhere (gadgets et électronique).
 * Les images sont des illustrations dans public/images/products/demo/ :
 * remplacez-les par vos vraies photos depuis l'administration.
 */
class ProductSeeder extends Seeder
{
    public function run()
    {
        $demo = 'images/products/demo/';

        $products = [
            ['Casque sans fil à réduction de bruit', 'audio', 'Soundcore', 39900, 49900, 14, 'casque-anc.svg', true,
                '<p>Casque Bluetooth circum-auriculaire avec réduction active du bruit, idéal pour les trajets et le télétravail.</p><ul><li>Jusqu\'à 40 h d\'autonomie</li><li>Charge USB-C</li><li>Micro intégré pour les appels</li></ul>'],
            ['Smartphone 128 Go, écran 6,6 pouces', 'smartphones', 'Samsung', 189000, null, 6, 'smartphone.svg', true,
                '<p>Smartphone polyvalent avec grand écran, double SIM et appareil photo performant.</p><ul><li>128 Go de stockage</li><li>Double SIM</li><li>Batterie 5 000 mAh</li></ul>'],
            ['Montre connectée sport', 'montres', 'Huawei', 64900, null, 22, 'montre.svg', true,
                '<p>Suivi du sport, du sommeil et des notifications du téléphone, directement au poignet.</p><ul><li>GPS intégré</li><li>Étanche</li><li>Jusqu\'à 10 jours d\'autonomie</li></ul>'],
            ['Manette sans fil pour PC et console', 'gaming', '8BitDo', 24500, 29900, 8, 'manette.svg', true,
                '<p>Manette Bluetooth compatible PC, Android et consoles, avec vibrations.</p><ul><li>Connexion Bluetooth ou câble</li><li>Batterie rechargeable</li></ul>'],
            ['Enceinte Bluetooth étanche', 'audio', 'JBL', 45000, null, 18, 'enceinte.svg', false,
                '<p>Enceinte portable au son puissant, résistante à l\'eau, pour la maison comme pour l\'extérieur.</p><ul><li>Étanche</li><li>Jusqu\'à 12 h d\'écoute</li></ul>'],
            ['Écouteurs true wireless', 'audio', 'Xiaomi', 19900, null, 40, 'ecouteurs.svg', true,
                '<p>Écouteurs sans fil légers avec boîtier de charge.</p><ul><li>Bluetooth 5.3</li><li>Commandes tactiles</li></ul>'],
            ['Batterie externe 20 000 mAh charge rapide', 'accessoires', 'Anker', 15500, null, 25, 'batterie.svg', false,
                '<p>Rechargez votre téléphone plusieurs fois, où que vous soyez.</p><ul><li>20 000 mAh</li><li>Sorties USB-C et USB-A</li></ul>'],
            ['Clavier mécanique rétroéclairé 75 %', 'informatique', 'Keychron', 32000, null, 9, 'clavier.svg', false,
                '<p>Clavier compact sans fil, compatible Windows et macOS.</p><ul><li>Rétroéclairage</li><li>Bluetooth et filaire</li></ul>'],
        ];

        foreach ($products as $i => [$name, $type, $vendor, $price, $compare, $qty, $image, $featured, $description]) {
            Product::updateOrCreate(
                ['slug' => \Illuminate\Support\Str::slug($name)],
                [
                    'name' => $name,
                    'description' => $description,
                    'type' => $type,
                    'vendor' => $vendor,
                    'price' => $price,
                    'compare_at_price' => $compare,
                    'quantity' => $qty,
                    'is_featured' => $featured,
                    'is_active' => true,
                    'sku' => 'BH-' . str_pad((string) ($i + 1), 4, '0', STR_PAD_LEFT),
                    'image' => $demo . $image,
                ]
            );
        }
    }
}
