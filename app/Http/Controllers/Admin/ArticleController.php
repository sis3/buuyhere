<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::with('user')->latest()->paginate(10);
        return view('admin.articles.index', compact('articles'));
    }

    public function create()
    {
        return view('admin.articles.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required',
            'image' => 'nullable|image',
            'published' => 'boolean',
        ]);

        $data = $request->only('title', 'content', 'published');
        $data['slug'] = Str::slug($request->title);
        $data['user_id'] = auth()->id();

        if ($request->hasFile('image')) {
            // Générer un nom unique pour l'image
            $imageName = time() . '_' . Str::random(10) . '.' . $request->file('image')->getClientOriginalExtension();

            // Déplacer l'image directement dans le dossier public/images/articles
            $request->file('image')->move(public_path('images/articles'), $imageName);

            // Stocker le chemin relatif pour l'accès via asset()
            $data['image'] = 'images/articles/' . $imageName;
        }

        Article::create($data);

        return redirect()->route('admin.articles.index')
            ->with('success', 'Article créé avec succès.');
    }

    public function show(Article $article)
    {
        return view('admin.articles.show', compact('article'));
    }

    public function edit(Article $article)
    {
        return view('admin.articles.edit', compact('article'));
    }

    public function update(Request $request, Article $article)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required',
            'image' => 'nullable|image|max:2048',
            'published' => 'boolean',
        ]);

        $data = $request->only('title', 'content', 'published');
        $data['slug'] = Str::slug($request->title);

        if ($request->hasFile('image')) {
            // Supprimer l'ancienne image si elle existe
            if ($article->image && file_exists(public_path($article->image))) {
                unlink(public_path($article->image));
            }

            // Générer un nom unique pour la nouvelle image
            $imageName = time() . '_' . Str::random(10) . '.' . $request->file('image')->getClientOriginalExtension();

            // Déplacer l'image dans le dossier public/images/articles
            $request->file('image')->move(public_path('images/articles'), $imageName);

            // Stocker le chemin relatif
            $data['image'] = 'images/articles/' . $imageName;
        }

        $article->update($data);

        return redirect()->route('admin.articles.index')
            ->with('success', 'Article mis à jour avec succès.');
    }

    public function destroy(Article $article)
    {
        // Supprimer l'image associée
        if ($article->image && file_exists(public_path($article->image))) {
            unlink(public_path($article->image));
        }

        $article->delete();

        return redirect()->route('admin.articles.index')
            ->with('success', 'Article supprimé avec succès.');
    }
}
