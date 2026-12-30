@extends('admin.layouts.guest')

@section('title', 'Confirmer le mot de passe')

@section('content')
<h1>Confirmez votre mot de passe</h1>
<p>Pour votre sécurité, saisissez de nouveau votre mot de passe.</p>
<form method="POST" action="{{ route('password.confirm') }}">
    @csrf
    <div class="mb-3">
        <label for="password" class="form-label">Mot de passe</label>
        <input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" required autocomplete="current-password">
        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <button type="submit" class="btn btn-primary w-100 py-2">Confirmer</button>
</form>
@endsection
