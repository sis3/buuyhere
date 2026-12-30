<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Catégories de départ buyhere (gadgets en tout genre).
 * Tout se modifie ensuite depuis Admin > Catégories : noms, ordre, icônes, sous-catégories.
 */
class CategorySeeder extends Seeder
{
    public const TREE = [
        ['Téléphonie', 'fa-mobile-screen-button', true, ['Smartphones et tablettes', 'Coques et protections', 'Chargeurs et câbles', 'Batteries externes', 'Supports et perches']],
        ['Audio', 'fa-headphones', true, ['Écouteurs', 'Casques', 'Enceintes']],
        ['Montres et objets connectés', 'fa-clock', true, ['Montres connectées', 'Bracelets', 'Traceurs GPS']],
        ['Informatique et gaming', 'fa-gamepad', true, ['Claviers et souris', 'Manettes', 'Stockage et clés USB', 'Accessoires PC']],
        ['Maison et cuisine', 'fa-house', true, ['Gadgets de cuisine', 'Rangement', 'Lampes et éclairage LED', 'Maison connectée']],
        ['Beauté et bien-être', 'fa-spa', false, ['Soin et massage', 'Coiffure', 'Miroirs et accessoires']],
        ['Auto et moto', 'fa-car', false, ['Supports voiture', 'Chargeurs voiture', 'Accessoires intérieur']],
        ['Sport et plein air', 'fa-person-running', false, ['Gourdes et sport', 'Camping', 'Vélo et trottinette']],
        ['Jeux, cadeaux et fêtes', 'fa-gift', true, ['Jouets', 'Idées cadeaux', 'Décoration de fête']],
        ['Bureau et école', 'fa-pen-ruler', false, ['Papeterie', 'Organisation du bureau', 'Sacs et trousses']],
    ];

    public function run(): void
    {
        foreach (self::TREE as $position => [$name, $icon, $featured, $children]) {
            $parent = Category::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'icon' => $icon, 'position' => $position + 1, 'is_active' => true, 'is_featured' => $featured, 'parent_id' => null]
            );

            foreach ($children as $i => $childName) {
                Category::updateOrCreate(
                    ['slug' => Str::slug($childName)],
                    ['name' => $childName, 'parent_id' => $parent->id, 'position' => $i + 1, 'is_active' => true]
                );
            }
        }
    }
}
