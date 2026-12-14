@extends('client.home.layouts.app')

@section('title', 'Mon Profil | buyhere')

@section('styles')
<style>
    .profile-header {
        background: linear-gradient(135deg, #1B5778 0%, #123F58 100%);
        color: white;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 30px;
    }

    .profile-card {
        border: none;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        margin-bottom: 20px;
        transition: transform 0.3s ease;
    }

    .profile-card:hover {
        transform: translateY(-5px);
    }

    .cart-item {
        border-bottom: 1px solid #eee;
        padding: 10px 0;
    }

    .cart-item:last-child {
        border-bottom: none;
    }

    .order-status {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 15px;
        font-size: 12px;
        font-weight: bold;
        text-transform: uppercase;
    }

    .status-pending {
        background-color: #fff3cd;
        color: #856404;
    }

    .status-processing {
        background-color: #cce5ff;
        color: #004085;
    }

    .status-shipped {
        background-color: #d4edda;
        color: #155724;
    }

    .status-delivered {
        background-color: #d1ecf1;
        color: #0c5460;
    }

    .status-cancelled {
        background-color: #f8d7da;
        color: #721c24;
    }

    .order-card {
        border-left: 4px solid #1B5778;
        border-radius: 8px;
        margin-bottom: 15px;
        transition: all 0.3s ease;
    }

    .order-card:hover {
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
</style>
@endsection

@section('content')
<div class="container py-5">
    <!-- En-tête du profil -->
    <div class="profile-header">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="display-6 fw-bold mb-2">
                    <i class="fas fa-user-circle me-2"></i>Bonjour {{ $customer->name }} !
                </h1>
                <p class="mb-0">
                    <i class="fas fa-envelope me-1"></i> {{ $customer->email }}
                    @if($customer->phone)
                    | <i class="fas fa-phone me-1"></i> {{ $customer->phone }}
                    @endif
                </p>
            </div>
            <div class="col-md-4 text-end">
                <form method="POST" action="{{ route('customer.logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-light">
                        <i class="fas fa-sign-out-alt me-1"></i> Déconnexion
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- 🛒 PANIER -->
        <div class="col-lg-6 mb-4">
            <div class="card profile-card">
                <div class="card-header  text-white" style="background-color: #123F58">
                    <h5 class="mb-0">
                        <i class="fas fa-shopping-cart me-2"></i>Mon Panier
                        <span class="badge bg-light text-primary">{{ $cartItems->count() }}</span>
                    </h5>
                </div>
                <div class="card-body">
                    @forelse($cartItems as $item)
                        <div class="cart-item d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                <img src="{{ $item->product->image_url }}"
                                     alt="{{ $item->product->name }}"
                                     class="rounded me-3"
                                     style="width: 50px; height: 50px; object-fit: cover;" loading="lazy">
                                <div>
                                    <h6 class="mb-1">{{ $item->product->name }}</h6>
                                    <p class="text-muted mb-0 small">
                                        {{ $item->quantity }} × {{ \App\Support\Money::format($item->product->price) }}
                                        = <strong>{{ \App\Support\Money::format($item->product->price * $item->quantity) }}</strong>
                                    </p>
                                </div>
                            </div>
                            <form method="POST" action="{{ route('profile.cart.remove', $item->id) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"
                                        onclick="return confirm('Retirer cet article du panier ?')">
                                    <i class="fas fa-times"></i>
                                </button>
                            </form>
                        </div>
                    @empty
                        <div class="text-center py-4">
                            <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Votre panier est vide</p>
                            <a href="{{ route('products.index') }}" class="btn btn-primary">
                                <i class="fas fa-shopping-bag me-1"></i> Découvrir nos produits
                            </a>
                        </div>
                    @endforelse

                    @if($cartItems->count() > 0)
                        <div class="mt-4 pt-3 border-top">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>Total :</strong>
                                    {{ \App\Support\Money::format($cartItems->sum(fn($item) => $item->product->price * $item->quantity)) }}
                                </div>
                                <div>
                                    <a href="{{ route('cart.index') }}" class="btn btn-primary btn-sm me-2">
                                        <i class="fas fa-eye me-1"></i> Voir le panier
                                    </a>
                                    <form method="POST" action="{{ route('profile.cart.clear') }}" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm"
                                                onclick="return confirm('Vider tout votre panier ?')">
                                            <i class="fas fa-trash-alt me-1"></i> Vider le panier
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- 📦 COMMANDES -->
        <div class="col-lg-6 mb-4">
            <div class="card profile-card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-box me-2"></i>Mes Commandes
                        <span class="badge bg-light text-success">{{ $orders->count() }}</span>
                    </h5>
                </div>
                <div class="card-body">
                    @forelse($orders as $order)
                        <div class="order-card p-3 mb-3">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <h6 class="fw-bold mb-1">
                                        Commande #{{ $order->id }}
                                    </h6>
                                    <p class="text-muted small mb-1">
                                        <i class="fas fa-calendar-alt me-1"></i>
                                        {{ $order->created_at->format('d/m/Y H:i') }}
                                    </p>
                                </div>
                                <div>
                                    <span class="order-status status-{{ $order->status }}">
                                        {{ $order->status_label }}
                                    </span>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <strong>Total :</strong>
                                    {{ $order->formatted_total }}
                                </div>
                                <div class="small text-muted">
                                    {{ $order->items->count() }} article(s)
                                </div>
                            </div>

                            <div class="d-flex flex-wrap gap-2">
                                <a href="{{ route('profile.order.show', $order->id) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye me-1"></i> Détails
                                </a>

                                <form method="POST" action="{{ route('profile.order.reorder', $order->id) }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-success">
                                        <i class="fas fa-redo me-1"></i> Recommander
                                    </button>
                                </form>

                                @if($order->status == 'pending')
                                <form method="POST" action="{{ route('profile.order.cancel', $order->id) }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-warning"
                                            onclick="return confirm('Annuler cette commande ?')">
                                        <i class="fas fa-times me-1"></i> Annuler
                                    </button>
                                </form>
                                @endif

                                @if(in_array($order->status, ['cancelled', 'delivered', 'completed']) ||
                                    $order->created_at->lt(now()->subMonth()))
                                <form method="POST" action="{{ route('profile.order.delete', $order->id) }}" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger"
                                            onclick="return confirm('Supprimer définitivement cette commande ?')">
                                        <i class="fas fa-trash-alt me-1"></i> Supprimer
                                    </button>
                                </form>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4">
                            <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Vous n'avez pas encore passé de commande</p>
                            <a href="{{ route('products.index') }}" class="btn btn-success">
                                <i class="fas fa-shopping-bag me-1"></i> Passer votre première commande
                            </a>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Informations du compte -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card profile-card">
                <div class="card-header  text-white" style="background-color: #123F58">
                    <h5 class="mb-0">
                        <i class="fas fa-user-cog me-2"></i>Informations du compte
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="fw-bold mb-3">Informations personnelles</h6>
                            <ul class="list-unstyled">
                                <li class="mb-2">
                                    <i class="fas fa-user me-2 " style="color: #123F58"></i>
                                    <strong>Nom :</strong> {{ $customer->name }}
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-envelope me-2 " style="color: #123F58"></i>
                                    <strong>Email :</strong> {{ $customer->email }}
                                </li>
                                @if($customer->phone)
                                <li class="mb-2">
                                    <i class="fas fa-phone me-2 " style="color: #123F58"></i>
                                    <strong>Téléphone :</strong> {{ $customer->phone }}
                                </li>
                                @endif
                                <li class="mb-2">
                                    <i class="fas fa-calendar-alt me-2 " style="color: #123F58"></i>
                                    <strong>Membre depuis :</strong>
                                    {{ $customer->created_at->format('d/m/Y') }}
                                </li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h6 class="fw-bold mb-3">Actions</h6>
                            <div class="d-flex flex-wrap gap-2">
                                <a href="#" class="btn btn-outline-primary">
                                    <i class="fas fa-edit me-1"></i> Modifier mon profil
                                </a>
                                {{-- <a href="#" class="btn btn-outline-secondary">
                                    <i class="fas fa-lock me-1"></i> Changer mon mot de passe
                                </a> --}}
                                <a href="{{ route('contact') }}" class="btn btn-outline-success">
                                    <i class="fas fa-headset me-1"></i> Contacter le support
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Confirmation pour les actions
    document.querySelectorAll('form[onsubmit]').forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!confirm('Confirmer cette action ?')) {
                e.preventDefault();
            }
        });
    });
});
</script>
@endsection
