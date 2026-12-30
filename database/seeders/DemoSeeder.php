<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\StockAlert;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Données de démonstration : clients, commandes sur les 2 derniers mois,
 * alertes de disponibilité et articles de blog.
 *
 * À ne pas lancer sur la boutique en production (fausses commandes et faux clients).
 * Mot de passe de tous les clients de démo : « password ».
 */
class DemoSeeder extends Seeder
{
    private const CUSTOMERS = [
        ['Koffi Kouassi', 'koffi.kouassi@example.com', '07 89 46 17 30', 'Cocody Angré, 8e tranche', 'Abidjan'],
        ['Aminata Traoré', 'aminata.traore@example.com', '+223 70 12 34 56', 'Hamdallaye ACI 2000', 'Bamako'],
        ['Awa Diallo', 'awa.diallo@example.com', '05 44 21 09 87', 'Marcory Zone 4', 'Abidjan'],
        ['Moussa Keïta', 'moussa.keita@example.com', '+223 76 54 32 10', 'Badalabougou', 'Bamako'],
        ['Fatou Coulibaly', 'fatou.coulibaly@example.com', '01 02 03 04 05', 'Yopougon Selmer', 'Abidjan'],
        ['Yao Konan', 'yao.konan@example.com', '07 07 12 12 34', 'Plateau, avenue Chardy', 'Abidjan'],
        ['Inès Bamba', 'ines.bamba@example.com', '05 05 66 77 88', 'Riviera 3', 'Abidjan'],
        ['Seydou Sangaré', 'seydou.sangare@example.com', '+223 66 11 22 33', 'Kalaban Coura', 'Bamako'],
    ];

    public function run(): void
    {
        if (Product::count() === 0) {
            $this->call(ProductSeeder::class);
        }

        $customers = $this->customers();
        $this->orders($customers);
        $this->stockAlerts($customers);
        $this->articles();
    }

    private function customers()
    {
        return collect(self::CUSTOMERS)->map(fn ($c) => Customer::firstOrCreate(
            ['email' => $c[1]],
            ['name' => $c[0], 'phone' => $c[2], 'address' => $c[3], 'city' => $c[4], 'country' => $c[4] === 'Bamako' ? 'Mali' : "Côte d'Ivoire", 'password' => Hash::make('password')]
        ));
    }

    private function orders($customers): void
    {
        if (Order::where('customer_email', 'like', '%@example.com')->exists()) {
            return; // déjà créées : on ne double pas les commandes à chaque lancement
        }

        $products = Product::where('is_active', true)->where('quantity', '>', 0)->where('is_coming_soon', false)->get();
        if ($products->isEmpty()) {
            return;
        }

        $statuses = ['pending', 'pending', 'pending', 'processing', 'processing', 'completed', 'completed', 'completed', 'completed', 'completed', 'completed', 'cancelled'];
        mt_srand(2026); // mêmes commandes à chaque installation

        for ($i = 0; $i < 18; $i++) {
            $guest = $i % 4 === 3; // une commande sur quatre sans compte
            $customer = $customers[$i % $customers->count()];
            $lines = $products->shuffle(mt_rand())->take(mt_rand(1, 3));
            $subtotal = 0;
            $items = [];
            foreach ($lines as $product) {
                $qty = mt_rand(1, 2);
                $subtotal += $product->price * $qty;
                $items[] = [$product, $qty];
            }

            $status = $statuses[$i % count($statuses)];
            $createdAt = now()->subDays(max(0, 58 - $i * 3 - mt_rand(0, 2)))->setTime(mt_rand(8, 20), mt_rand(0, 59));
            if ($status === 'pending') {
                $createdAt = now()->subHours(mt_rand(1, 30));
            }

            $order = Order::create([
                'customer_id' => $guest ? null : $customer->id,
                'customer_name' => $customer->name,
                'customer_email' => $customer->email,
                'customer_phone' => $customer->phone,
                'delivery_address' => $customer->address,
                'delivery_city' => $customer->city,
                'subtotal' => $subtotal,
                'shipping_cost' => 0,
                'tax_amount' => 0,
                'total_amount' => $subtotal,
                'status' => $status,
                'payment_method' => 'cod',
                'notes' => $i % 5 === 0 ? 'Appeler avant de passer, portail bleu.' : null,
            ]);
            $order->forceFill(['created_at' => $createdAt, 'updated_at' => $createdAt])->saveQuietly();

            foreach ($items as [$product, $qty]) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'quantity' => $qty,
                    'price' => $product->price,
                    'total' => $product->price * $qty,
                ]);
            }
        }
    }

    private function stockAlerts($customers): void
    {
        // Des clients attendent les produits épuisés ou « Arrive bientôt »
        $waiting = Product::where('is_active', true)
            ->where(fn ($q) => $q->where('quantity', '<=', 0)->orWhere('is_coming_soon', true))
            ->get();

        foreach ($waiting as $p => $product) {
            foreach ($customers->slice($p % 3, 2 + $p % 3) as $c => $customer) {
                $channel = ['email', 'whatsapp', 'both'][($p + $c) % 3];
                StockAlert::firstOrCreate(
                    ['product_id' => $product->id, 'email' => $channel === 'whatsapp' ? null : $customer->email, 'phone' => $channel === 'email' ? null : \App\Services\StockAlertService::normalizePhone($customer->phone)],
                    ['name' => Str::before($customer->name, ' '), 'channel' => $channel, 'status' => StockAlert::STATUS_PENDING, 'customer_id' => $customer->id, 'token' => Str::random(40)]
                );
            }
        }
    }

    private function articles(): void
    {
        $author = User::first();
        if (! $author) {
            return;
        }

        $articles = [
            ['10 idées cadeaux à moins de 15 000 FCFA', '<p>Pas besoin de se ruiner pour faire plaisir. Voici nos gadgets préférés pour un anniversaire, une fête ou un merci.</p><h2>Pour ceux qui aiment la tech</h2><p>Écouteurs sans fil, traceur GPS pour les clés, batterie externe : utiles tous les jours.</p><h2>Pour la maison</h2><p>Mini blender, lampe solaire, boîtes de rangement : le genre de cadeau qu\'on utilise vraiment.</p>'],
            ['Bien choisir sa batterie externe', '<p>10 000 ou 20 000 mAh ? Charge rapide ou non ? On vous explique en trois points.</p><ul><li>Comptez la capacité de votre téléphone et multipliez par le nombre de recharges voulues.</li><li>Vérifiez la puissance de sortie pour la charge rapide.</li><li>Préférez un modèle avec port USB-C.</li></ul>'],
            ['5 gadgets qui changent la vie en voiture', '<p>Support magnétique, chargeur double USB, organiseur de siège : nos indispensables pour la route.</p>'],
        ];

        foreach ($articles as [$title, $content]) {
            Article::firstOrCreate(['slug' => Str::slug($title)], ['title' => $title, 'content' => $content, 'published' => true, 'user_id' => $author->id]);
        }
    }
}
