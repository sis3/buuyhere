@extends('admin.layouts.app')

@section('title', 'Modifier la commande')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Modifier la commande {{ $order->order_number }} {!! $order->status_badge !!}</h1>
        <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Retour</a>
    </div>
@stop

@section('content')
    <form action="{{ route('admin.orders.update', $order) }}" method="POST">
        @csrf
        @method('PUT')
        @include('admin.orders._form', ['creating' => false])

        <div class="mb-4">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Mettre à jour</button>
            <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-secondary">Annuler</a>
        </div>
    </form>
@stop
