<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockAlert;
use App\Services\StockAlertService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

/** Côté client : « Prévenez-moi quand ce produit est disponible ». */
class StockAlertController extends Controller
{
    public function __construct(private StockAlertService $alerts)
    {
    }

    public function store(Request $request, Product $product)
    {
        // Champ invisible : rempli seulement par les robots
        if (filled($request->input('website'))) {
            return $this->respond($request, true, 'Merci, nous vous préviendrons.');
        }

        $data = $request->validate([
            'channel' => ['required', Rule::in(array_keys(StockAlert::CHANNEL_LABELS))],
            'name' => ['nullable', 'string', 'max:120'],
            'email' => ['nullable', 'email:rfc', 'max:190', Rule::requiredIf(fn () => in_array($request->channel, ['email', 'both'], true))],
            'phone' => ['nullable', 'string', 'max:40', 'regex:/^[0-9 +().-]{8,}$/', Rule::requiredIf(fn () => in_array($request->channel, ['whatsapp', 'both'], true))],
        ], [
            'email.required' => 'Indiquez votre email pour être prévenu par email.',
            'email.email' => "Cette adresse email n'est pas valide.",
            'phone.required' => 'Indiquez votre numéro WhatsApp pour être prévenu sur WhatsApp.',
            'phone.regex' => "Ce numéro n'est pas valide. Exemple : 07 89 46 17 30.",
        ]);

        if (! $product->is_active) {
            abort(404);
        }

        if ($product->is_purchasable) {
            return $this->respond($request, true, 'Bonne nouvelle : ce produit est déjà disponible, vous pouvez le commander.');
        }

        $data['customer_id'] = Auth::guard('customer')->id();
        $data['ip'] = $request->ip();
        $alert = $this->alerts->subscribe($product, $data);

        $how = match ($alert->channel) {
            StockAlert::CHANNEL_EMAIL => 'par email',
            StockAlert::CHANNEL_WHATSAPP => 'sur WhatsApp',
            default => 'par email et sur WhatsApp',
        };

        return $this->respond($request, true, "C'est noté : nous vous préviendrons {$how} dès que ce produit sera disponible.");
    }

    /** Lien « ne plus être prévenu » présent dans l'email. */
    public function cancel(string $token)
    {
        $alert = StockAlert::with('product')->where('token', $token)->firstOrFail();

        if ($alert->status === StockAlert::STATUS_PENDING) {
            $alert->update(['status' => StockAlert::STATUS_CANCELLED]);
        }

        return redirect()
            ->route('products.show', $alert->product->slug)
            ->with('info', "Vous ne recevrez plus d'alerte pour ce produit.");
    }

    private function respond(Request $request, bool $ok, string $message)
    {
        if ($request->expectsJson()) {
            return response()->json(['success' => $ok, 'message' => $message]);
        }

        return back()->with($ok ? 'success' : 'error', $message);
    }
}
