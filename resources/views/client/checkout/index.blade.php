@extends('client.home.layouts.app')

@section('title', 'Finaliser ma commande | buyhere')

@section('styles')
<style>
    .checkout-container { max-width: 1140px; }
    .checkout-thumb { width: 64px; height: 64px; object-fit: cover; border-radius: 8px; border: 1px solid #dee2e6; flex-shrink: 0; background: #f1f3f5; }
    .step-indicator { display: flex; justify-content: space-between; margin-bottom: 1.75rem; position: relative; max-width: 520px; margin-inline: auto; }
    .step { text-align: center; flex: 1; position: relative; z-index: 1; font-size: .85rem; }
    .step-number { width: 38px; height: 38px; border-radius: 50%; background: #f8f9fa; border: 2px solid #dee2e6; display: flex; align-items: center; justify-content: center; font-weight: 700; margin: 0 auto 6px; }
    .step.done .step-number, .step.active .step-number { background: var(--sodafill); border-color: var(--sodafill); color: #fff; }
    .step-line { position: absolute; top: 19px; left: 16%; right: 16%; height: 2px; background: #dee2e6; z-index: 0; }
    .payment-box { border: 2px solid var(--sodafill); background: #EEF4F8; border-radius: .5rem; }
    .btn-sodafill { background: var(--sodafill); border-color: var(--sodafill); color: #fff; }
    .btn-sodafill:hover { background: var(--sodafill-dark); border-color: var(--sodafill-dark); color: #fff; }
    .form-control:focus, .form-select:focus { border-color: var(--sodafill); box-shadow: 0 0 0 .2rem rgba(27, 87, 120,.2); }
    .hp-field { position: absolute; left: -9999px; height: 0; overflow: hidden; }
    @media (min-width: 992px) { .summary-sticky { position: sticky; top: 1rem; } }
</style>
@endsection

@section('content')
<div class="container py-4 checkout-container">

    <div class="step-indicator" aria-label="Étapes de la commande">
        <div class="step-line"></div>
        <div class="step done"><div class="step-number"><i class="fas fa-check"></i></div>Panier</div>
        <div class="step active"><div class="step-number">2</div>Vos informations</div>
        <div class="step"><div class="step-number">3</div>Confirmation</div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger" role="alert">
            <strong><i class="fas fa-exclamation-circle me-1"></i>Merci de corriger les champs suivants :</strong>
            <ul class="mb-0 mt-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form id="checkoutForm" action="{{ route('checkout.process') }}" method="POST">
        @csrf
        <div class="hp-field" aria-hidden="true">
            <label>Ne pas remplir <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
        </div>

        <div class="row g-4">
            <!-- FORMULAIRE -->
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-3 p-md-4">

                        @if($customer)
                            <div class="alert alert-success py-2 d-flex align-items-center" role="status">
                                <i class="fas fa-user-check me-2"></i>
                                <div>Connecté en tant que <strong>{{ $customer->name }}</strong>. Vos informations sont préremplies, vous pouvez les modifier.</div>
                            </div>
                        @else
                            <div class="alert alert-info py-2 d-flex align-items-start" role="note">
                                <i class="fas fa-info-circle me-2 mt-1"></i>
                                <div>
                                    Vous commandez <strong>sans créer de compte</strong>.
                                    <a href="{{ route('customer.login') }}" class="alert-link">Déjà client ? Connectez-vous</a>
                                </div>
                            </div>
                        @endif

                        <h2 class="h5 fw-semibold mb-3">Vos coordonnées</h2>
                        <div class="row g-3 mb-4">
                            <div class="col-12">
                                <label for="customer_name" class="form-label">Nom et prénom <span class="text-danger">*</span></label>
                                <input type="text" id="customer_name" name="customer_name" autocomplete="name"
                                       class="form-control form-control-lg @error('customer_name') is-invalid @enderror"
                                       value="{{ old('customer_name', $customer->name ?? '') }}" required maxlength="120">
                                @error('customer_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="customer_phone" class="form-label">Téléphone <span class="text-danger">*</span></label>
                                <input type="tel" id="customer_phone" name="customer_phone" autocomplete="tel" inputmode="tel"
                                       class="form-control form-control-lg @error('customer_phone') is-invalid @enderror"
                                       value="{{ old('customer_phone', $customer->phone ?? '') }}" required placeholder="07 00 00 00 00">
                                @error('customer_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                <div class="form-text">Nous vous appelons pour confirmer la livraison.</div>
                            </div>
                            <div class="col-md-6">
                                <label for="customer_email" class="form-label">Email <span class="text-muted small">(facultatif)</span></label>
                                <input type="email" id="customer_email" name="customer_email" autocomplete="email"
                                       class="form-control form-control-lg @error('customer_email') is-invalid @enderror"
                                       value="{{ old('customer_email', $customer->email ?? '') }}">
                                @error('customer_email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <h2 class="h5 fw-semibold mb-3">Adresse de livraison</h2>
                        <div class="row g-3 mb-4">
                            <div class="col-12">
                                <label for="delivery_city" class="form-label">Ville / commune <span class="text-danger">*</span></label>
                                <input type="text" id="delivery_city" name="delivery_city" list="cities" autocomplete="address-level2"
                                       class="form-control form-control-lg @error('delivery_city') is-invalid @enderror"
                                       value="{{ old('delivery_city', $customer->city ?? '') }}" required placeholder="Ex : Abidjan - Cocody">
                                <datalist id="cities">
                                    @foreach(['Abidjan - Cocody','Abidjan - Yopougon','Abidjan - Marcory','Abidjan - Plateau','Abidjan - Koumassi','Abidjan - Treichville','Abidjan - Abobo','Abidjan - Adjamé','Abidjan - Port-Bouët','Bingerville','Anyama','Bouaké','Yamoussoukro','San-Pédro','Daloa','Korhogo','Man','Gagnoa'] as $city)
                                        <option value="{{ $city }}">
                                    @endforeach
                                </datalist>
                                @error('delivery_city')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label for="delivery_address" class="form-label">Quartier, rue, point de repère <span class="text-danger">*</span></label>
                                <textarea id="delivery_address" name="delivery_address" rows="3" autocomplete="street-address"
                                          class="form-control @error('delivery_address') is-invalid @enderror"
                                          required maxlength="500" placeholder="Ex : Riviera Palmeraie, près de la pharmacie, villa 12">{{ old('delivery_address', $customer->address ?? '') }}</textarea>
                                @error('delivery_address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label for="notes" class="form-label">Instructions pour la livraison <span class="text-muted small">(facultatif)</span></label>
                                <textarea id="notes" name="notes" rows="2" maxlength="500" class="form-control"
                                          placeholder="Horaires, étage, personne à contacter...">{{ old('notes') }}</textarea>
                            </div>
                        </div>

                        <h2 class="h5 fw-semibold mb-3">Paiement</h2>
                        <div class="payment-box p-3 mb-4 d-flex align-items-start">
                            <i class="fas fa-money-bill-wave fa-lg me-3 mt-1" style="color: var(--sodafill)"></i>
                            <div>
                                <strong>Paiement à la livraison</strong>
                                <p class="small text-muted mb-0">Vous payez à la réception de votre commande. Aucun paiement en ligne n'est demandé.</p>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-sodafill btn-lg w-100" id="payButton">
                            <i class="fas fa-check-circle me-2"></i>Confirmer ma commande · {{ \App\Support\Money::format($totals['total']) }}
                        </button>
                        <p class="small text-muted text-center mt-2 mb-0">
                            En confirmant, vous acceptez nos
                            <a href="{{ route('terms.of.use') }}" target="_blank" rel="noopener">conditions d'utilisation</a> et notre
                            <a href="{{ route('privacy.policy') }}" target="_blank" rel="noopener">politique de confidentialité</a>.
                        </p>
                    </div>
                </div>
            </div>

            <!-- RÉCAPITULATIF -->
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm summary-sticky">
                    <div class="card-body p-3 p-md-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h2 class="h5 fw-semibold mb-0">Votre commande</h2>
                            <a href="{{ route('cart.index') }}" class="small">Modifier</a>
                        </div>

                        @foreach($cartItems as $item)
                            <div class="d-flex align-items-center mb-3">
                                <img src="{{ $item->product->image_url }}" class="checkout-thumb" alt="{{ $item->product->name }}" loading="lazy">
                                <div class="ms-3 flex-grow-1 min-w-0">
                                    <div class="fw-semibold">{{ $item->product->name }}</div>
                                    <div class="text-muted small">Qté : {{ $item->quantity }} × {{ \App\Support\Money::format($item->price) }}</div>
                                </div>
                                <strong class="text-nowrap ms-2">{{ \App\Support\Money::format($item->quantity * $item->price) }}</strong>
                            </div>
                        @endforeach

                        <hr>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Sous-total</span>
                            <span>{{ \App\Support\Money::format($totals['subtotal']) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Livraison</span>
                            <span class="text-end">{{ $totals['shipping_label'] }}</span>
                        </div>
                        @if($totals['tax_rate'] > 0)
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Taxe</span>
                                <span>{{ \App\Support\Money::format($totals['tax']) }}</span>
                            </div>
                        @endif
                        <hr>
                        <div class="d-flex justify-content-between fs-5 fw-bold">
                            <span>Total</span>
                            <span>{{ \App\Support\Money::format($totals['total']) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script>
    // Évite les doubles clics pendant l'envoi
    document.getElementById('checkoutForm').addEventListener('submit', function () {
        var btn = document.getElementById('payButton');
        setTimeout(function () {
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Enregistrement de la commande...';
        }, 0);
    });
</script>
@endsection
