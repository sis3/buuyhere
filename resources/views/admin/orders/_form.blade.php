{{--
    Formulaire commun création / modification d'une commande.
    Variables : $order, $products, $customers, $lines, $creating (bool)
--}}
@php
    $currency = config('shop.currency', 'FCFA');
    $locked = ! $creating && $order->status === 'cancelled';
    $statusOptions = ['pending' => 'En attente', 'processing' => 'En traitement', 'completed' => 'Terminée'];
    if (! $creating) { $statusOptions['cancelled'] = 'Annulée'; }
@endphp

@if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
@endif

<div class="row">
    {{-- ===================== Articles ===================== --}}
    <div class="col-lg-8">
        <div class="card card-outline card-primary">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-box mr-1"></i> Articles</h3>
            </div>
            <div class="card-body p-0">
                @if($locked)
                    <div class="alert alert-warning m-3 mb-0">Commande annulée : le stock a été remis en vente, les articles ne sont plus modifiables.</div>
                @endif
                <table class="table mb-0" id="order-lines">
                    <thead class="thead-light">
                        <tr>
                            <th style="width:45%">Produit</th>
                            <th style="width:13%">Quantité</th>
                            <th style="width:18%">Prix unitaire</th>
                            <th style="width:18%" class="text-right">Total</th>
                            <th style="width:6%"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($lines as $i => $line)
                            @include('admin.orders._line', ['index' => $i, 'line' => $line])
                        @endforeach
                    </tbody>
                </table>
            </div>
            @unless($locked)
                <div class="card-footer">
                    <button type="button" class="btn btn-outline-primary btn-sm" id="add-line"><i class="fas fa-plus"></i> Ajouter un produit</button>
                    <small class="text-muted ml-2">Le stock est ajusté automatiquement à l'enregistrement.</small>
                </div>
            @endunless
        </div>

        <div class="card">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-sticky-note mr-1"></i> Notes</h3></div>
            <div class="card-body">
                <textarea name="notes" class="form-control" rows="3" placeholder="Instructions de livraison, remarques...">{{ old('notes', $order->notes) }}</textarea>
            </div>
        </div>
    </div>

    {{-- ===================== Client / statuts / montants ===================== --}}
    <div class="col-lg-4">
        <div class="card card-outline card-info">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-user mr-1"></i> Client</h3></div>
            <div class="card-body">
                <div class="form-group">
                    <label for="customer_id">Compte client (facultatif)</label>
                    <select name="customer_id" id="customer_id" class="form-control">
                        <option value="">— Client sans compte —</option>
                        @foreach($customers as $c)
                            <option value="{{ $c->id }}"
                                data-name="{{ $c->name }}" data-email="{{ $c->email }}" data-phone="{{ $c->phone }}"
                                data-address="{{ $c->address }}" data-city="{{ $c->city }}"
                                {{ (string) old('customer_id', $order->customer_id) === (string) $c->id ? 'selected' : '' }}>
                                {{ $c->name }}{{ $c->phone ? ' · ' . $c->phone : '' }}
                            </option>
                        @endforeach
                    </select>
                    <small class="text-muted">Choisir un compte remplit les coordonnées.</small>
                </div>
                <div class="form-group">
                    <label for="customer_name">Nom {{ $creating ? '*' : '' }}</label>
                    <input type="text" name="customer_name" id="customer_name" class="form-control @error('customer_name') is-invalid @enderror" value="{{ old('customer_name', $order->customer_name) }}" {{ $creating ? 'required' : '' }}>
                </div>
                <div class="form-group">
                    <label for="customer_phone">Téléphone {{ $creating ? '*' : '' }}</label>
                    <input type="text" name="customer_phone" id="customer_phone" class="form-control @error('customer_phone') is-invalid @enderror" value="{{ old('customer_phone', $order->customer_phone) }}" {{ $creating ? 'required' : '' }}>
                </div>
                <div class="form-group">
                    <label for="customer_email">Email</label>
                    <input type="email" name="customer_email" id="customer_email" class="form-control @error('customer_email') is-invalid @enderror" value="{{ old('customer_email', $order->customer_email) }}">
                </div>
                <div class="form-group">
                    <label for="delivery_city">Ville / commune</label>
                    <input type="text" name="delivery_city" id="delivery_city" class="form-control" value="{{ old('delivery_city', $order->delivery_city) }}">
                </div>
                <div class="form-group mb-0">
                    <label for="delivery_address">Adresse de livraison</label>
                    <textarea name="delivery_address" id="delivery_address" class="form-control" rows="2">{{ old('delivery_address', $order->delivery_address) }}</textarea>
                </div>
            </div>
        </div>

        <div class="card card-outline card-secondary">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-tasks mr-1"></i> Statut & paiement</h3></div>
            <div class="card-body">
                <div class="form-group">
                    <label for="status">Statut *</label>
                    <select name="status" id="status" class="form-control" required>
                        @foreach($statusOptions as $value => $label)
                            <option value="{{ $value }}" {{ old('status', $order->status) == $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="payment_method">Mode de paiement</label>
                    <select name="payment_method" id="payment_method" class="form-control">
                        @foreach(['cod' => 'Paiement à la livraison', 'bank_transfer' => 'Virement bancaire'] as $value => $label)
                            <option value="{{ $value }}" {{ old('payment_method', $order->payment_method ?? 'cod') == $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group mb-0">
                    <label for="payment_status">Statut du paiement</label>
                    <select name="payment_status" id="payment_status" class="form-control">
                        @foreach(['pending' => 'En attente', 'paid' => 'Payé', 'failed' => 'Échoué', 'refunded' => 'Remboursé'] as $value => $label)
                            <option value="{{ $value }}" {{ old('payment_status', $order->payment_status) == $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="card card-outline card-success">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-calculator mr-1"></i> Montants ({{ $currency }})</h3></div>
            <div class="card-body">
                <div class="form-group">
                    <label for="shipping_cost">Frais de livraison</label>
                    <input type="number" min="0" step="1" name="shipping_cost" id="shipping_cost" class="form-control js-amount" value="{{ old('shipping_cost', (float) ($order->shipping_cost ?? config('shop.shipping_fee', 0))) }}">
                </div>
                <div class="form-group">
                    <label for="discount_amount">Remise</label>
                    <input type="number" min="0" step="1" name="discount_amount" id="discount_amount" class="form-control js-amount" value="{{ old('discount_amount', (float) ($order->discount_amount ?? 0)) }}">
                </div>
                <table class="table table-sm mb-0">
                    <tr><td>Sous-total</td><td class="text-right" id="sum-subtotal">—</td></tr>
                    @if((float) config('shop.tax_rate', 0) > 0)
                        <tr><td>Taxe ({{ config('shop.tax_rate') * 100 }} %)</td><td class="text-right" id="sum-tax">—</td></tr>
                    @endif
                    <tr><td>Livraison</td><td class="text-right" id="sum-shipping">—</td></tr>
                    <tr><td>Remise</td><td class="text-right" id="sum-discount">—</td></tr>
                    <tr class="font-weight-bold"><td>Total</td><td class="text-right" id="sum-total">—</td></tr>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Modèle de ligne pour l'ajout dynamique --}}
<template id="line-template">
    @include('admin.orders._line', ['index' => '__INDEX__', 'line' => ['product_id' => null, 'quantity' => 1, 'price' => null]])
</template>

@push('js')
<script>
(function () {
    const currency = @json($currency);
    const taxRate = {{ (float) config('shop.tax_rate', 0) }};
    const locked = @json($locked);
    const tbody = document.querySelector('#order-lines tbody');
    const template = document.getElementById('line-template').innerHTML;
    let nextIndex = {{ count($lines) }};

    const fmt = (n) => Math.round(n).toLocaleString('fr-FR').replace(/ |\s/g, ' ') + ' ' + currency;

    function refreshLine(row) {
        const select = row.querySelector('.js-product');
        const qty = parseFloat(row.querySelector('.js-qty').value) || 0;
        const priceInput = row.querySelector('.js-price');
        const opt = select.options[select.selectedIndex];
        const stock = row.querySelector('.js-stock');

        if (opt && opt.value) {
            priceInput.placeholder = opt.dataset.price;
            stock.textContent = 'Stock : ' + opt.dataset.stock;
        } else {
            priceInput.placeholder = '';
            stock.textContent = '';
        }

        const price = priceInput.value !== '' ? parseFloat(priceInput.value) : (opt && opt.value ? parseFloat(opt.dataset.price) : 0);
        const total = qty * (price || 0);
        row.querySelector('.js-line-total').textContent = fmt(total);
        return total;
    }

    function refreshTotals() {
        let subtotal = 0;
        tbody.querySelectorAll('tr').forEach(row => subtotal += refreshLine(row));
        const tax = Math.round(subtotal * taxRate);
        const shipping = parseFloat(document.getElementById('shipping_cost').value) || 0;
        const discount = parseFloat(document.getElementById('discount_amount').value) || 0;
        document.getElementById('sum-subtotal').textContent = fmt(subtotal);
        const taxCell = document.getElementById('sum-tax');
        if (taxCell) taxCell.textContent = fmt(tax);
        document.getElementById('sum-shipping').textContent = fmt(shipping);
        document.getElementById('sum-discount').textContent = '− ' + fmt(discount);
        document.getElementById('sum-total').textContent = fmt(Math.max(0, subtotal + tax + shipping - discount));
    }

    document.getElementById('add-line')?.addEventListener('click', () => {
        tbody.insertAdjacentHTML('beforeend', template.replace(/__INDEX__/g, nextIndex++));
        refreshTotals();
    });

    tbody.addEventListener('click', (e) => {
        const btn = e.target.closest('.js-remove');
        if (!btn) return;
        if (tbody.querySelectorAll('tr').length > 1) {
            btn.closest('tr').remove();
        } else {
            alert('Une commande doit contenir au moins un produit.');
        }
        refreshTotals();
    });

    tbody.addEventListener('input', refreshTotals);
    tbody.addEventListener('change', (e) => {
        // Nouveau produit choisi : repartir de son prix catalogue
        if (e.target.classList.contains('js-product')) {
            e.target.closest('tr').querySelector('.js-price').value = '';
        }
        refreshTotals();
    });
    document.querySelectorAll('.js-amount').forEach(el => el.addEventListener('input', refreshTotals));

    if (locked) {
        tbody.querySelectorAll('input, select, button').forEach(el => el.disabled = true);
    }

    // Choix d'un compte client : préremplit les champs vides
    document.getElementById('customer_id').addEventListener('change', function () {
        const opt = this.options[this.selectedIndex];
        if (!opt.value) return;
        const map = { customer_name: 'name', customer_email: 'email', customer_phone: 'phone', delivery_address: 'address', delivery_city: 'city' };
        Object.entries(map).forEach(([field, key]) => {
            const el = document.getElementById(field);
            if (opt.dataset[key]) el.value = opt.dataset[key];
        });
    });

    refreshTotals();
})();
</script>
@endpush
