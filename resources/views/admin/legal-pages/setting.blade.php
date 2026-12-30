@extends('admin.layouts.app')

@section('title', 'Paramètres des pages légales')

@section('content_header')
    <h1><i class="fas fa-cog"></i> Paramètres des pages légales</h1>
@stop

@section('content')
    @include('admin.partials.flash')
    <div class="card">
        <div class="card-header"><h3 class="card-title">État des pages</h3></div>
        <div class="card-body table-responsive p-0">
            <table class="table table-hover text-nowrap">
                <thead>
                    <tr>
                        <th>Page</th>
                        <th>Version</th>
                        <th>Statut</th>
                        <th>Dernière modification</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pages as $page)
                        @php
                            $publicUrl = ['privacy_policy' => route('privacy.policy'), 'terms_of_use' => route('terms.of.use')][$page->type] ?? null;
                        @endphp
                        <tr>
                            <td>{{ $page->title }}</td>
                            <td>v{{ $page->version }}</td>
                            <td>
                                @if($page->isPublished())
                                    <span class="badge badge-success">Publiée</span>
                                @else
                                    <span class="badge badge-warning">Non publiée</span>
                                @endif
                            </td>
                            <td>{{ $page->last_modified_at ? $page->last_modified_at->format('d/m/Y H:i') : '—' }}</td>
                            <td>
                                <a href="{{ route('admin.legal-pages.edit', $page->type) }}" class="btn btn-sm btn-primary"><i class="fas fa-edit"></i> Modifier</a>
                                <a href="{{ route('admin.legal-pages.preview', $page->type) }}" class="btn btn-sm btn-info"><i class="fas fa-eye"></i> Aperçu</a>
                                <a href="{{ route('admin.legal-pages.history', $page->type) }}" class="btn btn-sm btn-outline-secondary"><i class="fas fa-history"></i> Historique</a>
                                @if($publicUrl)
                                    <a href="{{ $publicUrl }}" target="_blank" class="btn btn-sm btn-outline-success"><i class="fas fa-external-link-alt"></i> Voir en ligne</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4">
                                Aucune page légale n'est installée. Lancez
                                <code>php artisan db:seed --class=LegalPagesSeeder</code>.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><h3 class="card-title">Éditeur de texte</h3></div>
        <div class="card-body">
            La clé de l'éditeur riche (TinyMCE) se règle dans le fichier <code>.env</code> :
            <code>TINYMCE_API_KEY=votre_clé</code>.
        </div>
    </div>
@stop
