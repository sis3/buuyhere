<?php

namespace App\Http\Controllers\Admin;

use App\Models\LegalPage;
use App\Models\LegalPageHistory;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class LegalPageController extends Controller
{
    public function index()
    {
        $pages = LegalPage::with('modifier')->get();
        return view('admin.legal-pages.index', compact('pages'));
    }

    public function edit($type)
    {
        $page = LegalPage::where('type', $type)->firstOrFail();
        return view('admin.legal-pages.edit', compact('page'));
    }

    public function update(Request $request, $type)
    {
        $page = LegalPage::where('type', $type)->firstOrFail();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'summary' => 'nullable|string|max:500',
            'meta_title' => 'nullable|string|max:70',
            'meta_description' => 'nullable|string|max:160',
            'meta_keywords' => 'nullable|string|max:255',
            'change_note' => 'nullable|string|max:500',
            'published_at' => 'nullable|date',
            'status' => 'required|in:draft,published'
        ]);

        // Créer une version dans l'historique
        if ($page->content !== $request->content || $page->title !== $request->title) {
            $page->createVersion(Auth::id(), $request->change_note);
        }

        // Mettre à jour la page
        $page->title = $validated['title'];
        $page->content = $validated['content'];
        $page->summary = $validated['summary'];
        $page->meta_title = $validated['meta_title'];
        $page->meta_description = $validated['meta_description'];
        $page->meta_keywords = $validated['meta_keywords'];
        $page->last_modified_at = now();
        $page->last_modified_by = Auth::id();

        // Gérer la publication
        if ($request->status === 'published' && !$page->isPublished()) {
            $page->published_at = now();
        } elseif ($request->status === 'draft') {
            $page->published_at = null;
        } elseif ($request->filled('published_at')) {
            $page->published_at = $request->published_at;
        }

        $page->save();

        return redirect()->route('admin.legal-pages.index')
            ->with('success', 'Page mise à jour avec succès.');
    }

    public function history($type)
    {
        $page = LegalPage::where('type', $type)->firstOrFail();
        $histories = $page->histories()->with('modifier')->paginate(20);

        return view('admin.legal-pages.history', compact('page', 'histories'));
    }

    public function restore($type, $version)
    {
        $page = LegalPage::where('type', $type)->firstOrFail();
        $history = LegalPageHistory::where('legal_page_id', $page->id)
            ->where('version', $version)
            ->firstOrFail();

        // Créer une version de la version actuelle avant restauration
        $page->createVersion(Auth::id(), "Restauration de la version {$version}");

        // Restaurer l'ancienne version
        $page->title = $history->title;
        $page->content = $history->content;
        $page->summary = $history->summary;
        $page->version += 1;
        $page->last_modified_at = now();
        $page->last_modified_by = Auth::id();
        $page->save();

        return redirect()->route('admin.legal-pages.edit', $type)
            ->with('success', "Version {$version} restaurée avec succès.");
    }

    public function preview($type)
    {
        $page = LegalPage::where('type', $type)->firstOrFail();
        return view('admin.legal-pages.preview', compact('page'));
    }

    public function settings()
    {
        return view('admin.legal-pages.settings');
    }
}
