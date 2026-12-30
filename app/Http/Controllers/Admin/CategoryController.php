<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/** Catégories et sous-catégories (autant de niveaux que nécessaire). */
class CategoryController extends Controller
{
    public function index()
    {
        $all = Category::withCount('products')->orderBy('position')->orderBy('name')->get();

        return view('admin.categories.index', [
            'tree' => Category::buildTree($all),
            'total' => $all->count(),
        ]);
    }

    public function create(Request $request)
    {
        return view('admin.categories.form', [
            'category' => new Category(['is_active' => true, 'parent_id' => $request->integer('parent') ?: null]),
            'options' => Category::flatOptions(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = Category::uniqueSlug($data['slug'] ?: $data['name']);
        $data['position'] = $data['position'] ?? (Category::where('parent_id', $data['parent_id'])->max('position') + 1);
        $this->handleImage($request, $data);

        $category = Category::create($data);

        return redirect()->route('admin.categories.index')
            ->with('success', "Catégorie « {$category->name} » créée.");
    }

    public function edit(Category $category)
    {
        return view('admin.categories.form', [
            'category' => $category,
            'options' => Category::flatOptions($category->id),
        ]);
    }

    public function update(Request $request, Category $category)
    {
        $data = $this->validated($request, $category);

        // Interdit de ranger une catégorie dans l'une de ses propres sous-catégories
        if ($data['parent_id'] && in_array((int) $data['parent_id'], $category->selfAndDescendantIds(), true)) {
            return back()->withInput()->withErrors(['parent_id' => 'Une catégorie ne peut pas être rangée dans une de ses sous-catégories.']);
        }

        $data['slug'] = Category::uniqueSlug($data['slug'] ?: $data['name'], $category->id);
        $data['position'] = $data['position'] ?? $category->position;
        $this->handleImage($request, $data, $category);

        $category->update($data);

        return redirect()->route('admin.categories.index')
            ->with('success', "Catégorie « {$category->name} » enregistrée.");
    }

    public function destroy(Category $category)
    {
        DB::transaction(function () use ($category) {
            // Les sous-catégories remontent d'un niveau au lieu de disparaître
            Category::where('parent_id', $category->id)->update(['parent_id' => $category->parent_id]);
            $category->products()->detach();
            $this->deleteImage($category->image);
            $category->delete();
        });

        return redirect()->route('admin.categories.index')
            ->with('success', "Catégorie « {$category->name} » supprimée. Ses sous-catégories ont été remontées d'un niveau.");
    }

    /** Monter ou descendre une catégorie parmi ses sœurs. */
    public function move(Request $request, Category $category)
    {
        $direction = $request->input('direction') === 'up' ? 'up' : 'down';
        $siblings = Category::where('parent_id', $category->parent_id)->orderBy('position')->orderBy('name')->get()->values();
        $index = $siblings->search(fn ($c) => $c->id === $category->id);
        $swapWith = $direction === 'up' ? $index - 1 : $index + 1;

        if ($index !== false && isset($siblings[$swapWith])) {
            $ordered = $siblings->all();
            [$ordered[$index], $ordered[$swapWith]] = [$ordered[$swapWith], $ordered[$index]];
            foreach ($ordered as $position => $sibling) {
                $sibling->update(['position' => $position + 1]);
            }
        }

        return back();
    }

    public function toggle(Category $category)
    {
        $category->update(['is_active' => ! $category->is_active]);

        return back()->with('success', $category->is_active ? "« {$category->name} » est visible sur le site." : "« {$category->name} » est masquée du site.");
    }

    private function validated(Request $request, ?Category $category = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['nullable', 'string', 'max:140', 'alpha_dash'],
            'parent_id' => ['nullable', 'integer', Rule::exists('categories', 'id')],
            'icon' => ['nullable', 'string', 'max:60', 'regex:/^fa-[a-z0-9-]+$/'],
            'description' => ['nullable', 'string', 'max:2000'],
            'position' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'meta_title' => ['nullable', 'string', 'max:190'],
            'meta_description' => ['nullable', 'string', 'max:300'],
        ], [
            'icon.regex' => "L'icône doit être un nom Font Awesome, par exemple fa-headphones.",
        ]);

        $data['slug'] = $data['slug'] ? Str::slug($data['slug']) : null;
        $data['parent_id'] = $data['parent_id'] ?? null;
        $data['is_active'] = $request->boolean('is_active');
        $data['is_featured'] = $request->boolean('is_featured');
        unset($data['image']);

        return $data;
    }

    private function handleImage(Request $request, array &$data, ?Category $category = null): void
    {
        if ($request->boolean('remove_image') && $category) {
            $this->deleteImage($category->image);
            $data['image'] = null;
        }

        if ($request->hasFile('image')) {
            if ($category) {
                $this->deleteImage($category->image);
            }
            $file = $request->file('image');
            $name = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/categories'), $name);
            $data['image'] = 'images/categories/' . $name;
        }
    }

    private function deleteImage(?string $path): void
    {
        if ($path && str_starts_with($path, 'images/categories/') && is_file(public_path($path))) {
            @unlink(public_path($path));
        }
    }
}
