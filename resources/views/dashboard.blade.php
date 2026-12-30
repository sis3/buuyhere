@extends('admin.layouts.app')

@section('title', 'Tableau de bord')
@section('page_title', 'Bonjour ' . \Illuminate\Support\Str::of(auth()->user()->name ?? '')->before(' '))
@section('page_subtitle', 'Voici où en est la boutique aujourd\'hui.')
@section('page_actions')
    <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" class="btn btn-light"><i class="fas fa-bag-shopping me-1"></i>Commandes à traiter</a>
    <a href="{{ route('admin.categories.index') }}" class="btn btn-light"><i class="fas fa-sitemap me-1"></i>Catégories</a>
@endsection

@section('content')
<div class="ad-stats">
    <a href="{{ route('admin.reports.sales') }}" class="ad-stat ad-stat--hero">
        <span class="ad-stat__label"><span class="ad-stat__icon"><i class="fas fa-coins"></i></span>Ventes du mois</span>
        <div class="ad-stat__value" data-count="{{ (int) $stats['revenue_month'] }}">{{ \App\Support\Money::format($stats['revenue_month']) }}</div>
        <span class="ad-stat__hint">{{ $stats['orders_month'] }} commande{{ $stats['orders_month'] > 1 ? 's' : '' }} ce mois-ci</span>
    </a>
    <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" class="ad-stat {{ $stats['orders_pending'] ? 'ad-stat--warn' : '' }}">
        <span class="ad-stat__label"><span class="ad-stat__icon"><i class="fas fa-hourglass-half"></i></span>Commandes en attente</span>
        <div class="ad-stat__value">{{ $stats['orders_pending'] }}</div>
        <span class="ad-stat__hint">À confirmer par téléphone</span>
    </a>
    <a href="{{ route('admin.stock-alerts.index') }}" class="ad-stat {{ $stats['alerts_whatsapp'] ? 'ad-stat--alert' : '' }}">
        <span class="ad-stat__label"><span class="ad-stat__icon"><i class="fas fa-bell"></i></span>Alertes de dispo</span>
        <div class="ad-stat__value">{{ $stats['alerts_pending'] }}</div>
        <span class="ad-stat__hint">{{ $stats['alerts_whatsapp'] ? $stats['alerts_whatsapp'] . ' WhatsApp à envoyer' : 'Personnes qui attendent un produit' }}</span>
    </a>
    <a href="{{ route('admin.products.index', ['stock' => 'out']) }}" class="ad-stat {{ $stats['out_of_stock'] ? 'ad-stat--warn' : '' }}">
        <span class="ad-stat__label"><span class="ad-stat__icon"><i class="fas fa-box-open"></i></span>Produits épuisés</span>
        <div class="ad-stat__value">{{ $stats['out_of_stock'] }}</div>
        <span class="ad-stat__hint">{{ $stats['products_active'] }} produits en ligne, {{ $stats['coming_soon'] }} à venir</span>
    </a>
</div>

<div class="row g-3">
    <div class="col-xl-7">
        <div class="ad-card h-100">
            <div class="ad-card__head">
                <h2><i class="fas fa-bag-shopping"></i>Dernières commandes</h2>
                <a href="{{ route('admin.orders.index') }}" class="small fw-semibold text-decoration-none">Tout voir</a>
            </div>
            @if($latestOrders->isEmpty())
                <div class="ad-empty"><i class="fas fa-inbox d-block"></i>Aucune commande pour le moment.</div>
            @else
                <div class="table-responsive">
                    <table class="ad-table">
                        <thead><tr><th>Commande</th><th>Client</th><th>Total</th><th>Statut</th><th></th></tr></thead>
                        <tbody>
                            @foreach($latestOrders as $order)
                                <tr>
                                    <td class="text-nowrap"><a href="{{ route('admin.orders.show', $order) }}" class="fw-semibold text-decoration-none">{{ $order->order_number }}</a><div class="small ad-muted">{{ $order->created_at->diffForHumans() }}</div></td>
                                    <td class="text-nowrap">{{ $order->customer_name }}<div class="small ad-muted">{{ $order->customer_phone }}</div></td>
                                    <td class="fw-semibold text-nowrap">{{ \App\Support\Money::format($order->total_amount) }}</td>
                                    <td>@include('admin.partials.order-status', ['status' => $order->status, 'label' => $order->status_label])</td>
                                    <td class="text-end"><a href="{{ route('admin.orders.show', $order) }}" class="btn btn-light btn-sm">Ouvrir</a></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
    <div class="col-xl-5 d-flex flex-column gap-3">
        <div class="ad-card">
            <div class="ad-card__head">
                <h2><i class="fas fa-bell"></i>Produits les plus attendus</h2>
                <a href="{{ route('admin.stock-alerts.index', ['filter' => 'all']) }}" class="small fw-semibold text-decoration-none">Alertes</a>
            </div>
            @forelse($mostWanted as $product)
                <div class="d-flex align-items-center gap-3 px-3 py-2 border-bottom">
                    <img src="{{ $product->image_url }}" alt="" class="ad-thumb">
                    <div class="flex-grow-1 min-w-0">
                        <a href="{{ route('admin.products.edit', $product) }}" class="fw-semibold text-decoration-none d-block text-truncate">{{ $product->name }}</a>
                        <span class="small ad-muted">{{ $product->is_purchasable ? 'Disponible' : ($product->is_coming_soon ? 'Arrive bientôt' : 'Épuisé') }}</span>
                    </div>
                    <span class="ad-pill ad-pill--deal"><i class="fas fa-user-clock"></i>{{ $product->pending_stock_alerts_count }}</span>
                </div>
            @empty
                <div class="ad-empty py-4">Personne n'attend de produit pour l'instant.</div>
            @endforelse
        </div>
        <div class="ad-card">
            <div class="ad-card__head">
                <h2><i class="fas fa-triangle-exclamation"></i>Stock faible</h2>
                <a href="{{ route('admin.products.index', ['stock' => 'low']) }}" class="small fw-semibold text-decoration-none">Voir</a>
            </div>
            @forelse($lowStock as $product)
                <div class="d-flex align-items-center gap-3 px-3 py-2 border-bottom">
                    <img src="{{ $product->image_url }}" alt="" class="ad-thumb">
                    <a href="{{ route('admin.products.edit', $product) }}" class="flex-grow-1 fw-semibold text-decoration-none text-truncate">{{ $product->name }}</a>
                    <span class="ad-pill {{ $product->quantity <= 0 ? 'ad-pill--danger' : 'ad-pill--warn' }}">{{ $product->quantity <= 0 ? 'Épuisé' : $product->quantity . ' en stock' }}</span>
                </div>
            @empty
                <div class="ad-empty py-4">Tous les produits ont plus de 5 unités en stock.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
