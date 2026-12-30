@extends('admin.layouts.app')

@section('title', 'Nouvelle commande')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Nouvelle commande</h1>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Retour</a>
    </div>
@stop

@section('content')
    <form action="{{ route('admin.orders.store') }}" method="POST">
        @csrf
        @include('admin.orders._form', ['creating' => true])

        <div class="mb-4">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Créer la commande</button>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">Annuler</a>
        </div>
    </form>
@stop
