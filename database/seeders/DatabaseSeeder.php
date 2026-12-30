<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * php artisan db:seed
 *
 * Remplit une installation neuve de buyhere :
 *  - toujours : rôles + compte administrateur (ADMIN_EMAIL / ADMIN_PASSWORD du .env),
 *    catégories et sous-catégories, pages légales ;
 *  - démo, seulement hors production ou avec SEED_DEMO=true dans le .env :
 *    produits, points de vente, clients, commandes, alertes, articles.
 *
 * Chaque seeder peut être relancé sans créer de doublon.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            CategorySeeder::class,
            LegalPagesSeeder::class,
        ]);

        if (! app()->environment('production') || env('SEED_DEMO', false)) {
            $this->call([ProductSeeder::class, ShopSeeder::class, DemoSeeder::class]);
        } else {
            $this->command?->warn('Production : données de démo ignorées (SEED_DEMO=true pour les ajouter).');
        }
    }
}
