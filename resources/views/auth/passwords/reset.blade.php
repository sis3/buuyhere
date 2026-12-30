@extends('admin.layouts.guest')

@section('title', 'Nouveau mot de passe')

@section('content')
<h1>Nouveau mot de passe</h1>
<p>Choisissez un mot de passe d'au moins 8 caractères.</p>
<form method="POST" action="{{ route('password.update') }}">
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">
    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input id="email" type="email" name="email" value="{{ $email ?? old('email') }}" class="form-control @error('email') is-invalid @enderror" required autocomplete="email">
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="mb-3">
        <label for="password" class="form-label">Nouveau mot de passe</label>
        <div class="ad-pass">
            <input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" required autocomplete="new-password">
            <button type="button" data-show-pass aria-label="Afficher le mot de passe"><i class="fas fa-eye"></i></button>
        </div>
        @error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    </div>
    <div class="mb-3">
        <label for="password-confirm" class="form-label">Confirmer le mot de passe</label>
        <input id="password-confirm" type="password" name="password_confirmation" class="form-control" required autocomplete="new-password">
    </div>
    <button type="submit" class="btn btn-primary w-100 py-2">Enregistrer le mot de passe</button>
</form>
@endsection
