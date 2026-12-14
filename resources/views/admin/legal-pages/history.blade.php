@extends('adminlte::page')

@section('title', 'Historique - ' . $page->title)

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>
            <i class="fas fa-history me-2"></i>
            Historique des versions - {{ $page->title }}
        </h1>
        <a href="{{ route('admin.legal-pages.edit', $page->type) }}" class="btn btn-primary">
            <i class="fas fa-arrow-left"></i> Retour à l'édition
        </a>
    </div>
@stop

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Versions précédentes</h3>
                    <div class="card-tools">
                        <span class="badge bg-primary">Version actuelle: {{ $page->version }}</span>
                    </div>
                </div>

                <div class="card-body p-0">
                    <div class="timeline">
                        <!-- Version actuelle -->
                        <div class="time-label">
                            <span class="bg-success">Actuelle</span>
                        </div>
                        <div>
                            <i class="fas fa-file bg-success"></i>
                            <div class="timeline-item">
                                <span class="time">
                                    <i class="fas fa-clock"></i>
                                    {{ $page->last_modified_at ? $page->last_modified_at->format('d/m/Y H:i') : $page->created_at->format('d/m/Y H:i') }}
                                </span>
                                <h3 class="timeline-header">
                                    <span class="badge bg-info">v{{ $page->version }}</span>
                                    {{ $page->title }}
                                </h3>
                                <div class="timeline-body">
                                    <div class="row">
                                        <div class="col-md-8">
                                            <strong>Modifié par:</strong>
                                            {{ $page->modifier->name ?? 'Système' }}<br>
                                            <strong>Statut:</strong>
                                            @if($page->isPublished())
                                                <span class="badge bg-success">Publié</span>
                                            @else
                                                <span class="badge bg-warning">Brouillon</span>
                                            @endif
                                        </div>
                                        <div class="col-md-4 text-right">
                                            <a href="{{ route('admin.legal-pages.edit', $page->type) }}"
                                               class="btn btn-sm btn-primary">
                                                <i class="fas fa-edit"></i> Modifier
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Historique -->
                        @if($histories->count() > 0)
                            <div class="time-label mt-4">
                                <span class="bg-secondary">Historique</span>
                            </div>

                            @foreach($histories as $history)
                                <div>
                                    <i class="fas fa-history bg-secondary"></i>
                                    <div class="timeline-item">
                                        <span class="time">
                                            <i class="fas fa-clock"></i>
                                            {{ $history->created_at->format('d/m/Y H:i') }}
                                        </span>
                                        <h3 class="timeline-header">
                                            <span class="badge bg-secondary">v{{ $history->version }}</span>
                                            {{ $history->title }}
                                        </h3>
                                        <div class="timeline-body">
                                            <div class="row">
                                                <div class="col-md-8">
                                                    <strong>Modifié par:</strong>
                                                    {{ $history->modifier->name ?? 'Système' }}<br>

                                                    @if($history->change_note)
                                                        <strong>Note:</strong>
                                                        {{ $history->change_note }}<br>
                                                    @endif

                                                    <small class="text-muted">
                                                        Version sauvegardée le {{ $history->created_at->format('d/m/Y à H:i') }}
                                                    </small>
                                                </div>
                                                <div class="col-md-4 text-right">
                                                    <button type="button"
                                                            class="btn btn-sm btn-warning"
                                                            onclick="confirmRestore({{ $history->version }})">
                                                        <i class="fas fa-undo"></i> Restaurer
                                                    </button>
                                                    <button type="button"
                                                            class="btn btn-sm btn-info"
                                                            onclick="previewVersion({{ $history->version }})">
                                                        <i class="fas fa-eye"></i> Aperçu
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>

                @if($histories->hasPages())
                    <div class="card-footer">
                        {{ $histories->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<form id="restoreForm" method="POST" style="display: none;">
    @csrf
</form>

@push('js')
<script>
    function confirmRestore(version) {
        Swal.fire({
            title: 'Restaurer cette version ?',
            text: `Êtes-vous sûr de vouloir restaurer la version ${version} ? La version actuelle (v{{ $page->version }}) sera sauvegardée dans l'historique.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Oui, restaurer',
            cancelButtonText: 'Annuler'
        }).then((result) => {
            if (result.isConfirmed) {
                let form = $('#restoreForm');
                form.attr('action', '{{ route("admin.legal-pages.restore", [$page->type, ":version"]) }}'.replace(':version', version));
                form.submit();
            }
        });
    }

    function previewVersion(version) {
        // Implémenter l'aperçu d'une version spécifique
        Swal.fire({
            title: 'Version ' + version,
            html: 'Chargement de l\'aperçu...',
            showConfirmButton: false,
            allowOutsideClick: false
        });

        // Rediriger vers une page d'aperçu avec le paramètre version
        window.open('{{ route("admin.legal-pages.preview", $page->type) }}?version=' + version, '_blank');
    }
</script>
@endpush
@endsection
