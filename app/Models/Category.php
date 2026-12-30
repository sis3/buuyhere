<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'parent_id',
        'image',
        'icon',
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
    ];

    public const NAV_CACHE_KEY = 'buyhere.categories.tree';

    protected static function booted(): void
    {
        static::saving(function (Category $category) {
            if (blank($category->slug)) {
                $category->slug = static::uniqueSlug($category->name, $category->id);
            }
        });

        // Le menu du site est mis en cache : on le vide à chaque modification
        static::saved(fn () => Cache::forget(self::NAV_CACHE_KEY));
        static::deleted(fn () => Cache::forget(self::NAV_CACHE_KEY));
    }

    public static function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'categorie';
        $slug = $base;
        $i = 2;
        while (static::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }

    /**
     * Toutes les catégories actives rangées en arbre (racines avec leurs enfants),
     * en une seule requête et mises en cache 10 minutes. Sert au menu du site.
     */
    public static function navigationTree(): Collection
    {
        return Cache::remember(self::NAV_CACHE_KEY, 600, function () {
            $all = static::query()->active()
                ->withCount(['products as products_count' => fn ($q) => $q->where('is_active', true)])
                ->orderBy('position')->orderBy('name')->get();

            return static::buildTree($all);
        });
    }

    /** Range une liste plate de catégories en arbre (relation « children » remplie). */
    public static function buildTree(Collection $all, $parentId = null): Collection
    {
        return $all->where('parent_id', $parentId)->values()->map(function (Category $category) use ($all) {
            $category->setRelation('children', static::buildTree($all, $category->id));

            return $category;
        });
    }

    /**
     * Liste à plat pour les menus déroulants de l'admin, avec la profondeur :
     * [['category' => Category, 'depth' => 0], ...]
     */
    public static function flatOptions(?int $excludeId = null): Collection
    {
        $all = static::orderBy('position')->orderBy('name')->get();
        $out = collect();
        $walk = function ($parentId, $depth) use (&$walk, $all, $out, $excludeId) {
            foreach ($all->where('parent_id', $parentId) as $category) {
                if ($excludeId && $category->id === $excludeId) {
                    continue; // une catégorie ne peut pas être rangée dans elle-même
                }
                $out->push(['category' => $category, 'depth' => $depth]);
                $walk($category->id, $depth + 1);
            }
        };
        $walk(null, 0);

        return $out;
    }

    /** Identifiant de la catégorie et de toutes ses sous-catégories (à tous les niveaux). */
    public function selfAndDescendantIds(): array
    {
        $all = static::query()->get(['id', 'parent_id']);
        $ids = [$this->id];
        $queue = [$this->id];
        while ($queue) {
            $parent = array_shift($queue);
            foreach ($all->where('parent_id', $parent) as $child) {
                $ids[] = $child->id;
                $queue[] = $child->id;
            }
        }

        return $ids;
    }

    /** Ancêtres, du plus haut au plus proche. */
    public function ancestors(): Collection
    {
        $list = collect();
        $current = $this->parent;
        $guard = 0;
        while ($current && $guard++ < 10) {
            $list->prepend($current);
            $current = $current->parent;
        }

        return $list;
    }

    public function getUrlAttribute(): string
    {
        return route('categories.show', $this->slug);
    }

    public function getIconClassAttribute(): string
    {
        return $this->icon ?: 'fa-tag';
    }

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
        return $this->image ? Product::resolveImageUrl($this->image) : null;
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
