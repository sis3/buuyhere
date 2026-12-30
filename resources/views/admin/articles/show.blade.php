@extends('admin.layouts.app')

@section('title', $article->title)

@section('content_header')
    <h1>{{ $article->title }}</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    @if($article->image)
                        <img src="{{ $article->image_url }}" alt="{{ $article->title }}" class="img-fluid mb-3">
                    @endif

                    <div class="content">
                        {!! $article->content !!}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Informations</h3>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th>Auteur</th>
                            <td>{{ $article->user->name }}</td>
                        </tr>
                        <tr>
                            <th>Statut</th>
                            <td>
                                @if($article->published)
                                    <span class="badge badge-success">Publié</span>
                                @else
                                    <span class="badge badge-warning">Brouillon</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Créé le</th>
                            <td>{{ $article->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                        <tr>
                            <th>Modifié le</th>
                            <td>{{ $article->updated_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    </table>

                    <div class="btn-group w-100">
                        <a href="{{ route('admin.articles.edit', $article) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Modifier
                        </a>
                        <form action="{{ route('admin.articles.destroy', $article) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Supprimer cet article ?')">
                                <i class="fas fa-trash"></i> Supprimer
                            </button>
                        </form>
                        <a href="{{ route('admin.articles.index') }}" class="btn btn-secondary">
                            <i class="fas fa-list"></i> Liste
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop
