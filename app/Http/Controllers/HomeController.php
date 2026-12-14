<?php
// app/Http/Controllers/HomeController.php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\ImageProduct;
use App\Models\Article;

class HomeController extends Controller
{

    public function search(Request $request)
{
    $query = $request->q;
    $minPrice = $request->min_price;
    $maxPrice = $request->max_price;
    $type = $request->type; // catégorie ou type produit

    $products = Product::query()
        ->where('is_active', true)
        ->where('quantity', '>', 0)

        // 🔎 Recherche texte
        ->when($query, function ($q) use ($query) {
            $q->where(function ($sub) use ($query) {
                $sub->where('name', 'like', "%$query%")
                    ->orWhere('slug', 'like', "%$query%")
                    ->orWhere('description', 'like', "%$query%")
                    ->orWhere('price', 'like', "%$query%");
            });
        })

        // 💰 Prix min
        ->when($minPrice, function ($q) use ($minPrice) {
            $q->where('price', '>=', $minPrice);
        })

        // 💰 Prix max
        ->when($maxPrice, function ($q) use ($maxPrice) {
            $q->where('price', '<=', $maxPrice);
        })

        // 🏷️ Type / catégorie
        ->when($type, function ($q) use ($type) {
            $q->where('type', 'like', "%$type%");
        })

        ->latest()
        ->paginate(12)
        ->appends($request->all());

    return view('client.search.index', [
        'products' => $products,
        'query' => $query
    ]);
}


    public function index()
    {
        // Les 5 derniers produits pour le slider
        $sliderProducts = Product::where('is_active', true)
            ->where('quantity', '>', 0)
            ->latest()
            ->take(5)
            ->get();

        // Produits en vedette
        $featuredProducts = Product::where('is_featured', true)
            ->where('is_active', true)
            ->where('quantity', '>', 0)
            ->latest()
            ->take(8)
            ->get();

        // Produits récents pour les sections
        $recentProducts = Product::where('is_active', true)
            ->where('quantity', '>', 0)
            ->latest()
            ->take(12)
            ->get();

        $latestArticles = Article::where('published', true)
            ->latest()
            ->take(3)
            ->get();
        // Organiser les produits en sections
        $sections = [
            'pinnacle' => $recentProducts->filter(function($product) {
                return stripos($product->name, 'pinnacle') !== false;
            })->take(4),

            'swift' => $recentProducts->filter(function($product) {
                return stripos($product->name, 'swift') !== false;
            })->take(4),

            'accessories' => $recentProducts->filter(function($product) {
                return stripos($product->name, 'cylindre') !== false ||
                       stripos($product->name, 'accessoire') !== false ||
                       stripos($product->name, 'cylinder') !== false ||
                       stripos($product->name, 'accessory') !== false;
            })->take(4),

            'syrups' => $recentProducts->filter(function($product) {
                return stripos($product->name, 'sirop') !== false ||
                       stripos($product->name, 'shott') !== false ||
                       stripos($product->name, 'syrup') !== false;
            })->take(4),
        ];

        return view('client.home.index', compact(
            'sliderProducts',
            'featuredProducts',
            'sections',
            'latestArticles',
            'recentProducts',
        ));
    }

    /* public function chopProduit(Request $request)
{
    $products = Product::where('is_active', true)
        ->where('quantity', '>', 0)
        ->latest();

    // Appliquer les filtres si nécessaire
    if ($request->filled('type')) {
        $products->where('type', $request->type);
    }

    if ($request->filled('min_price')) {
        $products->where('price', '>=', $request->min_price);
    }

    if ($request->filled('max_price')) {
        $products->where('price', '<=', $request->max_price);
    }

    if ($request->filled('featured')) {
        $products->where('is_featured', true);
    }

    // ✅ Utiliser paginate() au lieu de get()
    $products = $products->paginate(12); // 12 produits par page

    return view('client.shops.shop_produit', compact('products'));
} */
public function chopProduit(Request $request)
{
    $query = Product::where('is_active', true)
        ->where('quantity', '>', 0);

    // ✅ RECHERCHE PAR MOTS-CLÉS
    if ($request->filled('search')) {
        $searchTerm = $request->search;
        $query->where(function($q) use ($searchTerm) {
            $q->where('name', 'LIKE', "%{$searchTerm}%")
              ->orWhere('description', 'LIKE', "%{$searchTerm}%")
              ->orWhere('slug', 'LIKE', "%$searchTerm%")
              ->orWhere('price', 'LIKE', "%{$searchTerm}%");




        });
    }

    // Filtres existants
    if ($request->filled('type')) {
        $query->where('type', $request->type);
    }

    if ($request->filled('min_price')) {
        $query->where('price', '>=', $request->min_price);
    }

    if ($request->filled('max_price')) {
        $query->where('price', '<=', $request->max_price);
    }

    if ($request->filled('featured')) {
        $query->where('is_featured', true);
    }

    // Tri
    if ($request->filled('sort')) {
        switch($request->sort) {
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'name_asc':
                $query->orderBy('name', 'asc');
                break;
            case 'name_desc':
                $query->orderBy('name', 'desc');
                break;
            default:
                $query->latest();
        }
    } else {
        $query->latest();
    }

    $products = $query->paginate(100)->withQueryString();

    return view('client.shops.shop_produit', compact('products'));
}

    public function show(Product $product)
{
    // Vérifier si le produit est actif
    if (!$product->is_active) {
        abort(404);
    }

    // Charger les relations si elles existent
    try {
        if (class_exists(ImageProduct::class) && method_exists($product, 'imageProducts')) {
            $product->load(['imageProducts']);
        }

        if (class_exists(Category::class) && method_exists($product, 'categories')) {
            $product->load(['categories']);
        }
    } catch (\Exception $e) {
        // Ignorer les erreurs de chargement des relations
    }

    // Préparer les données supplémentaires
    $productData = [
        'short_description' => $product->short_description ?? $this->generateShortDescription($product->description),
        'meta_description' => $product->meta_description ?? $this->generateShortDescription($product->description),
        'current_price' => $product->price,
        'original_price' => $product->compare_at_price ?? $product->price,
        'discount_percentage' => $product->discount_percentage,
        'stock_quantity' => $product->quantity,
        'images' => $product->all_images,
        'average_rating' => $product->average_rating ?? 0,
        'reviews_count' => $product->reviews_count ?? 0,
        'specifications' => $product->getSpecificationsArray(),
    ];

    // Ajouter les données de catégories si disponibles
    if (class_exists(Category::class) && method_exists($product, 'mainCategory')) {
        $productData['main_category'] = $product->mainCategory();
        $productData['categories'] = $product->categories;
    }

    // Produits similaires
    $relatedProducts = $this->getRelatedProducts($product);

    return view('client.home.product.show', [
        'product' => $product, // Passer l'objet Product directement
        'productData' => (object)$productData, // Les données supplémentaires
        'relatedProducts' => $relatedProducts,
    ]);
}

    /**
     * Génère une description courte
     */
    private function generateShortDescription($description, $length = 150)
    {
        if (empty($description)) {
            return '';
        }

        $cleanDescription = strip_tags($description);
        if (strlen($cleanDescription) <= $length) {
            return $cleanDescription;
        }

        return substr($cleanDescription, 0, $length) . '...';
    }

    /**
     * Récupère les produits similaires
     */
    private function getRelatedProducts(Product $product)
    {
        $query = Product::query()
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->where('quantity', '>', 0);

        // Utiliser la catégorie principale si disponible
        if (class_exists(Category::class) && method_exists($product, 'mainCategory')) {
            $mainCategory = $product->mainCategory();
            if ($mainCategory) {
                $query->whereHas('categories', function ($q) use ($mainCategory) {
                    $q->where('categories.id', $mainCategory->id);
                });
            } else {
                // Fallback sur le type et vendor
                $query->when($product->type, function($q) use ($product) {
                    return $q->where('type', $product->type);
                })
                ->when($product->vendor, function($q) use ($product) {
                    return $q->where('vendor', $product->vendor);
                });
            }
        } else {
            // Si pas de catégories, utiliser type et vendor
            $query->when($product->type, function($q) use ($product) {
                return $q->where('type', $product->type);
            })
            ->when($product->vendor, function($q) use ($product) {
                return $q->where('vendor', $product->vendor);
            });
        }

        return $query->inRandomOrder()
            ->take(4)
            ->get()
            ->map(function($related) {
                return (object)[
                    'id' => $related->id,
                    'name' => $related->name,
                    'slug' => $related->slug,
                    'price' => $related->price,
                    'original_price' => $related->compare_at_price ?? $related->price,
                    'image' => $related->image,
                    'type' => $related->type,
                    'has_discount' => $related->has_discount,
                ];
            });
    }

    public function about()
    {
        return view('client.apropos.index');
    }

    public function contact()
    {
        return view('client.contact.index');
    }

    public function refill()
    {
        $refillProducts = Product::where('is_active', true)
            ->where(function($query) {
                $query->where('name', 'like', '%cylindre%')
                      ->orWhere('name', 'like', '%refill%')
                      ->orWhere('name', 'like', '%recharge%');
            })
            ->get();

        return view('client.home.refill', compact('refillProducts'));
    }




}
