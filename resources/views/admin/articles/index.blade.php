@extends('admin.layouts.app')

@section('title', 'Gestion des articles')

@section('content_header')
    <h1>Articles</h1>
    <a href="{{ route('admin.articles.create') }}" class="btn btn-primary float-right">
        <i class="fas fa-plus"></i> Nouvel article
    </a>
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
                        <th>Titre</th>
                        <th>Auteur</th>
                        <th>Image</th>
                        <th>Statut</th>
                        <th>Créé le</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($articles as $article)
                    <tr>
                        <td>{{ $article->id }}</td>
                        <td>{{ $article->title }}</td>
                        <td>{{ $article->user->name }}</td>
                        <td>
                            @if($article->image)
                                <img src="{{ $article->image_url }}" alt="{{ $article->title }}" width="50" class="img-thumbnail">
                            @endif
                        </td>
                        <td>
                            @if($article->published)
                                <span class="badge badge-success">Publié</span>
                            @else
                                <span class="badge badge-warning">Brouillon</span>
                            @endif
                        </td>
                        <td>{{ $article->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <a href="{{ route('admin.articles.show', $article) }}" class="btn btn-info btn-sm">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('admin.articles.edit', $article) }}" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.articles.destroy', $article) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer cet article ?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">Aucun article trouvé</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            {{ $articles->links() }}
        </div>
    </div>
@stop
