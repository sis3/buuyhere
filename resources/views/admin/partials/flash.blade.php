{{-- Messages de confirmation / d'erreur de l'administration (affichés une seule fois par page) --}}
@once
    @foreach(['success' => 'success', 'error' => 'danger', 'warning' => 'warning', 'info' => 'info', 'status' => 'success'] as $key => $type)
        @if(session($key))
            <div class="ad-flash ad-flash--{{ $type }}" role="{{ $type === 'danger' ? 'alert' : 'status' }}" @if($type === 'success') data-autohide @endif>
                <i class="fas {{ $type === 'success' ? 'fa-circle-check' : ($type === 'danger' ? 'fa-circle-exclamation' : 'fa-circle-info') }}"></i>
                <span>{{ session($key) }}</span>
                <button type="button" onclick="this.parentElement.remove()" aria-label="Fermer"><i class="fas fa-xmark"></i></button>
            </div>
        @endif
    @endforeach
    @if(isset($errors) && $errors->any())
        <div class="ad-flash ad-flash--danger" role="alert">
            <i class="fas fa-circle-exclamation"></i>
            <span><strong>Rien n'a été enregistré.</strong> Corrigez {{ $errors->count() > 1 ? 'les ' . $errors->count() . ' champs signalés' : 'le champ signalé' }} ci-dessous.</span>
            <button type="button" onclick="this.parentElement.remove()" aria-label="Fermer"><i class="fas fa-xmark"></i></button>
        </div>
    @endif
@endonce
