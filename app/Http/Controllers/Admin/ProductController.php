<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();

        if ($request->has('featured') && $request->featured == 1) {
            $query->where('is_featured', true);
        }

        $products = $query->latest()->paginate(10);
        //dd($products);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        return view('admin.products.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'required|string',
            'price'       => 'required|numeric|min:0',
            'quantity'    => 'required|integer|min:0',
            'image'       => 'nullable|mimes:jpg,jpeg,png,webp,gif|max:2048',
            'is_featured' => 'nullable|boolean',
            'is_active'   => 'nullable|boolean',
            'is_coming_soon' => 'nullable|boolean',
            // Rayon, marque et prix barré (boutique buyhere)
            'type'        => 'nullable|string|in:' . implode(',', array_keys(config('shop.product_types', []))),
            'vendor'      => 'nullable|string|max:120',
            'compare_at_price' => 'nullable|numeric|min:0',
        ]);

        $validated['slug'] = Str::slug($validated['name']);

        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_active'] = $request->boolean('is_active');
        $validated['is_coming_soon'] = $request->boolean('is_coming_soon');
        if ($request->hasFile('image')) {

            $imageName = time() . '_' . Str::random(10) . '.' .
                $request->file('image')->getClientOriginalExtension();

            $request->file('image')->move(
                public_path('images/products'),
                $imageName
            );

            $validated['image'] = 'images/products/' . $imageName;
        }

        Product::create($validated);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produit créé avec succès.');
    }

    public function show(Product $product)
    {
        return view('admin.products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        return view('admin.products.edit', compact('product'));
    }


    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'required|string',
            'price'       => 'required|numeric|min:0',
            'quantity'    => 'required|integer|min:0',
            'image'       => 'nullable|mimes:jpg,jpeg,png,webp,gif|max:2048',
            'is_featured' => 'nullable|boolean',
            'is_active'   => 'nullable|boolean',
            'is_coming_soon' => 'nullable|boolean',
            // Rayon, marque et prix barré (boutique buyhere)
            'type'        => 'nullable|string|in:' . implode(',', array_keys(config('shop.product_types', []))),
            'vendor'      => 'nullable|string|max:120',
            'compare_at_price' => 'nullable|numeric|min:0',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_active'] = $request->boolean('is_active');
        $validated['is_coming_soon'] = $request->boolean('is_coming_soon');

        if ($request->hasFile('image')) {

            // Supprimer l'ancienne image
            if ($product->image && file_exists(public_path($product->image))) {
                unlink(public_path($product->image));
            }

            // Générer un nom unique
            $imageName = time() . '_' . Str::random(10) . '.' .
                $request->file('image')->getClientOriginalExtension();

            // Déplacer l'image
            $request->file('image')->move(
                public_path('images/products'),
                $imageName
            );

            // Sauvegarder le chemin
            $validated['image'] = 'images/products/' . $imageName;
        }

        $product->update($validated);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produit mis à jour avec succès.');
    }

    public function destroy(Product $product)
    {
        // Supprimer l'image associée
        if ($product->image) {
            \Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Produit supprimé avec succès.');
    }

    public function toggleFeatured(Product $product)
    {
        $product->update([
            'is_featured' => !$product->is_featured
        ]);

        return back()->with('success', 'Statut "produit phare" modifié.');
    }
}
