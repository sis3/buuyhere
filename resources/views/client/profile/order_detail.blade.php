@extends('client.home.layouts.app')

@section('title', 'Détails de la commande #' . $order->id)

@section('styles')
<style>
    .order-detail-card {
        border: none;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    .order-status-badge {
        padding: 8px 15px;
        border-radius: 20px;
        font-weight: bold;
        text-transform: uppercase;
    }

    .product-item {
        border-bottom: 1px solid #eee;
        padding: 15px 0;
    }

    .product-item:last-child {
        border-bottom: none;
    }

    .timeline {
        position: relative;
        padding-left: 30px;
    }

    .timeline::before {
        content: '';
        position: absolute;
        left: 10px;
        top: 0;
        bottom: 0;
        width: 2px;
        background: #1B5778;
    }

    .timeline-item {
        position: relative;
        margin-bottom: 20px;
    }

    .timeline-item::before {
        content: '';
        position: absolute;
        left: -30px;
        top: 5px;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: #1B5778;
        border: 3px solid white;
        box-shadow: 0 0 0 3px #1B5778;
    }
</style>
@endsection

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('profile.index') }}">Mon compte</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('profile.index') }}">Mes commandes</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Commande #{{ $order->id }}</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card order-detail-card mb-4">
                <div class="card-header bg-primary text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Commande #{{ $order->id }}</h5>
                        <span class="order-status-badge bg-white text-primary">
                            {{ $order->status_label }}
                        </span>
                    </div>
                </div>
                <div class="card-body">
                    <h6 class="fw-bold mb-3">Articles commandés</h6>

                    @foreach($order->items as $item)
                    <div class="product-item">
                        <div class="row align-items-center">
                            <div class="col-md-2">
                                <img src="{{ $item->product ? $item->product->image_url : asset('images/default-product.svg') }}"
                                     alt="{{ $item->product_name }}"
                                     class="img-fluid rounded"
                                     style="max-height: 80px;" loading="lazy">
                            </div>
                            <div class="col-md-6">
                                <h6 class="mb-1">{{ $item->product_name }}</h6>
                                @if($item->product && $item->product->description)
                                <p class="text-muted small mb-0">{{ Str::limit($item->product->description, 100) }}</p>
                                @endif
                            </div>
                            <div class="col-md-2 text-center">
                                <span class="fw-bold">x{{ $item->quantity }}</span>
                            </div>
                            <div class="col-md-2 text-end">
                                <span class="fw-bold">{{ \App\Support\Money::format($item->price * $item->quantity) }}</span>
                                <p class="text-muted small mb-0">{{ \App\Support\Money::format($item->price) }} l'unité</p>
                            </div>
                        </div>
                    </div>
                    @endforeach

                    <div class="border-top pt-3 mt-3">
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="fw-bold mb-3">Adresse de livraison</h6>
                                <p class="mb-1"><strong>{{ $order->customer_display_name }}</strong></p>
                                <p class="mb-1">{{ $order->formatted_shipping_address }}</p>
                                @if($order->customer_phone)<p class="mb-1 text-muted"><i class="fas fa-phone me-1"></i>{{ $order->customer_phone }}</p>@endif
                            </div>
                            <div class="col-md-6">
                                <h6 class="fw-bold mb-3">Récapitulatif</h6>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Sous-total :</span>
                                    <span>{{ $order->formatted_subtotal }}</span>
                                </div>
                                @if($order->shipping_cost > 0)
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Livraison :</span>
                                    <span>{{ $order->formatted_shipping_cost }}</span>
                                </div>
                                @endif
                                @if($order->discount_amount > 0)
                                <div class="d-flex justify-content-between mb-2 text-success">
                                    <span>Remise :</span>
                                    <span>-{{ \App\Support\Money::format($order->discount_amount) }}</span>
                                </div>
                                @endif
                                <div class="d-flex justify-content-between fw-bold border-top pt-2">
                                    <span>Total :</span>
                                    <span>{{ $order->formatted_total }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card order-detail-card mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Suivi de commande</h5>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        @php
                            $statuses = [
                                'pending' => ['icon' => 'fa-clock', 'title' => 'En attente', 'description' => 'Commande reçue'],
                                'processing' => ['icon' => 'fa-cogs', 'title' => 'En traitement', 'description' => 'Préparation en cours'],
                                'shipped' => ['icon' => 'fa-shipping-fast', 'title' => 'Expédiée', 'description' => 'Commande expédiée'],
                                'delivered' => ['icon' => 'fa-check-circle', 'title' => 'Livrée', 'description' => 'Commande livrée'],
                                'cancelled' => ['icon' => 'fa-times-circle', 'title' => 'Annulée', 'description' => 'Commande annulée'],
                            ];

                            // "Terminée" (statut admin) correspond à l'étape "Livrée"
                            $currentStatus = $order->status === 'completed' ? 'delivered' : $order->status;
                            $orderStatuses = ['pending', 'processing', 'shipped', 'delivered'];
                            if($order->status == 'cancelled') {
                                $orderStatuses = ['pending', 'cancelled'];
                            }
                        @endphp

                        @foreach($orderStatuses as $status)
                        <div class="timeline-item">
                            <h6 class="fw-bold mb-1">
                                <i class="fas {{ $statuses[$status]['icon'] ?? 'fa-circle' }} me-2"></i>
                                {{ $statuses[$status]['title'] ?? ucfirst($status) }}
                            </h6>
                            <p class="text-muted small mb-0">
                                {{ $statuses[$status]['description'] ?? '' }}
                            </p>
                            @if($status == $currentStatus)
                            <span class="badge bg-success mt-1">Actuel</span>
                            @elseif(array_search($status, $orderStatuses) < array_search($currentStatus, $orderStatuses))
                            <span class="badge bg-primary mt-1">Terminé</span>
                            @endif
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="card order-detail-card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('profile.order.reorder', $order->id) }}"
                           class="btn btn-success"
                           onclick="event.preventDefault(); document.getElementById('reorder-form').submit();">
                            <i class="fas fa-redo me-2"></i>Recommander cette commande
                        </a>
                        <form id="reorder-form" action="{{ route('profile.order.reorder', $order->id) }}" method="POST" style="display: none;">
                            @csrf
                        </form>

                        @if($order->status == 'pending')
                        <a href="{{ route('profile.order.cancel', $order->id) }}"
                           class="btn btn-warning"
                           onclick="event.preventDefault(); document.getElementById('cancel-form').submit();">
                            <i class="fas fa-times me-2"></i>Annuler cette commande
                        </a>
                        <form id="cancel-form" action="{{ route('profile.order.cancel', $order->id) }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                        @endif

                        <a href="{{ route('invoice.download', $order) }}" class="btn btn-primary">
                            <i class="fas fa-file-invoice me-2"></i>Télécharger la facture
                        </a>

                        <a href="{{ route('profile.index') }}" class="btn btn-outline-primary">
                            <i class="fas fa-arrow-left me-2"></i>Retour à mes commandes
                        </a>

                        <a href="{{ route('contact') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-headset me-2"></i>Contacter le support
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
