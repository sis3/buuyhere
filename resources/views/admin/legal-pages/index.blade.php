@extends('admin.layouts.app')

@section('title', 'Pages légales | buyhere')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-file-contract me-2"></i>Pages légales</h1>
    </div>
@stop

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Gestion des pages légales</h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.legal-pages.settings') }}" class="btn btn-sm btn-outline-secondary">
                            <i class="fas fa-cog"></i> Paramètres
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row">
                        <!-- Politique de confidentialité -->
                        <div class="col-md-6 mb-4">
                            <div class="card h-100">
                                <div class="card-header bg-primary text-white">
                                    <h5 class="mb-0">
                                        <i class="fas fa-shield-alt me-2"></i>
                                        Politique de confidentialité
                                    </h5>
                                </div>
                                <div class="card-body">
                                    @php $privacy = $pages->where('type', 'privacy_policy')->first(); @endphp
                                    @if($privacy)
                                        <div class="mb-3">
                                            <strong>Version :</strong>
                                            <span class="badge bg-info">{{ $privacy->version }}</span>
                                            @if($privacy->isPublished())
                                                <span class="badge bg-success ms-2">Publié</span>
                                            @else
                                                <span class="badge bg-warning ms-2">Brouillon</span>
                                            @endif
                                        </div>
                                        <p class="text-muted small mb-3">
                                            <i class="fas fa-calendar me-1"></i> Dernière modif :
                                            {{ $privacy->last_modified_at ? $privacy->last_modified_at->format('d/m/Y H:i') : 'Jamais' }}
                                            @if($privacy->modifier)
                                                <br><i class="fas fa-user me-1"></i> Par : {{ $privacy->modifier->name }}
                                            @endif
                                        </p>
                                        <p class="mb-0">{{ $privacy->excerpt }}</p>
                                    @else
                                        <p class="text-muted">Page non configurée</p>
                                    @endif
                                </div>
                                <div class="card-footer">
                                    <a href="{{ route('admin.legal-pages.edit', 'privacy_policy') }}"
                                       class="btn btn-primary btn-sm">
                                        <i class="fas fa-edit"></i> Modifier
                                    </a>
                                    <a href="{{ route('admin.legal-pages.history', 'privacy_policy') }}"
                                       class="btn btn-outline-secondary btn-sm">
                                        <i class="fas fa-history"></i> Historique
                                    </a>
                                    <a href="{{ route('privacy.policy') }}" target="_blank"
                                       class="btn btn-outline-info btn-sm">
                                        <i class="fas fa-external-link-alt"></i> Voir
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Conditions d'utilisation -->
                        <div class="col-md-6 mb-4">
                            <div class="card h-100">
                                <div class="card-header bg-success text-white">
                                    <h5 class="mb-0">
                                        <i class="fas fa-file-contract me-2"></i>
                                        Conditions d'utilisation
                                    </h5>
                                </div>
                                <div class="card-body">
                                    @php $terms = $pages->where('type', 'terms_of_use')->first(); @endphp
                                    @if($terms)
                                        <div class="mb-3">
                                            <strong>Version :</strong>
                                            <span class="badge bg-info">{{ $terms->version }}</span>
                                            @if($terms->isPublished())
                                                <span class="badge bg-success ms-2">Publié</span>
                                            @else
                                                <span class="badge bg-warning ms-2">Brouillon</span>
                                            @endif
                                        </div>
                                        <p class="text-muted small mb-3">
                                            <i class="fas fa-calendar me-1"></i> Dernière modif :
                                            {{ $terms->last_modified_at ? $terms->last_modified_at->format('d/m/Y H:i') : 'Jamais' }}
                                            @if($terms->modifier)
                                                <br><i class="fas fa-user me-1"></i> Par : {{ $terms->modifier->name }}
                                            @endif
                                        </p>
                                        <p class="mb-0">{{ $terms->excerpt }}</p>
                                    @else
                                        <p class="text-muted">Page non configurée</p>
                                    @endif
                                </div>
                                <div class="card-footer">
                                    <a href="{{ route('admin.legal-pages.edit', 'terms_of_use') }}"
                                       class="btn btn-success btn-sm">
                                        <i class="fas fa-edit"></i> Modifier
                                    </a>
                                    <a href="{{ route('admin.legal-pages.history', 'terms_of_use') }}"
                                       class="btn btn-outline-secondary btn-sm">
                                        <i class="fas fa-history"></i> Historique
                                    </a>
                                    <a href="{{ route('terms.of.use') }}" target="_blank"
                                       class="btn btn-outline-info btn-sm">
                                        <i class="fas fa-external-link-alt"></i> Voir
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@stop
