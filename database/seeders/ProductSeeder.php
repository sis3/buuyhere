<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Produits de démonstration buyhere : environ 3 par grande catégorie.
 *
 * Les images sont des illustrations dans public/images/products/demo/
 * (certaines dessinées à partir des icônes Font Awesome Free, licence CC BY 4.0).
 * Remplacez-les par vos vraies photos depuis Admin > Produits.
 *
 * Relancer ce seeder met à jour les produits existants (même adresse) sans créer de doublon.
 */
class ProductSeeder extends Seeder
{
    /**
     * [nom, sous-catégorie, marque, prix, prix barré, stock, image, coup de cœur, état, description]
     * état : null = normal, 'soon' = « Arrive bientôt »
     */
    public const PRODUCTS = [
        // Téléphonie
        ['Smartphone 128 Go, écran 6,6 pouces', 'smartphones-et-tablettes', 'Samsung', 189000, null, 6, 'smartphone', true, null, 'Grand écran, double SIM et batterie qui tient la journée.'],
        ['Tablette 10 pouces pour enfants', 'smartphones-et-tablettes', 'Lenovo', 79000, 89000, 4, 'tablette', false, null, 'Coque antichoc et contrôle parental inclus.'],
        ['Coque antichoc transparente', 'coques-et-protections', null, 3500, null, 60, 'coque', false, null, 'Protège les coins et le dos sans cacher la couleur du téléphone.'],
        ['Câble USB-C tressé 2 m', 'chargeurs-et-cables', 'Ugreen', 4500, 6000, 80, 'cable', false, null, 'Charge rapide jusqu\'à 60 W, résiste aux torsions.'],
        ['Batterie externe 20 000 mAh charge rapide', 'batteries-externes', 'Anker', 15500, null, 0, 'batterie', true, null, 'Recharge un téléphone 4 à 5 fois. Deux ports de sortie.'],
        ['Perche à selfie avec trépied', 'supports-et-perches', null, 8500, null, 25, 'perche', false, null, 'Télécommande Bluetooth, se transforme en trépied pour les vidéos.'],
        // Audio
        ['Casque sans fil à réduction de bruit', 'casques', 'Soundcore', 39900, 49900, 14, 'casque-anc', true, null, 'Jusqu\'à 40 h d\'autonomie, réduction active du bruit.'],
        ['Écouteurs true wireless', 'ecouteurs', 'Xiaomi', 19900, null, 40, 'ecouteurs', true, null, 'Légers, boîtier de charge, commandes tactiles.'],
        ['Enceinte Bluetooth étanche', 'enceintes', 'JBL', 45000, null, 18, 'enceinte', false, null, 'Son puissant, résiste à l\'eau, 12 h d\'écoute.'],
        // Montres et objets connectés
        ['Montre connectée sport', 'montres-connectees', 'Huawei', 64900, null, 22, 'montre', true, null, 'GPS intégré, suivi du sommeil et des notifications.'],
        ['Montre GPS pour enfant', 'montres-connectees', null, 27500, null, 0, 'montre-kids', false, 'soon', 'Appels vers les numéros autorisés et position en temps réel.'],
        ['Bracelet d\'activité cardio', 'bracelets', 'Xiaomi', 17500, 21000, 30, 'bracelet', false, null, 'Pas, rythme cardiaque et sommeil, 14 jours d\'autonomie.'],
        ['Traceur GPS pour clés et sacs', 'traceurs-gps', null, 9500, null, 35, 'traceur', false, null, 'Retrouvez vos objets depuis votre téléphone.'],
        // Informatique et gaming
        ['Manette sans fil pour PC et console', 'manettes', '8BitDo', 24500, 29900, 8, 'manette', true, null, 'Bluetooth ou câble, vibrations, batterie rechargeable.'],
        ['Clavier mécanique rétroéclairé 75 %', 'claviers-et-souris', 'Keychron', 32000, null, 0, 'clavier', false, 'soon', 'Compact, sans fil, compatible Windows et macOS.'],
        ['Souris sans fil silencieuse', 'claviers-et-souris', 'Logitech', 9000, null, 45, 'souris', false, null, 'Clics silencieux, pile qui dure plus d\'un an.'],
        ['Clé USB 64 Go métal', 'stockage-et-cles-usb', 'SanDisk', 6500, null, 70, 'cle-usb', false, null, 'Petite, solide, transferts rapides en USB 3.'],
        // Maison et cuisine
        ['Mini ventilateur USB rechargeable', 'maison-et-cuisine', null, 7500, 9900, 30, 'ventilateur', true, null, 'Trois vitesses, se pose ou se tient à la main.'],
        ['Mini blender portable', 'gadgets-de-cuisine', null, 14500, null, 16, 'blender', false, null, 'Smoothies et jus en 30 secondes, se recharge en USB.'],
        ['Set d\'ustensiles de cuisine en silicone', 'gadgets-de-cuisine', null, 11000, 13500, 0, 'cuisine', false, null, '12 pièces qui ne rayent pas les poêles.'],
        ['Boîtes de rangement empilables (lot de 6)', 'rangement', null, 9800, null, 24, 'rangement', false, null, 'Hermétiques, pour la cuisine ou les placards.'],
        ['Lampe LED de bureau pliable', 'lampes-et-eclairage-led', null, 12500, null, 0, 'lampe', false, 'soon', 'Trois températures de lumière, port USB pour charger le téléphone.'],
        ['Lampe solaire d\'extérieur', 'lampes-et-eclairage-led', null, 8000, null, 28, 'solaire', false, null, 'S\'allume toute seule à la nuit tombée, sans fil ni facture.'],
        // Beauté et bien-être
        ['Pistolet de massage musculaire', 'soin-et-massage', null, 29000, 35000, 9, 'massage', true, null, 'Six têtes, quatre vitesses, idéal après le sport.'],
        ['Sèche-cheveux compact ionique', 'coiffure', null, 16500, null, 12, 'seche-cheveux', false, null, 'Sèche vite sans abîmer, pliable pour le voyage.'],
        ['Miroir lumineux de maquillage', 'miroirs-et-accessoires', null, 13000, null, 0, 'miroir', false, null, 'Éclairage LED réglable, grossissement x10.'],
        // Auto et moto
        ['Support téléphone voiture magnétique', 'supports-voiture', null, 6500, null, 15, 'support-voiture', false, null, 'Se fixe sur la grille d\'aération, tient même sur les pavés.'],
        ['Chargeur allume-cigare double USB', 'chargeurs-voiture', null, 5000, null, 50, 'chargeur-voiture', false, null, 'Charge deux téléphones en même temps, rapide.'],
        // Sport et plein air
        ['Gourde isotherme 750 ml', 'gourdes-et-sport', null, 8500, null, 40, 'gourde', false, null, 'Garde l\'eau fraîche 24 h, sans BPA.'],
        ['Lampe frontale rechargeable', 'camping', null, 7000, null, 20, 'camping', false, null, 'Faisceau puissant, recharge USB, tient bien sur la tête.'],
        ['Antivol vélo à code', 'velo-et-trottinette', null, 6000, null, 18, 'cadenas', false, null, 'Câble renforcé de 1,2 m, code à 4 chiffres.'],
        // Jeux, cadeaux et fêtes
        ['Puzzle 3D en bois', 'jouets', null, 9000, null, 14, 'jouet', false, null, 'À monter en famille, à partir de 8 ans.'],
        ['Coffret cadeau gadgets surprise', 'idees-cadeaux', 'buyhere', 15000, 18000, 10, 'cadeau', true, null, 'Trois gadgets utiles choisis pour vous, emballage cadeau inclus.'],
        ['Kit décoration d\'anniversaire', 'decoration-de-fete', null, 7500, null, 22, 'fete', false, null, 'Ballons, guirlande et bannière « Joyeux anniversaire ».'],
        // Bureau et école
        ['Trousse multicompartiment', 'sacs-et-trousses', null, 4500, null, 35, 'sac', false, null, 'Trois compartiments, tient tout le matériel de la semaine.'],
        ['Set de stylos et règles', 'papeterie', null, 3500, null, 50, 'papeterie', false, null, 'Stylos gel, surligneurs et règle de 30 cm.'],
        ['Mug isotherme de bureau', 'organisation-du-bureau', null, 6500, null, 26, 'mug', false, null, 'Garde le café chaud, couvercle anti-fuite.'],
    ];

    public function run()
    {
        $this->call(CategorySeeder::class);

        $categories = Category::all()->keyBy('slug');

        foreach (self::PRODUCTS as $i => [$name, $subSlug, $vendor, $price, $compare, $qty, $image, $featured, $state, $intro]) {
            $sub = $categories->get($subSlug);

            $product = Product::updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'name' => $name,
                    'description' => '<p>' . e($intro) . '</p><ul><li>Produit neuf, livré dans sa boîte</li><li>Paiement à la livraison</li></ul>',
                    'vendor' => $vendor,
                    'price' => $price,
                    'compare_at_price' => $compare,
                    'quantity' => $qty,
                    'is_featured' => $featured,
                    'is_active' => true,
                    'is_coming_soon' => $state === 'soon',
                    'sku' => 'BH-' . str_pad((string) ($i + 1), 4, '0', STR_PAD_LEFT),
                    'image' => 'images/products/demo/' . $image . '.svg',
                ]
            );

            // Catégorie principale (la sous-catégorie) + sa catégorie parente
            if ($sub) {
                $links = [$sub->id => ['is_main' => true, 'position' => 0]];
                if ($sub->parent_id) {
                    $links[$sub->parent_id] = ['is_main' => false, 'position' => 1];
                }
                $product->categories()->sync($links);
            }
        }
    }
}
