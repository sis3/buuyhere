@extends('adminlte::page')

@section('title', 'Détails du produit')

@section('content_header')
    <h1>
        <a href="{{ route('admin.products.index') }}" class="btn btn-link">
            <i class="fas fa-arrow-left"></i>
        </a>
        Détails du produit
        <span class="float-right">
            <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-warning">
                <i class="fas fa-edit"></i> Modifier
            </a>
        </span>
    </h1>
@stop

@section('content')
    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body text-center">
                    @if($product->image)
                        <img src="{{ $product->image_url }}"
                             alt="{{ $product->name }}"
                             class="img-fluid rounded mb-3"
                             style="max-height: 300px; object-fit: contain;">
                    @else
                        <div class="bg-light rounded d-flex align-items-center justify-content-center mb-3"
                             style="height: 300px;">
                            <i class="fas fa-box-open fa-5x text-muted"></i>
                        </div>
                    @endif

                    <div class="mt-3">
                        <span class="badge {{ $product->is_active ? 'badge-success' : 'badge-danger' }} p-2">
                            {{ $product->is_active ? 'Actif' : 'Inactif' }}
                        </span>

                        @if($product->is_featured)
                            <span class="badge badge-warning p-2">
                                <i class="fas fa-star"></i> Produit phare
                            </span>
                        @endif

                        @if($product->is_coming_soon)
                            <span class="badge badge-info p-2">
                                <i class="fas fa-clock"></i> Arrive bientôt
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="card-title mb-0">Statistiques</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6">
                            <div class="border rounded p-3">
                                <h3 class="text-primary">{{ $product->quantity }}</h3>
                                <small class="text-muted">En stock</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="border rounded p-3">
                                <h3 class="text-success">{{ $product->formatted_price }}</h3>
                                <small class="text-muted">Prix</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Informations du produit</h5>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th width="30%">ID</th>
                            <td>{{ $product->id }}</td>
                        </tr>
                        <tr>
                            <th>Nom</th>
                            <td>{{ $product->name }}</td>
                        </tr>
                        <tr>
                            <th>Slug</th>
                            <td><code>{{ $product->slug }}</code></td>
                        </tr>
                        <tr>
                            <th>Description</th>
                            <td>{!! nl2br(e($product->description)) !!}</td>
                        </tr>
                        <tr>
                            <th>Prix</th>
                            <td><strong>{{ $product->formatted_price }}</strong></td>
                        </tr>
                        <tr>
                            <th>Quantité en stock</th>
                            <td>
                                <span class="badge {{ $product->quantity > 10 ? 'badge-success' : ($product->quantity > 0 ? 'badge-warning' : 'badge-danger') }}">
                                    {{ $product->quantity }} unité(s)
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>Statut</th>
                            <td>
                                @if($product->is_active)
                                    <span class="badge badge-success">Actif</span>
                                @else
                                    <span class="badge badge-danger">Inactif</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Produit phare</th>
                            <td>
                                @if($product->is_featured)
                                    <span class="badge badge-warning">Oui</span>
                                @else
                                    <span class="badge badge-secondary">Non</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Créé le</th>
                            <td>{{ $product->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                        <tr>
                            <th>Mis à jour le</th>
                            <td>{{ $product->updated_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="card-title mb-0">Actions</h5>
                </div>
                <div class="card-body">
                    <div class="btn-group" role="group">
                        <a href="{{ route('admin.products.edit', $product) }}"
                           class="btn btn-warning">
                            <i class="fas fa-edit"></i> Modifier
                        </a>

                        <form action="{{ route('admin.products.toggle-featured', $product) }}"
                              method="POST"
                              class="d-inline">
                            @csrf
                            <button type="submit"
                                    class="btn {{ $product->is_featured ? 'btn-secondary' : 'btn-outline-warning' }}">
                                @if($product->is_featured)
                                    <i class="fas fa-star"></i> Retirer des produits phares
                                @else
                                    <i class="far fa-star"></i> Mettre en avant
                                @endif
                            </button>
                        </form>

                        <form action="{{ route('admin.products.destroy', $product) }}"
                              method="POST"
                              class="d-inline"
                              onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ? Cette action est irréversible.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash"></i> Supprimer
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
    <style>
        .table th {
            background-color: #f8f9fa;
            font-weight: 600;
        }
        .card {
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        }
    </style>
@stop

@section('js')
    <script>
        $(document).ready(function() {
            // Confirmation avant suppression
            $('form[onsubmit]').submit(function() {
                return confirm('Êtes-vous sûr de vouloir effectuer cette action ?');
            });
        });
    </script>
@stop
