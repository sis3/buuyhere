<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Sparkling Water Makers',
                'slug' => 'sparkling-water-makers',
                'description' => 'Premium sparkling water makers for home and office use',
                'position' => 1,
                'is_featured' => true,
                'children' => [
                    [
                        'name' => 'Sodafill SWIFT',
                        'slug' => 'swift-series',
                        'description' => 'Lightweight and portable sparkling water makers',
                        'position' => 1,
                    ],
                    [
                        'name' => 'Sodafill PINNACLE',
                        'slug' => 'pinnacle-series',
                        'description' => 'Premium sparkling water makers with advanced features',
                        'position' => 2,
                    ],
                ],
            ],
            [
                'name' => 'CO₂ Cylinders',
                'slug' => 'co2-cylinders',
                'description' => 'Refillable CO₂ cylinders for your sparkling water maker',
                'position' => 2,
                'is_featured' => true,
            ],
            [
                'name' => 'Accessories',
                'slug' => 'accessories',
                'description' => 'Accessories and spare parts for your sparkling water maker',
                'position' => 3,
                'children' => [
                    [
                        'name' => 'Bottles',
                        'slug' => 'bottles',
                        'description' => 'Reusable carbonating bottles',
                        'position' => 1,
                    ],
                    [
                        'name' => 'Caps & Lids',
                        'slug' => 'caps-lids',
                        'description' => 'Replacement caps and lids',
                        'position' => 2,
                    ],
                    [
                        'name' => 'Cleaning Kits',
                        'slug' => 'cleaning-kits',
                        'description' => 'Cleaning and maintenance kits',
                        'position' => 3,
                    ],
                ],
            ],
            [
                'name' => 'Syrups & Flavors',
                'slug' => 'syrups-flavors',
                'description' => 'Natural syrups and flavorings for your sparkling water',
                'position' => 4,
                'is_featured' => true,
            ],
            [
                'name' => 'Bundles',
                'slug' => 'bundles',
                'description' => 'Special bundles and packages',
                'position' => 5,
                'is_featured' => true,
            ],
        ];

        foreach ($categories as $categoryData) {
            $children = $categoryData['children'] ?? null;
            unset($categoryData['children']);

            $category = Category::create($categoryData);

            if ($children) {
                foreach ($children as $childData) {
                    $childData['parent_id'] = $category->id;
                    Category::create($childData);
                }
            }
        }
    }
}
