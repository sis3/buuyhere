@extends('adminlte::page')

@section('title', 'Gestion des produits')

@section('content_header')
    <h1>Produits</h1>
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary float-right">
        <i class="fas fa-plus"></i> Nouveau produit
    </a>
    <br>
    <br>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            <div class="row">
                <div class="col-md-6">
                    <div class="btn-group">
                        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary {{ !request('featured') ? 'active' : '' }}">
                            Tous les produits
                        </a>
                        <a href="{{ route('admin.products.index', ['featured' => 1]) }}" class="btn btn-outline-warning {{ request('featured') == 1 ? 'active' : '' }}">
                            <i class="fas fa-star"></i> Produits phares
                        </a>
                    </div>
                </div>
                <div class="col-md-6">
                    <form action="{{ route('admin.products.index') }}" method="GET" class="float-right">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control" placeholder="Rechercher..." value="{{ request('search') }}">
                            <div class="input-group-append">
                                <button class="btn btn-outline-secondary" type="submit">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="card-body">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Image</th>
                        <th>Prix</th>
                        <th>Stock</th>
                        <th>Statut</th>
                        <th>Phare</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                    <tr>
                        <td>{{ $product->id }}</td>
                        <td>{{ $product->name }}</td>
                        <td>
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" width="50" class="img-thumbnail">
                        </td>
                        <td>{{ $product->formatted_price }}</td>
                        <td>
                            <span class="badge {{ $product->quantity > 10 ? 'badge-success' : ($product->quantity > 0 ? 'badge-warning' : 'badge-danger') }}">
                                {{ $product->quantity }}
                            </span>
                        </td>
                        <td>
                            @if($product->is_active)
                                <span class="badge badge-success">Actif</span>
                            @else
                                <span class="badge badge-danger">Inactif</span>
                            @endif
                            @if($product->is_coming_soon)
                                <span class="badge badge-info">Arrive bientôt</span>
                            @endif
                        </td>
                        <td>
                            <form action="{{ route('admin.products.toggle-featured', $product) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm {{ $product->is_featured ? 'btn-warning' : 'btn-outline-warning' }}">
                                    <i class="fas fa-star"></i>
                                </button>
                            </form>
                        </td>
                        <td>
                            <a href="{{ route('admin.products.show', $product) }}" class="btn btn-info btn-sm">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ce produit ?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center">Aucun produit trouvé</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            {{ $products->links() }}
        </div>
    </div>
@stop
