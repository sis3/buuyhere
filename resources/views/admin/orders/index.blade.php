@extends('adminlte::page')

@section('title', 'Gestion des commandes')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Commandes</h1>
        <div>
            <a href="{{ route('admin.reports.sales') }}" class="btn btn-outline-info"><i class="fas fa-chart-bar"></i> Statistiques</a>
            <a href="{{ route('admin.orders.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Nouvelle commande</a>
        </div>
    </div>
@stop

@section('content')
    @include('admin.partials.flash')
    <div class="card">
        <div class="card-header">
            <div class="d-flex flex-wrap justify-content-between align-items-center">
                <div class="btn-group mb-2">
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary {{ !request('status') && !request('type') ? 'active' : '' }}">Toutes</a>
                    <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" class="btn btn-outline-warning {{ request('status') == 'pending' ? 'active' : '' }}">En attente</a>
                    <a href="{{ route('admin.orders.index', ['status' => 'processing']) }}" class="btn btn-outline-info {{ request('status') == 'processing' ? 'active' : '' }}">En traitement</a>
                    <a href="{{ route('admin.orders.index', ['status' => 'completed']) }}" class="btn btn-outline-success {{ request('status') == 'completed' ? 'active' : '' }}">Terminées</a>
                    <a href="{{ route('admin.orders.index', ['status' => 'cancelled']) }}" class="btn btn-outline-danger {{ request('status') == 'cancelled' ? 'active' : '' }}">Annulées</a>
                    <a href="{{ route('admin.orders.index', ['type' => 'guest']) }}" class="btn btn-outline-dark {{ request('type') == 'guest' ? 'active' : '' }}">Sans compte</a>
                </div>
                <form method="GET" class="form-inline mb-2">
                    @if(request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control mr-2" placeholder="N°, nom, téléphone...">
                    <button class="btn btn-primary"><i class="fas fa-search"></i></button>
                </form>
            </div>
        </div>

        <div class="card-body table-responsive p-0">
            <table class="table table-hover text-nowrap">
                <thead>
                    <tr>
                        <th>N° Commande</th>
                        <th>Client</th>
                        <th>Téléphone</th>
                        <th>Ville</th>
                        <th>Montant</th>
                        <th>Statut</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td>{{ $order->order_number }}</td>
                            <td>
                                {{ $order->customer_display_name }}
                                @if($order->is_guest)<span class="badge badge-secondary">Sans compte</span>@endif
                            </td>
                            <td>
                                @if($order->customer_phone)
                                    <a href="tel:{{ preg_replace('/\s+/', '', $order->customer_phone) }}">{{ $order->customer_phone }}</a>
                                @else — @endif
                            </td>
                            <td>{{ $order->delivery_city ?: '—' }}</td>
                            <td>{{ $order->formatted_total }}</td>
                            <td>{!! $order->status_badge !!}</td>
                            <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-info btn-sm" title="Voir"><i class="fas fa-eye"></i></a>
                                <a href="{{ route('admin.orders.edit', $order) }}" class="btn btn-warning btn-sm" title="Modifier"><i class="fas fa-edit"></i></a>
                                <form action="{{ route('admin.orders.destroy', $order) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer cette commande ? Les produits seront remis en stock.')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center py-4">Aucune commande trouvée</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer">{{ $orders->links() }}</div>
    </div>
@stop
