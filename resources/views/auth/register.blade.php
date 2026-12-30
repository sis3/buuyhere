@extends('admin.layouts.guest')

@section('title', 'Inscription fermée')

@section('content')
<h1>Inscription fermée</h1>
<p>Les comptes administrateurs sont créés par un administrateur, depuis Administration &gt; Administrateurs.</p>
<a href="{{ route('login') }}" class="btn btn-primary w-100 py-2">Aller à la connexion</a>
@endsection
