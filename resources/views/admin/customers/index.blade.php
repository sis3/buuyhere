@extends('admin.layouts.app')

@section('title', 'Clients')

@section('content_header')
    <h1><i class="fas fa-user-friends"></i> Clients</h1>
@stop

@section('content')
    @include('admin.partials.flash')

    <div class="row">
        <div class="col-md-4 col-sm-6">
            <div class="small-box bg-info">
                <div class="inner"><h3>{{ $stats['total'] }}</h3><p>Comptes clients</p></div>
                <div class="icon"><i class="fas fa-users"></i></div>
            </div>
        </div>
        <div class="col-md-4 col-sm-6">
            <div class="small-box bg-success">
                <div class="inner"><h3>{{ $stats['this_month'] }}</h3><p>Inscrits ce mois-ci</p></div>
                <div class="icon"><i class="fas fa-user-plus"></i></div>
            </div>
        </div>
        <div class="col-md-4 col-sm-12">
            <div class="small-box bg-warning">
                <div class="inner"><h3>{{ $stats['with_orders'] }}</h3><p>Ont déjà commandé</p></div>
                <div class="icon"><i class="fas fa-shopping-basket"></i></div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div class="d-flex flex-wrap justify-content-between align-items-center">
                <div class="btn-group mb-2">
                    <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-secondary {{ ! request('with_orders') ? 'active' : '' }}">Tous</a>
                    <a href="{{ route('admin.customers.index', ['with_orders' => 1]) }}" class="btn btn-outline-warning {{ request('with_orders') ? 'active' : '' }}">Ayant commandé</a>
                </div>
                <form method="GET" class="form-inline mb-2">
                    @if(request('with_orders'))<input type="hidden" name="with_orders" value="1">@endif
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control mr-2" placeholder="Nom, email, téléphone, ville...">
                    <button class="btn btn-primary"><i class="fas fa-search"></i></button>
                </form>
            </div>
        </div>

        <div class="card-body table-responsive p-0">
            <table class="table table-hover text-nowrap">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Téléphone</th>
                        <th>Ville</th>
                        <th class="text-center">Commandes</th>
                        <th class="text-right">Total dépensé</th>
                        <th>Inscrit le</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $customer)
                        <tr>
                            <td><strong>{{ $customer->name }}</strong></td>
                            <td><a href="mailto:{{ $customer->email }}">{{ $customer->email }}</a></td>
                            <td>
                                @if($customer->phone)
                                    <a href="tel:{{ preg_replace('/\s+/', '', $customer->phone) }}">{{ $customer->phone }}</a>
                                @else — @endif
                            </td>
                            <td>{{ $customer->city ?: '—' }}</td>
                            <td class="text-center">{{ $customer->orders_count }}</td>
                            <td class="text-right">{{ \App\Support\Money::format($customer->total_spent ?? 0) }}</td>
                            <td>{{ $customer->created_at ? $customer->created_at->format('d/m/Y') : '—' }}</td>
                            <td>
                                <a href="{{ route('admin.customers.show', $customer) }}" class="btn btn-info btn-sm" title="Voir la fiche"><i class="fas fa-eye"></i></a>
                                <form action="{{ route('admin.customers.destroy', $customer) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Supprimer le compte"
                                            onclick="return confirm('Supprimer le compte de {{ e($customer->name) }} ? Ses commandes seront conservées.')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center py-4">Aucun client trouvé</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer">{{ $customers->links() }}</div>
    </div>
@stop
