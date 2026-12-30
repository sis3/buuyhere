@extends('admin.layouts.guest')

@section('title', 'Vérifiez votre email')

@section('content')
<h1>Vérifiez votre email</h1>
@if(session('resent'))
    <div class="ad-flash ad-flash--success"><i class="fas fa-circle-check"></i><span>Un nouveau lien vient de vous être envoyé.</span></div>
@endif
<p>Avant d'accéder à l'administration, cliquez sur le lien envoyé à votre adresse email.</p>
<form method="POST" action="{{ route('verification.resend') }}">
    @csrf
    <button type="submit" class="btn btn-primary w-100 py-2">Renvoyer le lien</button>
</form>
@endsection
