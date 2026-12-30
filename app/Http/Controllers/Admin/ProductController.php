<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\ImageProduct;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public const STOCK_FILTERS = [
        'available' => 'Disponibles',
        'low' => 'Stock faible (5 ou moins)',
        'out' => 'Épuisés',
        'soon' => 'Arrive bientôt',
        'inactive' => 'Masqués',
    ];

    public function index(Request $request)
    {
        $query = Product::query()->with('categories')->withCount('pendingStockAlerts');

        if ($request->boolean('featured')) {
            $query->where('is_featured', true);
        }
        if ($request->filled('search')) {
            $query->search(trim($request->input('search')));
        }
        if ($request->filled('category')) {
            $category = Category::find($request->integer('category'));
            if ($category) {
                $query->inCategories($category->selfAndDescendantIds());
            }
        }
        if ($request->input('category') === 'none') {
            $query->doesntHave('categories');
        }
        match ($request->input('stock')) {
            'available' => $query->available(),
            'low' => $query->where('is_coming_soon', false)->whereBetween('quantity', [1, 5]),
            'out' => $query->where('is_coming_soon', false)->where('quantity', '<=', 0),
            'soon' => $query->where('is_coming_soon', true),
            'inactive' => $query->where('is_active', false),
            default => null,
        };

        $products = $query->latest()->paginate(20)->withQueryString();

        return view('admin.products.index', [
            'products' => $products,
            'categoryOptions' => Category::flatOptions(),
            'stockFilters' => self::STOCK_FILTERS,
        ]);
    }

    public function create()
    {
        return view('admin.products.form', [
            'product' => new Product(['is_active' => true, 'quantity' => 0]),
            'categoryOptions' => Category::flatOptions(),
            'selectedCategories' => collect(old('categories', [])),
            'mainCategory' => old('main_category'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = $this->uniqueSlug($data['name']);
        $data['image'] = $this->storeUpload($request->file('image'));

        $product = DB::transaction(function () use ($data, $request) {
            $product = Product::create($data);
            $this->syncCategories($product, $request);
            $this->storeGallery($product, $request);

            return $product;
        });

        return redirect()
            ->route('admin.products.edit', $product)
            ->with('success', "Produit « {$product->name} » créé.");
    }

    public function show(Product $product)
    {
        return redirect()->route('admin.products.edit', $product);
    }

    public function edit(Product $product)
    {
        $product->load(['categories', 'imageProducts'])->loadCount('pendingStockAlerts');

        return view('admin.products.form', [
            'product' => $product,
            'categoryOptions' => Category::flatOptions(),
            'selectedCategories' => collect(old('categories', $product->categories->pluck('id')->all())),
            'mainCategory' => old('main_category', optional($product->categories->first(fn ($c) => $c->pivot->is_main))->id),
        ]);
    }

    public function update(Request $request, Product $product)
    {
        $data = $this->validated($request, $product);
        if ($data['name'] !== $product->name) {
            $data['slug'] = $this->uniqueSlug($data['name'], $product->id);
        }

        if ($request->hasFile('image')) {
            $this->deleteFile($product->image);
            $data['image'] = $this->storeUpload($request->file('image'));
        }

        DB::transaction(function () use ($product, $data, $request) {
            // Le changement de stock déclenche les alertes (voir ProductObserver)
            $product->update($data);
            $this->syncCategories($product, $request);
            $this->storeGallery($product, $request);

            foreach ((array) $request->input('remove_images', []) as $imageId) {
                $image = $product->imageProducts()->find($imageId);
                if ($image) {
                    $this->deleteFile($image->url);
                    $image->delete();
                }
            }
        });

        return redirect()
            ->route('admin.products.edit', $product)
            ->with('success', "Produit « {$product->name} » enregistré.");
    }

    public function destroy(Product $product)
    {
        $this->deleteFile($product->image);
        foreach ($product->imageProducts as $image) {
            $this->deleteFile($image->url);
        }
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Produit supprimé.');
    }

    public function toggleFeatured(Product $product)
    {
        $product->update(['is_featured' => ! $product->is_featured]);

        return back()->with('success', $product->is_featured ? "« {$product->name} » est en coup de cœur." : "« {$product->name} » n'est plus en coup de cœur.");
    }

    /* ---------------------------------------------------------------- */

    private function validated(Request $request, ?Product $product = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'compare_at_price' => ['nullable', 'numeric', 'min:0', 'gt:price'],
            'quantity' => ['required', 'integer', 'min:0'],
            'sku' => ['nullable', 'string', 'max:80'],
            'vendor' => ['nullable', 'string', 'max:120'],
            'image' => [$product ? 'nullable' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'gallery.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'categories' => ['nullable', 'array'],
            'categories.*' => ['integer', Rule::exists('categories', 'id')],
            'main_category' => ['nullable', 'integer'],
        ], [
            'compare_at_price.gt' => 'Le prix barré doit être plus élevé que le prix de vente.',
            'description.required' => 'Ajoutez une description : elle aide les clients à choisir.',
        ]);

        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');
        $data['is_coming_soon'] = $request->boolean('is_coming_soon');
        $data['compare_at_price'] = $data['compare_at_price'] ?? null;

        unset($data['image'], $data['gallery'], $data['categories'], $data['main_category']);

        return $data;
    }

    private function syncCategories(Product $product, Request $request): void
    {
        $ids = collect($request->input('categories', []))->map(fn ($id) => (int) $id)->unique()->values();
        $main = (int) $request->input('main_category');
        if (! $ids->contains($main)) {
            $main = $ids->first();
        }

        $product->categories()->sync(
            $ids->mapWithKeys(fn ($id, $i) => [$id => ['is_main' => $id === $main, 'position' => $i]])->all()
        );
    }

    private function storeGallery(Product $product, Request $request): void
    {
        $position = (int) $product->imageProducts()->max('position');
        foreach ((array) $request->file('gallery', []) as $file) {
            if ($path = $this->storeUpload($file)) {
                $product->imageProducts()->create(['url' => $path, 'position' => ++$position, 'alt_text' => $product->name]);
            }
        }
    }

    private function storeUpload($file): ?string
    {
        if (! $file) {
            return null;
        }
        $name = time() . '_' . Str::random(10) . '.' . strtolower($file->getClientOriginalExtension());
        $file->move(public_path('images/products'), $name);

        return 'images/products/' . $name;
    }

    private function deleteFile(?string $path): void
    {
        if ($path && str_starts_with($path, 'images/products/') && ! str_contains($path, '/demo/') && is_file(public_path($path))) {
            @unlink(public_path($path));
        }
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'produit';
        $slug = $base;
        $i = 2;
        while (Product::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }
}
