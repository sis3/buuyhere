@extends('adminlte::page')

@section('title', 'Modifier : ' . $page->title)

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Modifier : {{ $page->title }} <small class="text-muted">v{{ $page->version }}</small></h1>
        <div>
            <a href="{{ route('admin.legal-pages.preview', $page->type) }}" target="_blank" class="btn btn-sm btn-info"><i class="fas fa-eye"></i> Aperçu</a>
            <a href="{{ route('admin.legal-pages.history', $page->type) }}" class="btn btn-sm btn-outline-secondary"><i class="fas fa-history"></i> Historique</a>
        </div>
    </div>
@stop

@section('content')
    @include('admin.partials.flash')

    <form action="{{ route('admin.legal-pages.update', $page->type) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <div class="form-group">
                            <label for="title">Titre *</label>
                            <input type="text" name="title" id="title" maxlength="255" required
                                   class="form-control @error('title') is-invalid @enderror"
                                   value="{{ old('title', $page->title) }}">
                            @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="form-group">
                            <label for="summary">Résumé <small class="text-muted">(500 caractères max, facultatif)</small></label>
                            <textarea name="summary" id="summary" rows="2" maxlength="500"
                                      class="form-control @error('summary') is-invalid @enderror">{{ old('summary', $page->summary) }}</textarea>
                            @error('summary')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="form-group mb-0">
                            <label for="content">Contenu *</label>
                            <textarea name="content" id="content" rows="18"
                                      class="form-control @error('content') is-invalid @enderror">{{ old('content', $page->content) }}</textarea>
                            @error('content')<div class="text-danger small">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card card-primary">
                    <div class="card-header"><h3 class="card-title">Publication</h3></div>
                    <div class="card-body">
                        <div class="form-group">
                            <label for="status">Statut *</label>
                            <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
                                @php $currentStatus = old('status', $page->isPublished() ? 'published' : 'draft'); @endphp
                                <option value="published" {{ $currentStatus === 'published' ? 'selected' : '' }}>Publiée (visible sur le site)</option>
                                <option value="draft" {{ $currentStatus === 'draft' ? 'selected' : '' }}>Brouillon (masquée)</option>
                            </select>
                            @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="form-group">
                            <label for="change_note">Note de modification <small class="text-muted">(gardée dans l'historique)</small></label>
                            <input type="text" name="change_note" id="change_note" maxlength="500"
                                   class="form-control" value="{{ old('change_note') }}" placeholder="Ex : mise à jour des durées de conservation">
                        </div>

                        <button type="submit" class="btn btn-primary btn-block"><i class="fas fa-save"></i> Enregistrer</button>
                        <a href="{{ route('admin.legal-pages.index') }}" class="btn btn-secondary btn-block">Annuler</a>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header"><h3 class="card-title">Référencement (SEO)</h3></div>
                    <div class="card-body">
                        <div class="form-group">
                            <label for="meta_title">Titre SEO <small class="text-muted">(70 max)</small></label>
                            <input type="text" name="meta_title" id="meta_title" maxlength="70"
                                   class="form-control @error('meta_title') is-invalid @enderror" value="{{ old('meta_title', $page->meta_title) }}">
                            @error('meta_title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-group">
                            <label for="meta_description">Description SEO <small class="text-muted">(160 max)</small></label>
                            <textarea name="meta_description" id="meta_description" rows="3" maxlength="160"
                                      class="form-control @error('meta_description') is-invalid @enderror">{{ old('meta_description', $page->meta_description) }}</textarea>
                            @error('meta_description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-group mb-0">
                            <label for="meta_keywords">Mots-clés</label>
                            <input type="text" name="meta_keywords" id="meta_keywords" maxlength="255"
                                   class="form-control @error('meta_keywords') is-invalid @enderror" value="{{ old('meta_keywords', $page->meta_keywords) }}">
                            @error('meta_keywords')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body small text-muted">
                        Dernière modification :
                        {{ $page->last_modified_at ? $page->last_modified_at->format('d/m/Y H:i') : '—' }}
                        @if($page->modifier) par {{ $page->modifier->name }} @endif
                        <br>Chaque enregistrement crée une nouvelle version restaurable depuis l'historique.
                    </div>
                </div>
            </div>
        </div>
    </form>
@stop

@push('js')
    {{-- Éditeur riche : si le script ne se charge pas (hors ligne), le champ reste un simple champ texte HTML --}}
    <script src="https://cdn.tiny.cloud/1/{{ config('services.tinymce.key') ?: 'no-api-key' }}/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
    <script>
        if (window.tinymce) {
            tinymce.init({
                selector: '#content',
                height: 520,
                menubar: false,
                plugins: 'link lists table code autolink',
                toolbar: 'undo redo | blocks | bold italic underline | bullist numlist | link table | code',
                language: 'fr_FR',
                setup: function (editor) {
                    // garde le textarea à jour pour l'envoi du formulaire
                    editor.on('change keyup', function () { editor.save(); });
                }
            });
        }
    </script>
@endpush
