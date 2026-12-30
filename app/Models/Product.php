<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;


class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'short_description',
        'meta_description',
        'price',
        'compare_at_price',
        'quantity',
        'image',
        'sku',
        'type',
        'vendor',
        'is_featured',
        'is_active',
        'is_coming_soon',
        'weight',
        'dimensions',
        'average_rating',
        'reviews_count',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'is_coming_soon' => 'boolean',
        'price' => 'decimal:2',
        'compare_at_price' => 'decimal:2',
        'quantity' => 'integer',
        'weight' => 'decimal:2',
        'average_rating' => 'decimal:1',
        'reviews_count' => 'integer',
    ];

    protected $appends = [
        'image_url',
        'formatted_price',
        'formatted_original_price',
        'has_discount',
        'discount_percentage',
        'stock_status',
        'stock_status_text',
    ];




    // ... [Le reste des attributs reste inchangé]

    // Ajouter cette relation
    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class)
            ->withPivot('is_main', 'position')
            ->withTimestamps()
            ->orderByPivot('position');
    }

    public function mainCategory()
    {
        return $this->belongsToMany(Category::class)
            ->wherePivot('is_main', true)
            ->withPivot('is_main', 'position')
            ->withTimestamps()
            ->first();
    }

    // Modifier la méthode getAllImagesAttribute pour inclure l'image principale
    public function getAllImagesAttribute()
    {
        $images = collect();

        // Ajouter l'image principale (depuis le champ image de products)
        if ($this->image) {
            $images->push((object)[
                'url' => $this->image,
                'full_url' => $this->image_url,
                'is_main' => true,
                'alt_text' => $this->name,
                'position' => 0,
            ]);
        }

        // Ajouter les images supplémentaires (depuis image_products)
        foreach ($this->imageProducts as $imageProduct) {
            $images->push((object)[
                'url' => $imageProduct->url,
                'full_url' => $imageProduct->full_url,
                'is_main' => $imageProduct->is_main,
                'alt_text' => $imageProduct->alt_text ?? $this->name,
                'position' => $imageProduct->position + 1, // +1 car l'image principale est à position 0
            ]);
        }

        // Trier par position
        return $images->sortBy('position')->values();
    }

    // Ajouter un accesseur pour la catégorie principale
    public function getMainCategoryAttribute()
    {
        return $this->mainCategory();
    }

    public function getCategoryBreadcrumbsAttribute()
    {
        $mainCategory = $this->mainCategory;
        if ($mainCategory) {
            return $mainCategory->getBreadcrumbs();
        }

        return [];
    }


    // Relation avec les images supplémentaires
    public function imageProducts(): HasMany
    {
        return $this->hasMany(ImageProduct::class)->orderBy('position');
    }

    // Accessors
    /**
     * URL publique de l'image principale.
     *
     * La colonne `image` contient des formats différents selon l'origine :
     *   - "images/products/xxx.png"      (upload admin, dossier public/)
     *   - "products/2.jpeg"              (ancien format : public/ ou storage lié)
     *   - "http://localhost/products/1.jpeg" (URL absolue enregistrée en local)
     * Cette méthode retrouve le fichier réel et retombe sur une image par défaut.
     */
    public function getImageUrlAttribute(): string
    {
        return static::resolveImageUrl($this->image);
    }

    public static function resolveImageUrl(?string $path): string
    {
        return \App\Support\Media::url($path, ['images/products/', 'products/', 'storage/products/']);
    }

    public function getFormattedPriceAttribute()
    {
        return \App\Support\Money::format($this->price);
    }

    public function getFormattedOriginalPriceAttribute()
    {
        return $this->compare_at_price ? \App\Support\Money::format($this->compare_at_price) : null;
    }

    public function getHasDiscountAttribute(): bool
    {
        return !empty($this->compare_at_price) && $this->compare_at_price > $this->price;
    }

    public function getDiscountPercentageAttribute(): float
    {
        if (!$this->has_discount) {
            return 0;
        }

        return round((($this->compare_at_price - $this->price) / $this->compare_at_price) * 100);
    }

    /**
     * Le produit peut-il être ajouté au panier ?
     * (actif, en stock et pas marqué « Arrive bientôt »)
     */
    public function getIsPurchasableAttribute(): bool
    {
        return $this->is_active && ! $this->is_coming_soon && $this->quantity > 0;
    }

    public function getStockStatusAttribute(): string
    {
        if ($this->is_coming_soon) {
            return 'coming_soon';
        }

        if ($this->quantity <= 0) {
            return 'out_of_stock';
        }

        if ($this->quantity <= 10) {
            return 'low_stock';
        }

        return 'in_stock';
    }

    public function getStockStatusTextAttribute(): string
    {
        return match($this->stock_status) {
            'coming_soon' => 'Arrive bientôt',
            'out_of_stock' => 'Rupture de stock',
            'low_stock' => 'Stock faible',
            default => 'En stock',
        };
    }

    public function getSpecificationsArray()
    {
        $specs = [];

        if ($this->type) {
            $specs['Type'] = $this->type;
        }

        if ($this->sku) {
            $specs['SKU'] = $this->sku;
        }

        if ($this->vendor) {
            $specs['Brand'] = $this->vendor;
        }

        if ($this->weight) {
            $specs['Weight'] = $this->weight . ' kg';
        }

        if ($this->dimensions) {
            $specs['Dimensions'] = $this->dimensions;
        }

        return $specs;
    }

    // Scopes
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true)->where('is_active', true);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type)->where('is_active', true);
    }

    public function scopeComingSoon($query)
    {
        return $query->where('is_coming_soon', true)->where('is_active', true);
    }

    public function scopeInStock($query)
    {
        return $query->where('quantity', '>', 0);
    }

    public function scopeByVendor($query, $vendor)
    {
        return $query->where('vendor', $vendor)->where('is_active', true);
    }

    public function scopeSearch($query, $searchTerm)
    {
        return $query->where(function($q) use ($searchTerm) {
            $q->where('name', 'like', "%{$searchTerm}%")
              ->orWhere('description', 'like', "%{$searchTerm}%")
              ->orWhere('sku', 'like', "%{$searchTerm}%")
              ->orWhere('vendor', 'like', "%{$searchTerm}%");
        });
    }

    public function scopeWithDiscount($query)
    {
        return $query->whereNotNull('compare_at_price')
                    ->whereColumn('compare_at_price', '>', 'price');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /* ---------- buyhere : disponibilité et alertes ---------- */

    /** Produits que l'on peut acheter tout de suite. */
    public function scopeAvailable($query)
    {
        return $query->where('is_active', true)
            ->where('is_coming_soon', false)
            ->where('quantity', '>', 0);
    }

    /** Produits dans une catégorie ou l'une de ses sous-catégories. */
    public function scopeInCategories($query, array $categoryIds)
    {
        return $query->whereHas('categories', fn ($q) => $q->whereIn('categories.id', $categoryIds));
    }

    public function stockAlerts()
    {
        return $this->hasMany(StockAlert::class);
    }

    public function pendingStockAlerts()
    {
        return $this->hasMany(StockAlert::class)->where('status', StockAlert::STATUS_PENDING);
    }

    /** Catégorie à afficher (principale si définie), sans requête si les catégories sont chargées. */
    public function getDisplayCategoryAttribute(): ?Category
    {
        $categories = $this->relationLoaded('categories') ? $this->categories : $this->categories()->get();

        return $categories->first(fn ($c) => (bool) ($c->pivot->is_main ?? false)) ?? $categories->first();
    }

}
