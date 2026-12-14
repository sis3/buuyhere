<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ArticleController extends Controller
{
    /**
     * Affiche la liste des articles de blog.
     */
    public function index()
    {
        $articles = Article::where('published', true)
                          ->latest()
                          ->paginate(6);

        return view('client.articles.index', compact('articles'));
    }

    /**
     * Affiche un article spécifique avec ses commentaires.
     */
    public function show($slug)
    {
        $article = Article::where('slug', $slug)
                          ->where('published', true)
                          ->firstOrFail();

        // Récupérer les commentaires approuvés
        $comments = Comment::where('article_id', $article->id)
                           ->where('is_approved', true)
                           ->latest()
                           ->get();

        return view('client.articles.show', compact('article', 'comments'));
    }

    /**
     * Ajoute un commentaire à un article.
     */
    public function comment(Request $request, $slug)
    {
        $article = Article::where('slug', $slug)
                          ->where('published', true)
                          ->firstOrFail();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'content' => 'required|string|min:5|max:1000',
        ]);

        $comment = new Comment();
        $comment->article_id = $article->id;
        $comment->name = $request->name;
        $comment->email = $request->email;
        $comment->content = $request->content;

        // Si l'utilisateur est connecté
        if (Auth::check()) {
            $comment->user_id = Auth::id();
        }

        // Les commentaires sont automatiquement approuvés (vous pouvez changer)
        $comment->is_approved = true;

        $comment->save();

        return redirect()->route('client.articles.show', $article->slug)
                         ->with('success', 'Votre commentaire a été ajouté avec succès !');
    }
}
