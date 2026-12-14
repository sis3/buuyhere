@extends('client.home.layouts.app')

@section('title', ($query ? 'Recherche « ' . $query . ' »' : 'Recherche') . ' | buyhere')

@section('content')
<header class="bh-pagehead">
    <div class="container position-relative" style="z-index:1">
        <nav aria-label="Fil d'Ariane">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Accueil</a></li>
                <li class="breadcrumb-item"><a href="{{ route('chopp.roduit') }}">Boutique</a></li>
                <li class="breadcrumb-item active" aria-current="page">Recherche</li>
            </ol>
        </nav>
        <h1>{{ $query ? 'Résultats pour « ' . $query . ' »' : 'Tous les produits' }}</h1>
        <p>{{ $products->total() }} produit{{ $products->total() > 1 ? 's' : '' }} trouvé{{ $products->total() > 1 ? 's' : '' }}</p>
    </div>
</header>

<div class="container py-4 py-lg-5">
    @if($products->count())
        <div class="bh-grid">
            @foreach($products as $product)
                @include('client.partials.product-card', ['product' => $product])
            @endforeach
        </div>
        <div class="d-flex justify-content-center mt-4">
            {{ $products->links('pagination::bootstrap-5') }}
        </div>
    @else
        <div class="text-center py-5 bg-white border rounded-4">
            <i class="fas fa-magnifying-glass fa-2x text-muted mb-3"></i>
            <h2 class="h5">Aucun produit ne correspond à « {{ $query }} »</h2>
            <p class="text-muted">Vérifiez l'orthographe ou essayez un mot plus court, comme une marque ou un type d'appareil.</p>
            <a href="{{ route('chopp.roduit') }}" class="bh-btn bh-btn--primary">Voir toute la boutique</a>
        </div>
    @endif
</div>
@endsection
