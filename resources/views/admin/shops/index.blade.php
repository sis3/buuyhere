@extends('admin.layouts.app')

@section('title', 'Gestion des boutiques')

@section('content_header')
    <h1>Boutiques</h1>
    <div class="float-right">
        <a href="{{ route('admin.shops.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Nouvelle boutique
        </a>
    </div>
    <br>
    <br>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Image</th>
                        <th>Adresse</th>
                        <th>Téléphone</th>
                        <th>Horaires</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($shops as $shop)
                    <tr>
                        <td>{{ $shop->id }}</td>
                        <td>{{ $shop->name }}</td>
                        <td>
                            @if($shop->image_url)
                                <img src="{{ $shop->image_url }}" alt="{{ $shop->name }}" width="50" class="img-thumbnail">
                            @endif
                        </td>
                        <td>
                            {{ $shop->city }}<br>
                            <small class="text-muted">{{ $shop->postal_code }}</small>
                        </td>
                        <td>{{ $shop->phone ?? '-' }}</td>
                        <td>
                            @if($shop->opening_hours)
                                <small>{{ $shop->opening_hours }}</small><br>
                                <small class="text-muted">{{ $shop->opening_days_formatted }}</small>
                            @else
                                <span class="text-muted">Non défini</span>
                            @endif
                        </td>
                        <td>
                            @if($shop->is_active)
                                <span class="badge badge-success">Active</span>
                            @else
                                <span class="badge badge-danger">Inactive</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.shops.show', $shop) }}" class="btn btn-info btn-sm">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('admin.shops.edit', $shop) }}" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.shops.destroy', $shop) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer cette boutique ?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center">Aucune boutique trouvée</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            {{ $shops->links() }}
        </div>
    </div>
@stop
