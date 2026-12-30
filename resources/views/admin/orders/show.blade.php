@extends('admin.layouts.app')

@php
    $waPhone = $order->customer_phone ? \App\Services\StockAlertService::normalizePhone($order->customer_phone) : null;
    $steps = ['pending' => 'En attente', 'processing' => 'En traitement', 'completed' => 'Terminée'];
    $stepKeys = array_keys($steps);
    $currentIndex = array_search($order->status === 'shipped' || $order->status === 'delivered' ? 'processing' : $order->status, $stepKeys, true);
@endphp

@section('title', 'Commande ' . $order->order_number)
@section('breadcrumb')<a href="{{ route('admin.orders.index') }}">Commandes</a> / {{ $order->order_number }}@endsection
@section('page_title')
    Commande {{ $order->order_number }}
@endsection
@section('page_subtitle', 'Passée le ' . $order->created_at->format('d/m/Y à H:i') . ($order->is_guest ? ', sans compte client' : ''))
@section('page_actions')
    <a href="{{ route('invoice.download', $order) }}" class="btn btn-light"><i class="fas fa-file-invoice me-1"></i>Facture PDF</a>
    <a href="{{ route('admin.orders.edit', $order) }}" class="btn btn-light"><i class="fas fa-pen me-1"></i>Modifier</a>
@endsection

@section('styles')
<style>
.os-track { display: flex; align-items: center; gap: .5rem; flex-wrap: wrap; }
.os-step { display: flex; align-items: center; gap: .5rem; font-weight: 600; font-size: .9rem; color: var(--ad-steel); }
.os-step span { width: 28px; height: 28px; border-radius: 50%; display: grid; place-items: center; border: 2px solid var(--ad-line); background: #fff; font-size: .8rem; }
.os-step.done { color: var(--ad-ink); }
.os-step.done span { background: var(--ad-petrol); border-color: var(--ad-petrol); color: #fff; }
.os-step.current span { box-shadow: 0 0 0 5px rgba(63, 180, 229, .25); }
.os-line { flex: 1; min-width: 30px; height: 2px; background: var(--ad-line); border-radius: 2px; }
.os-line.done { background: var(--ad-petrol); }
.os-contact { display: grid; gap: .55rem; }
.os-contact a.btn { justify-content: center; }
.os-total td { font-weight: 700; font-size: 1.05rem; }
</style>
@endsection

@section('content')
@if($order->status === 'cancelled')
    <div class="ad-flash ad-flash--danger"><i class="fas fa-ban"></i><span>Cette commande est annulée. Ses produits ont été remis en stock.</span></div>
@else
    <div class="ad-card mb-3">
        <div class="ad-card__body os-track" aria-label="Avancement">
            @foreach($steps as $key => $label)
                @php $i = $loop->index; @endphp
                <div class="os-step {{ $i <= $currentIndex ? 'done' : '' }} {{ $i === $currentIndex ? 'current' : '' }}"><span>@if($i < $currentIndex)<i class="fas fa-check"></i>@else{{ $i + 1 }}@endif</span>{{ $label }}</div>
                @unless($loop->last)<div class="os-line {{ $i < $currentIndex ? 'done' : '' }}"></div>@endunless
            @endforeach
        </div>
    </div>
@endif

<div class="row g-3">
    <div class="col-xl-8">
        <div class="ad-card">
            <div class="ad-card__head"><h2><i class="fas fa-box"></i>Articles commandés</h2><span class="small ad-muted">{{ $order->items->sum('quantity') }} article{{ $order->items->sum('quantity') > 1 ? 's' : '' }}</span></div>
            <div class="table-responsive">
                <table class="ad-table">
                    <thead><tr><th>Produit</th><th class="text-end">Prix</th><th class="text-center">Qté</th><th class="text-end">Total</th></tr></thead>
                    <tbody>
                        @foreach($order->items as $item)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        @if($item->product)<img src="{{ $item->product->image_url }}" alt="" class="ad-thumb">@endif
                                        <div>
                                            @if($item->product)
                                                <a href="{{ route('admin.products.edit', $item->product) }}" class="fw-semibold text-decoration-none">{{ $item->product_name }}</a>
                                            @else
                                                <span class="fw-semibold">{{ $item->product_name }}</span> <span class="ad-pill ad-pill--warn">Produit supprimé</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="text-end text-nowrap">{{ $item->formatted_price ?? \App\Support\Money::format($item->price) }}</td>
                                <td class="text-center">{{ $item->quantity }}</td>
                                <td class="text-end text-nowrap fw-semibold">{{ $item->formatted_total ?? \App\Support\Money::format($item->total) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr><td colspan="3" class="text-end ad-muted">Sous-total</td><td class="text-end text-nowrap">{{ $order->formatted_subtotal ?? \App\Support\Money::format($order->subtotal) }}</td></tr>
                        @if($order->tax_amount > 0)
                            <tr><td colspan="3" class="text-end ad-muted">Taxe</td><td class="text-end text-nowrap">{{ $order->formatted_tax_amount }}</td></tr>
                        @endif
                        <tr><td colspan="3" class="text-end ad-muted">Livraison</td><td class="text-end text-nowrap">{{ $order->shipping_cost > 0 ? $order->formatted_shipping_cost : 'À confirmer' }}</td></tr>
                        <tr class="os-total"><td colspan="3" class="text-end">Total à encaisser</td><td class="text-end text-nowrap">{{ $order->formatted_total ?? \App\Support\Money::format($order->total_amount) }}</td></tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <div class="ad-card mt-3">
            <div class="ad-card__head"><h2><i class="fas fa-note-sticky"></i>Note du client</h2></div>
            <div class="ad-card__body">{{ $order->notes ?: 'Aucune note.' }}</div>
        </div>
    </div>

    <div class="col-xl-4 d-flex flex-column gap-3">
        <div class="ad-card">
            <div class="ad-card__head"><h2><i class="fas fa-user"></i>Client à appeler</h2>@if($order->is_guest)<span class="ad-pill ad-pill--muted">Sans compte</span>@endif</div>
            <div class="ad-card__body">
                <p class="fw-semibold mb-1 fs-5">{{ $order->customer_display_name ?? $order->customer_name }}</p>
                @if($order->customer_email)<p class="mb-1"><a href="mailto:{{ $order->customer_email }}" class="text-decoration-none">{{ $order->customer_email }}</a></p>@endif
                <p class="mb-3 ad-muted"><i class="fas fa-location-dot me-1"></i>{{ $order->formatted_shipping_address ?? trim($order->delivery_address . ', ' . $order->delivery_city, ', ') }}</p>
                @if($order->customer_phone)
                    <div class="os-contact">
                        <a href="tel:{{ preg_replace('/\s+/', '', $order->customer_phone) }}" class="btn btn-primary d-flex align-items-center gap-2"><i class="fas fa-phone"></i>Appeler le {{ $order->customer_phone }}</a>
                        <a href="https://wa.me/{{ $waPhone }}?text={{ rawurlencode('Bonjour ' . $order->customer_name . ', ici ' . config('shop.name', 'buyhere') . '. Nous vous contactons au sujet de votre commande ' . $order->order_number . '.') }}" target="_blank" rel="noopener" class="btn btn-whatsapp d-flex align-items-center gap-2"><i class="fab fa-whatsapp"></i>Écrire sur WhatsApp</a>
                    </div>
                @endif
            </div>
        </div>

        <div class="ad-card">
            <div class="ad-card__head"><h2><i class="fas fa-arrows-rotate"></i>Statut</h2>@include('admin.partials.order-status', ['status' => $order->status, 'label' => $order->status_label])</div>
            <div class="ad-card__body">
                <form action="{{ route('admin.orders.update-status', $order) }}" method="POST">
                    @csrf
                    <label for="status" class="form-label">Passer la commande à</label>
                    <select name="status" id="status" class="form-select mb-2">
                        @foreach(['pending' => 'En attente', 'processing' => 'En traitement', 'completed' => 'Terminée', 'cancelled' => 'Annulée'] as $value => $label)
                            <option value="{{ $value }}" @selected($order->status === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <div class="form-text mb-3">Annuler une commande remet ses produits en stock (et prévient les clients qui les attendaient).</div>
                    <button type="submit" class="btn btn-primary w-100">Mettre à jour le statut</button>
                </form>
                <hr>
                <dl class="row small mb-0">
                    <dt class="col-5 ad-muted fw-normal">Paiement</dt><dd class="col-7">{{ $order->payment_method_label ?? 'À la livraison' }}</dd>
                    <dt class="col-5 ad-muted fw-normal">Compte client</dt><dd class="col-7">{{ $order->customer ? $order->customer->email : 'Aucun' }}</dd>
                    <dt class="col-5 ad-muted fw-normal">Mise à jour</dt><dd class="col-7 mb-0">{{ $order->updated_at->format('d/m/Y H:i') }}</dd>
                </dl>
            </div>
        </div>
    </div>
</div>
@endsection
