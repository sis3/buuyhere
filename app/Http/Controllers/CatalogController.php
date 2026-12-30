<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

/**
 * Boutique : tous les produits, ou ceux d'une catégorie (sous-catégories comprises).
 * Les produits épuisés et « arrive bientôt » restent visibles pour qu'on puisse demander une alerte.
 */
class CatalogController extends Controller
{
    public function index(Request $request)
    {
        // Ancien lien de rayon (?type=...) : on garde la recherche simple
        return $this->render($request, null);
    }

    public function category(Request $request, Category $category)
    {
        abort_unless($category->is_active, 404);

        return $this->render($request, $category);
    }

    private function render(Request $request, ?Category $category)
    {
        $query = Product::query()->where('is_active', true)->with('categories');

        if ($category) {
            $query->inCategories($category->selfAndDescendantIds());
        }

        if ($request->filled('search')) {
            $query->search(trim((string) $request->input('search')));
        }
        if ($request->filled('min_price')) {
            $query->where('price', '>=', (float) $request->input('min_price'));
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', (float) $request->input('max_price'));
        }
        if ($request->boolean('featured')) {
            $query->where('is_featured', true);
        }
        if ($request->boolean('promo')) {
            $query->withDiscount();
        }
        if ($request->boolean('dispo')) {
            $query->where('is_coming_soon', false)->where('quantity', '>', 0);
        }

        // Produits disponibles d'abord, puis le tri choisi
        $query->orderByRaw('CASE WHEN is_coming_soon = 0 AND quantity > 0 THEN 0 ELSE 1 END');
        match ($request->input('sort')) {
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'name_asc' => $query->orderBy('name'),
            default => $query->latest(),
        };

        $products = $query->paginate(24)->withQueryString();

        $tree = Category::navigationTree();
        $current = $category ? $this->findInTree($tree, $category->id) : null;
        $parentNode = $category && $category->parent_id ? $this->findInTree($tree, $category->parent_id) : null;

        return view('client.shops.shop_produit', [
            'products' => $products,
            'category' => $category,
            'categoryNode' => $current,
            'parentNode' => $parentNode,
            'ancestors' => $category ? $category->ancestors() : collect(),
            'tree' => $tree,
        ]);
    }

    private function findInTree($nodes, int $id)
    {
        foreach ($nodes as $node) {
            if ($node->id === $id) {
                return $node;
            }
            if ($found = $this->findInTree($node->children, $id)) {
                return $found;
            }
        }

        return null;
    }
}
