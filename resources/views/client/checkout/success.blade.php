@extends('client.home.layouts.app')

@section('title', 'Commande confirmée | buyhere')

@section('styles')
<style>
    .success-container { max-width: 860px; }
    .success-icon { width: 90px; height: 90px; background: #28a745; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; }
    .order-ref { border-left: 4px solid var(--sodafill); background: #f8f9fa; }
    .success-thumb { width: 52px; height: 52px; object-fit: cover; border-radius: 6px; background: #f1f3f5; flex-shrink: 0; }
    .btn-sodafill { background: var(--sodafill); border-color: var(--sodafill); color: #fff; }
    .btn-sodafill:hover { background: var(--sodafill-dark); border-color: var(--sodafill-dark); color: #fff; }
</style>
@endsection

@section('content')
<div class="container py-4 py-md-5 success-container">
    <div class="text-center mb-4">
        <div class="success-icon"><i class="fas fa-check fa-3x text-white"></i></div>
        <h1 class="h2 fw-bold text-success mb-3">Merci {{ $order->customer_display_name }} !</h1>
        <p class="lead mb-2">
            Votre commande <strong>{{ $order->order_number }}</strong> a bien été enregistrée.
        </p>
        <p class="text-muted mb-0">
            Nous vous appellerons très bientôt au <strong>{{ $order->customer_phone }}</strong>
            pour confirmer la livraison{{ $order->shipping_cost > 0 ? '' : ' et ses frais' }}.
        </p>
    </div>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h2 class="h6 fw-bold mb-3"><i class="fas fa-truck me-2 text-primary"></i>Livraison</h2>
                    <div class="order-ref p-3 mb-3">
                        <div class="fw-semibold">{{ $order->customer_display_name }}</div>
                        <div><i class="fas fa-phone me-1 text-muted"></i>{{ $order->customer_phone }}</div>
                        @if($order->customer_email)<div class="text-break"><i class="fas fa-envelope me-1 text-muted"></i>{{ $order->customer_email }}</div>@endif
                    </div>
                    <p class="mb-2">{{ $order->formatted_shipping_address }}</p>
                    @if($order->notes)
                        <p class="small text-muted mb-2"><strong>Instructions :</strong> {{ $order->notes }}</p>
                    @endif
                    <hr>
                    <div class="small text-muted">Commande passée le {{ $order->created_at->format('d/m/Y à H:i') }}</div>
                    <div class="small text-muted">Paiement : {{ $order->payment_method_label }}</div>
                    <div class="small text-muted">Statut : <span class="badge bg-{{ $order->status_color }}">{{ $order->status_label }}</span></div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h2 class="h6 fw-bold mb-3"><i class="fas fa-box me-2 text-primary"></i>Récapitulatif</h2>
                    @foreach($order->items as $item)
                        <div class="d-flex align-items-center mb-3">
                            <img src="{{ $item->product ? $item->product->image_url : asset('images/default-product.svg') }}" class="success-thumb" alt="{{ $item->product_name }}" loading="lazy">
                            <div class="ms-3 flex-grow-1 min-w-0">
                                <div class="fw-semibold">{{ $item->product_name }}</div>
                                <div class="small text-muted">{{ $item->quantity }} × {{ $item->formatted_price }}</div>
                            </div>
                            <strong class="text-nowrap ms-2">{{ $item->formatted_total }}</strong>
                        </div>
                    @endforeach
                    <hr>
                    <div class="d-flex justify-content-between mb-1"><span class="text-muted">Sous-total</span><span>{{ $order->formatted_subtotal }}</span></div>
                    @if($order->tax_amount > 0)
                        <div class="d-flex justify-content-between mb-1"><span class="text-muted">Taxe</span><span>{{ $order->formatted_tax_amount }}</span></div>
                    @endif
                    <div class="d-flex justify-content-between mb-1"><span class="text-muted">Livraison</span><span>{{ $order->shipping_cost > 0 ? $order->formatted_shipping_cost : 'À confirmer' }}</span></div>
                    <div class="d-flex justify-content-between fs-5 fw-bold mt-2"><span>Total</span><span>{{ $order->formatted_total }}</span></div>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex flex-column flex-sm-row gap-2 justify-content-center mt-4">
        <a href="{{ route('invoice.download', $order) }}" class="btn btn-outline-primary"><i class="fas fa-file-invoice me-1"></i>Télécharger la facture</a>
        <a href="{{ route('chopp.roduit') }}" class="btn btn-sodafill"><i class="fas fa-store me-1"></i>Continuer mes achats</a>
        @if($customer)
            <a href="{{ route('profile.index') }}" class="btn btn-outline-secondary"><i class="fas fa-user-circle me-1"></i>Mes commandes</a>
        @endif
        <a class="btn btn-outline-success" target="_blank" rel="noopener"
           href="https://wa.me/{{ config('shop.whatsapp') }}?text={{ rawurlencode('Bonjour buyhere, je viens de passer la commande '.$order->order_number.'.') }}">
            <i class="fab fa-whatsapp me-1"></i>Écrire sur WhatsApp
        </a>
    </div>
</div>
@endsection
