@extends('admin.layouts.app')

@section('title', 'Aperçu - ' . $preview->title)

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Aperçu : {{ $preview->title }}</h1>
        <div>
            <a href="{{ route('admin.legal-pages.history', $page->type) }}" class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-history"></i> Historique
            </a>
            <a href="{{ route('admin.legal-pages.edit', $page->type) }}" class="btn btn-sm btn-primary">
                <i class="fas fa-edit"></i> Modifier
            </a>
        </div>
    </div>
@stop

@section('content')
    @include('admin.partials.flash')
    <div class="alert {{ $isCurrent ? 'alert-info' : 'alert-warning' }}">
        @if($isCurrent)
            Version actuelle (v{{ $preview->version }}) —
            {{ $page->isPublished() ? 'publiée sur le site.' : "non publiée : les visiteurs ne la voient pas." }}
        @else
            Ancienne version (v{{ $preview->version }}) : elle n'est pas en ligne. La version actuelle est la v{{ $page->version }}.
        @endif
    </div>

    <div class="card">
        <div class="card-body">
            @if($preview->summary)
                <p class="lead text-muted">{{ $preview->summary }}</p>
                <hr>
            @endif
            {{-- Contenu saisi par l'administrateur (éditeur HTML) --}}
            {!! $preview->content !!}
        </div>
    </div>
@stop
