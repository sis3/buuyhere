@extends('admin.layouts.guest')

@section('title', 'Mot de passe oublié')

@section('content')
<h1>Mot de passe oublié</h1>
<p>Indiquez l'email de votre compte administrateur. Vous recevrez un lien pour choisir un nouveau mot de passe.</p>
<form method="POST" action="{{ route('password.email') }}">
    @csrf
    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required autocomplete="email" autofocus>
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <button type="submit" class="btn btn-primary w-100 py-2">Recevoir le lien</button>
    <div class="text-center mt-3"><a href="{{ route('login') }}" class="small text-decoration-none">Retour à la connexion</a></div>
</form>
@endsection
