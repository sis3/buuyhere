<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'parent_id',
        'image',
        'position',
        'is_active',
        'is_featured',
        'meta_title',
        'meta_description',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
    ];

    protected $appends = [
        'image_url',
        'full_path',
    ];

    // Relations
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Category::class, 'parent_id')->orderBy('position');
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class)
            ->withPivot('is_main', 'position')
            ->withTimestamps()
            ->orderByPivot('position');
    }

    public function mainProducts(): BelongsToMany
    {
        return $this->belongsToMany(Product::class)
            ->wherePivot('is_main', true)
            ->withPivot('is_main', 'position')
            ->withTimestamps();
    }

    // Accessors
    public function getImageUrlAttribute()
    {
        return $this->image ? asset('storage/' . $this->image) : asset('images/default-category.jpg');
    }

    public function getFullPathAttribute()
    {
        $path = [];
        $category = $this;

        while ($category) {
            $path[] = $category->name;
            $category = $category->parent;
        }

        return implode(' › ', array_reverse($path));
    }

    public function getMainCategoryAttribute()
    {
        return $this->mainProducts()->first();
    }

    public function getProductsCountAttribute(): int
    {
        return $this->products()->count();
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true)->where('is_active', true);
    }

    public function scopeRoot($query)
    {
        return $query->whereNull('parent_id');
    }

    public function scopeWithChildren($query)
    {
        return $query->with(['children' => function ($query) {
            $query->active()->orderBy('position');
        }]);
    }

    // Méthodes
    public function getBreadcrumbs()
    {
        $breadcrumbs = [];
        $category = $this;

        while ($category) {
            $breadcrumbs[] = [
                'name' => $category->name,
                'slug' => $category->slug,
                'url' => route('categories.show', $category->slug),
            ];
            $category = $category->parent;
        }

        return array_reverse($breadcrumbs);
    }

    public function getTreeProducts($limit = null)
    {
        $categoryIds = $this->getAllDescendantIds();
        $categoryIds[] = $this->id;

        $query = Product::whereHas('categories', function ($query) use ($categoryIds) {
            $query->whereIn('categories.id', $categoryIds);
        })
        ->where('is_active', true)
        ->where('quantity', '>', 0)
        ->latest();

        if ($limit) {
            return $query->take($limit)->get();
        }

        return $query->get();
    }

    protected function getAllDescendantIds(): array
    {
        $ids = [];
        $this->getDescendantIdsRecursive($this, $ids);
        return $ids;
    }

    protected function getDescendantIdsRecursive($category, &$ids)
    {
        foreach ($category->children as $child) {
            $ids[] = $child->id;
            $this->getDescendantIdsRecursive($child, $ids);
        }
    }
}
