{{-- resources/views/client/cart/index.blade.php --}}
@extends('client.home.layouts.app')

@section('title', 'Mon panier | buyhere')

@section('styles')
<style>
    .cart-thumb { width: 100%; max-width: 110px; aspect-ratio: 1 / 1; object-fit: cover; border-radius: .5rem; background: #f1f3f5; }
    .qty-group { max-width: 140px; }
    .qty-group .form-control { text-align: center; }
    .summary-card { position: sticky; top: 1rem; }
    .btn-sodafill { background: var(--sodafill); border-color: var(--sodafill); color: #fff; }
    .btn-sodafill:hover { background: var(--sodafill-dark); border-color: var(--sodafill-dark); color: #fff; }
</style>
@endsection

@section('content')
<div class="container py-4 py-md-5">
    <h1 class="h2 mb-4">Mon panier</h1>

    @if($cartItems->isEmpty())
        <div class="text-center py-5">
            <i class="fas fa-shopping-cart fa-4x text-muted mb-3"></i>
            <h2 class="h4">Votre panier est vide</h2>
            <p class="text-muted">Ajoutez des produits pour passer commande.</p>
            <a href="{{ route('chopp.roduit') }}" class="btn btn-sodafill">Découvrir la boutique</a>
        </div>
    @else
        @guest('customer')
            <div class="alert alert-info d-flex align-items-start" role="note">
                <i class="fas fa-info-circle me-2 mt-1"></i>
                <div>
                    <strong>Pas besoin de compte pour commander.</strong>
                    Il vous suffira d'indiquer votre nom, votre téléphone et votre adresse de livraison.
                    <a href="{{ route('customer.login') }}" class="alert-link">Déjà client ? Connectez-vous</a>.
                </div>
            </div>
        @endguest

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        @foreach($cartItems as $item)
                            <div class="row g-3 align-items-center py-3 {{ ! $loop->last ? 'border-bottom' : '' }}" id="cart-row-{{ $item->id }}">
                                <div class="col-4 col-md-2">
                                    <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}" class="cart-thumb" loading="lazy">
                                </div>
                                <div class="col-8 col-md-4">
                                    <h2 class="h6 mb-1">
                                        <a href="{{ route('products.show', $item->product->slug) }}" class="text-decoration-none text-dark">{{ $item->product->name }}</a>
                                    </h2>
                                    <div class="text-muted small">{{ \App\Support\Money::format($item->price) }} l'unité</div>
                                    @if($item->product->quantity <= 10)
                                        <div class="small text-warning">Plus que {{ $item->product->quantity }} en stock</div>
                                    @endif
                                </div>
                                <div class="col-6 col-md-3">
                                    <div class="input-group input-group-sm qty-group">
                                        <button type="button" class="btn btn-outline-secondary" data-step="-1" data-id="{{ $item->id }}" aria-label="Diminuer la quantité">−</button>
                                        <input type="number" class="form-control cart-quantity" value="{{ $item->quantity }}" min="1"
                                               max="{{ min($maxQty, $item->product->quantity) }}" data-id="{{ $item->id }}" aria-label="Quantité">
                                        <button type="button" class="btn btn-outline-secondary" data-step="1" data-id="{{ $item->id }}" aria-label="Augmenter la quantité">+</button>
                                    </div>
                                </div>
                                <div class="col-6 col-md-3 text-end">
                                    <div class="fw-bold" id="line-total-{{ $item->id }}">{{ \App\Support\Money::format($item->price * $item->quantity) }}</div>
                                    <form action="{{ route('cart.destroy', $item) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-link text-danger p-0 small"
                                                onclick="return confirm('Retirer ce produit du panier ?')">
                                            <i class="fas fa-trash me-1"></i>Retirer
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach

                        <div class="text-end mt-3">
                            <form action="{{ route('cart.clear') }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm"
                                        onclick="return confirm('Vider entièrement le panier ?')">
                                    <i class="fas fa-trash-alt me-1"></i>Vider le panier
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card summary-card">
                    <div class="card-body">
                        <h2 class="h5 card-title mb-3">Récapitulatif</h2>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Sous-total</span>
                            <span id="sum-subtotal">{{ \App\Support\Money::format($totals['subtotal']) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Livraison</span>
                            <span id="sum-shipping" class="text-end">{{ $totals['shipping_label'] }}</span>
                        </div>
                        @if($totals['tax_rate'] > 0)
                            <div class="d-flex justify-content-between mb-2">
                                <span>Taxe ({{ rtrim(rtrim(number_format($totals['tax_rate'] * 100, 2), '0'), '.') }} %)</span>
                                <span id="sum-tax">{{ \App\Support\Money::format($totals['tax']) }}</span>
                            </div>
                        @endif
                        <hr>
                        <div class="d-flex justify-content-between fs-5 fw-bold mb-3">
                            <span>Total</span>
                            <span id="sum-total">{{ \App\Support\Money::format($totals['total']) }}</span>
                        </div>
                        <a href="{{ route('checkout.index') }}" class="btn btn-sodafill btn-lg w-100 mb-2">
                            <i class="fas fa-check-circle me-1"></i>Passer la commande
                        </a>
                        <a href="{{ route('chopp.roduit') }}" class="btn btn-outline-secondary w-100">Continuer mes achats</a>
                        <p class="small text-muted mt-3 mb-0"><i class="fas fa-truck me-1"></i>Paiement à la livraison.</p>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var csrf = document.querySelector('meta[name="csrf-token"]').content;
    var updateUrl = '{{ route("cart.update", ":id") }}';

    function setText(id, value) { var el = document.getElementById(id); if (el) el.textContent = value; }

    function saveQuantity(input) {
        var id = input.dataset.id;
        var max = parseInt(input.max || '10', 10);
        var qty = Math.max(1, Math.min(parseInt(input.value || '1', 10) || 1, max));
        input.value = qty;
        input.disabled = true;

        fetch(updateUrl.replace(':id', id), {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
            body: JSON.stringify({ quantity: qty })
        })
        .then(function (r) { return r.json().then(function (d) { return { ok: r.ok, data: d }; }); })
        .then(function (res) {
            if (!res.ok || !res.data.success) { throw new Error(res.data.message || 'Erreur'); }
            var d = res.data;
            input.value = d.quantity;
            setText('line-total-' + id, d.line_total);
            setText('sum-subtotal', d.subtotal);
            setText('sum-shipping', d.shipping);
            setText('sum-tax', d.tax);
            setText('sum-total', d.total);
            var badge = document.querySelector('.cart-badge');
            if (badge) badge.textContent = d.count;
        })
        .catch(function () { alert("Impossible de mettre à jour la quantité. Rechargez la page et réessayez."); })
        .finally(function () { input.disabled = false; });
    }

    document.querySelectorAll('.cart-quantity').forEach(function (input) {
        input.addEventListener('change', function () { saveQuantity(input); });
    });

    document.querySelectorAll('[data-step]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var input = document.querySelector('.cart-quantity[data-id="' + btn.dataset.id + '"]');
            var next = (parseInt(input.value, 10) || 1) + parseInt(btn.dataset.step, 10);
            if (next < 1 || next > parseInt(input.max || '10', 10)) return;
            input.value = next;
            saveQuantity(input);
        });
    });
});
</script>
@endsection
