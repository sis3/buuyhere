@extends('admin.layouts.app')

@php
    $tabs = [
        ['Toutes', []],
        ['En attente', ['status' => 'pending']],
        ['En traitement', ['status' => 'processing']],
        ['Expédiées', ['status' => 'shipped']],
        ['Livrées', ['status' => 'delivered']],
        ['Terminées', ['status' => 'completed']],
        ['Annulées', ['status' => 'cancelled']],
        ['Sans compte', ['type' => 'guest']],
    ];
@endphp

@section('title', 'Commandes')
@section('page_title', 'Commandes')
@section('page_subtitle', $orders->total() . ' commande' . ($orders->total() > 1 ? 's' : '') . (request()->hasAny(['status', 'type', 'q']) ? ' avec ces filtres' : ''))
@section('page_actions')
    <a href="{{ route('admin.reports.sales') }}" class="btn btn-light"><i class="fas fa-chart-line me-1"></i>Statistiques</a>
    <a href="{{ route('admin.orders.create') }}" class="btn btn-primary"><i class="fas fa-plus me-1"></i>Nouvelle commande</a>
@endsection

@section('content')
<div class="ad-card">
    <div class="ad-card__head flex-wrap">
        <div class="ad-tabs">
            @foreach($tabs as [$label, $params])
                @php $isActive = $params ? collect($params)->every(fn ($v, $k) => request($k) === $v) : ! request('status') && ! request('type'); @endphp
                <a href="{{ route('admin.orders.index', $params) }}" class="ad-tab {{ $isActive ? 'is-active' : '' }}">{{ $label }}</a>
            @endforeach
        </div>
        <form method="GET" class="ad-search d-flex" style="background:var(--ad-paper);width:min(280px,100%)">
            @if(request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
            <i class="fas fa-magnifying-glass"></i>
            <input type="search" name="q" value="{{ request('q') }}" placeholder="N°, nom, téléphone, email" aria-label="Rechercher une commande">
        </form>
    </div>

    @if($orders->isEmpty())
        <div class="ad-empty"><i class="fas fa-inbox d-block"></i>Aucune commande ne correspond.</div>
    @else
        <div class="table-responsive">
            <table class="ad-table">
                <thead><tr><th>Commande</th><th>Client</th><th>Livraison</th><th>Articles</th><th class="text-end">Montant</th><th>Statut</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                @foreach($orders as $order)
                    <tr>
                        <td class="text-nowrap">
                            <a href="{{ route('admin.orders.show', $order) }}" class="fw-semibold text-decoration-none">{{ $order->order_number }}</a>
                            <div class="small ad-muted" title="{{ $order->created_at->format('d/m/Y H:i') }}">{{ $order->created_at->format('d/m/Y à H:i') }}</div>
                        </td>
                        <td>
                            <span class="fw-semibold">{{ $order->customer_display_name ?? $order->customer_name }}</span>
                            @if($order->is_guest)<span class="ad-pill ad-pill--muted ms-1">Sans compte</span>@endif
                            @if($order->customer_phone)
                                <div class="small"><a href="tel:{{ preg_replace('/\s+/', '', $order->customer_phone) }}" class="text-decoration-none">{{ $order->customer_phone }}</a></div>
                            @endif
                        </td>
                        <td class="small">{{ $order->delivery_city ?: '—' }}</td>
                        <td class="small ad-muted">{{ $order->items_count ?? $order->items()->count() }}</td>
                        <td class="text-end fw-semibold text-nowrap">{{ $order->formatted_total ?? \App\Support\Money::format($order->total_amount) }}</td>
                        <td>@include('admin.partials.order-status', ['status' => $order->status, 'label' => $order->status_label])</td>
                        <td class="text-end text-nowrap">
                            @if($order->customer_phone)
                                <a href="https://wa.me/{{ \App\Services\StockAlertService::normalizePhone($order->customer_phone) }}?text={{ rawurlencode('Bonjour ' . $order->customer_name . ', ici buyhere au sujet de votre commande ' . $order->order_number . '.') }}" target="_blank" rel="noopener" class="btn btn-light btn-icon btn-sm" title="Écrire sur WhatsApp" aria-label="WhatsApp"><i class="fab fa-whatsapp" style="color:#1FAF5A"></i></a>
                            @endif
                            <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-light btn-sm">Ouvrir</a>
                            <a href="{{ route('admin.orders.edit', $order) }}" class="btn btn-light btn-icon btn-sm" title="Modifier" aria-label="Modifier"><i class="fas fa-pen"></i></a>
                            <form action="{{ route('admin.orders.destroy', $order) }}" method="POST" class="d-inline" data-confirm="Supprimer la commande {{ $order->order_number }} ? Les produits seront remis en stock.">
                                @csrf @method('DELETE')
                                <button class="btn btn-light btn-icon btn-sm text-danger" title="Supprimer" aria-label="Supprimer"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        @if($orders->hasPages())
            <div class="p-3 border-top d-flex justify-content-center">{{ $orders->links('pagination::bootstrap-5') }}</div>
        @endif
    @endif
</div>
@endsection
