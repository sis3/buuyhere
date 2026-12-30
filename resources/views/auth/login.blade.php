@extends('admin.layouts.guest')

@section('title', 'Connexion')

@section('content')
<h1>Administration</h1>
<p>Connectez-vous pour gérer la boutique.</p>
<form method="POST" action="{{ route('login') }}">
    @csrf
    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required autocomplete="email" autofocus>
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="mb-3">
        <div class="d-flex justify-content-between">
            <label for="password" class="form-label">Mot de passe</label>
            @if(Route::has('password.request'))<a href="{{ route('password.request') }}" class="small text-decoration-none">Mot de passe oublié ?</a>@endif
        </div>
        <div class="ad-pass">
            <input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" required autocomplete="current-password">
            <button type="button" data-show-pass aria-label="Afficher le mot de passe"><i class="fas fa-eye"></i></button>
        </div>
        @error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    </div>
    <label class="form-check mb-3"><input class="form-check-input" type="checkbox" name="remember" @checked(old('remember'))> <span class="form-check-label fw-normal">Rester connecté</span></label>
    <button type="submit" class="btn btn-primary w-100 py-2"><i class="fas fa-right-to-bracket me-2"></i>Se connecter</button>
</form>
@endsection
