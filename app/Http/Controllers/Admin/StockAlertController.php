<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\StockAlert;
use App\Services\StockAlertService;
use Illuminate\Http\Request;

/** Admin : personnes à prévenir quand un produit revient en stock. */
class StockAlertController extends Controller
{
    public const FILTERS = [
        'whatsapp' => 'WhatsApp à envoyer',
        'waiting' => 'Produit pas encore disponible',
        'notified' => 'Prévenues',
        'cancelled' => 'Désinscrites',
        'all' => 'Toutes',
    ];

    public function __construct(private StockAlertService $alerts)
    {
    }

    public function index(Request $request)
    {
        $filter = array_key_exists($request->input('filter'), self::FILTERS) ? $request->input('filter') : null;
        $filter ??= StockAlert::whatsappToSend()->exists() ? 'whatsapp' : 'waiting';

        $query = StockAlert::with('product')->latest();
        match ($filter) {
            'whatsapp' => $query->whatsappToSend(),
            'waiting' => $query->pending()->whereHas('product', fn ($q) => $q->where(fn ($w) => $w->where('quantity', '<=', 0)->orWhere('is_coming_soon', true)->orWhere('is_active', false))),
            'notified' => $query->where('status', StockAlert::STATUS_NOTIFIED),
            'cancelled' => $query->where('status', StockAlert::STATUS_CANCELLED),
            default => null,
        };

        if ($request->filled('product')) {
            $query->where('product_id', $request->integer('product'));
        }
        if ($request->filled('q')) {
            $term = trim($request->input('q'));
            $query->where(fn ($q) => $q->where('name', 'like', "%{$term}%")->orWhere('email', 'like', "%{$term}%")->orWhere('phone', 'like', "%{$term}%")
                ->orWhereHas('product', fn ($p) => $p->where('name', 'like', "%{$term}%")));
        }

        // Produits les plus attendus
        $mostWanted = Product::whereHas('pendingStockAlerts')->withCount('pendingStockAlerts')
            ->orderByDesc('pending_stock_alerts_count')
            ->take(6)->get();

        $counts = [
            'whatsapp' => StockAlert::whatsappToSend()->count(),
            'pending' => StockAlert::pending()->count(),
            'notified' => StockAlert::where('status', StockAlert::STATUS_NOTIFIED)->count(),
        ];

        return view('admin.stock-alerts.index', [
            'alerts' => $query->paginate(30)->withQueryString(),
            'filter' => $filter,
            'filters' => self::FILTERS,
            'mostWanted' => $mostWanted,
            'counts' => $counts,
            'service' => $this->alerts,
        ]);
    }

    /** Ouvre WhatsApp avec le message prêt et note la demande comme envoyée. */
    public function whatsapp(StockAlert $alert)
    {
        abort_unless($alert->wantsWhatsapp(), 404);
        $url = $this->alerts->whatsappUrl($alert);
        $this->alerts->markWhatsappSent($alert);

        return redirect()->away($url);
    }

    public function email(StockAlert $alert)
    {
        abort_unless(filled($alert->email), 404);

        return $this->alerts->sendEmail($alert)
            ? back()->with('success', "Email envoyé à {$alert->email}.")
            : back()->with('error', "L'email n'a pas pu partir. Vérifiez la configuration email (MAIL_*) du serveur.");
    }

    /** Envoie tout de suite les emails en attente pour un produit disponible. */
    public function notifyProduct(Product $product)
    {
        if (! $product->is_purchasable) {
            return back()->with('error', "« {$product->name} » n'est pas encore disponible : mettez du stock et décochez « Arrive bientôt » d'abord.");
        }

        $result = $this->alerts->sendEmails($product);
        $message = "{$result['emails']} email(s) envoyé(s).";
        if ($result['whatsapp']) {
            $message .= " {$result['whatsapp']} personne(s) à prévenir sur WhatsApp ci-dessous.";
        }

        return redirect()->route('admin.stock-alerts.index', ['filter' => 'whatsapp', 'product' => $product->id])
            ->with($result['failed'] ? 'error' : 'success', $message . ($result['failed'] ? " {$result['failed']} échec(s) : vérifiez la configuration email." : ''));
    }

    public function destroy(StockAlert $alert)
    {
        $alert->delete();

        return back()->with('success', 'Demande supprimée.');
    }
}
