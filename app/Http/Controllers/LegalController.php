<?php

namespace App\Http\Controllers;

use App\Models\LegalPage;
use Illuminate\Http\Request;

class LegalController extends Controller
{
    public function privacyPolicy()
    {
        $page = LegalPage::getByType('privacy_policy');
        //dd($page);

        if (!$page || !$page->isPublished()) {
            abort(404);
        }

        return view('client.legal-pages.legal', [
            'page' => $page,
            'title' => $page->meta_title ?? $page->title,
            'description' => $page->meta_description,
            'keywords' => $page->meta_keywords
        ]);
    }

    public function termsOfUse()
    {
        $page = LegalPage::getByType('terms_of_use');

        if (!$page || !$page->isPublished()) {
            abort(404);
        }

        return view('client.legal-pages.legal', [
            'page' => $page,
            'title' => $page->meta_title ?? $page->title,
            'description' => $page->meta_description,
            'keywords' => $page->meta_keywords
        ]);
    }

    public function compare($type)
    {
        $page = LegalPage::where('type', $type)->firstOrFail();
        $version1 = request('v1');
        $version2 = request('v2');

        // Logique de comparaison de versions
        return view('pages.legal-compare', compact('page', 'version1', 'version2'));
    }
}
