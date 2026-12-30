@extends('admin.layouts.app')

@section('title', 'Client : ' . $customer->name)

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-user"></i> {{ $customer->name }}</h1>
        <a href="{{ route('admin.customers.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Liste des clients</a>
    </div>
@stop

@section('content')
    @include('admin.partials.flash')

    <div class="row">
        <div class="col-lg-4">
            <div class="card card-info">
                <div class="card-header"><h3 class="card-title">Coordonnées</h3></div>
                <div class="card-body">
                    <p class="mb-2"><i class="fas fa-envelope mr-2 text-muted"></i><a href="mailto:{{ $customer->email }}">{{ $customer->email }}</a>
                        @if($customer->email_verified_at)<span class="badge badge-success">vérifié</span>@endif</p>
                    <p class="mb-2"><i class="fas fa-phone mr-2 text-muted"></i>
                        @if($customer->phone)
                            <a href="tel:{{ preg_replace('/\s+/', '', $customer->phone) }}">{{ $customer->phone }}</a>
                            &middot; <a target="_blank" href="https://wa.me/{{ preg_replace('/\D+/', '', $customer->phone) }}"><i class="fab fa-whatsapp"></i> WhatsApp</a>
                        @else — @endif
                    </p>
                    <p class="mb-2"><i class="fas fa-map-marker-alt mr-2 text-muted"></i>
                        {{ trim(($customer->address ?: '') . ($customer->city ? ', ' . $customer->city : '')) ?: '—' }}</p>
                    <hr>
                    <p class="mb-0 small text-muted">Compte créé le {{ $customer->created_at ? $customer->created_at->format('d/m/Y à H:i') : '—' }}</p>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h3 class="card-title">Résumé</h3></div>
                <div class="card-body">
                    <table class="table table-sm mb-0">
                        <tr><th>Commandes (hors annulées)</th><td class="text-right">{{ $summary['orders'] }}</td></tr>
                        <tr><th>Total dépensé</th><td class="text-right">{{ \App\Support\Money::format($summary['spent']) }}</td></tr>
                        <tr><th>Dernière commande</th><td class="text-right">{{ $summary['last_order'] ? $summary['last_order']->format('d/m/Y') : '—' }}</td></tr>
                    </table>
                </div>
            </div>

            <form action="{{ route('admin.customers.destroy', $customer) }}" method="POST"
                  onsubmit="return confirm('Supprimer ce compte ? Les commandes seront conservées.')">
                @csrf
                @method('DELETE')
                <button class="btn btn-outline-danger btn-block"><i class="fas fa-trash"></i> Supprimer ce compte</button>
            </form>
        </div>

        <div class="col-lg-8">
            <div class="card">
                <div class="card-header"><h3 class="card-title">Commandes</h3></div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover text-nowrap">
                        <thead>
                            <tr><th>N°</th><th>Date</th><th>Articles</th><th class="text-right">Total</th><th>Statut</th><th></th></tr>
                        </thead>
                        <tbody>
                            @forelse($orders as $order)
                                <tr>
                                    <td>{{ $order->order_number }}</td>
                                    <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                    <td>{{ $order->items_count }}</td>
                                    <td class="text-right">{{ $order->formatted_total }}</td>
                                    <td>{!! $order->status_badge !!}</td>
                                    <td><a href="{{ route('admin.orders.show', $order) }}" class="btn btn-info btn-sm"><i class="fas fa-eye"></i></a></td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="text-center py-4 text-muted">Ce client n'a pas encore passé de commande.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@stop
