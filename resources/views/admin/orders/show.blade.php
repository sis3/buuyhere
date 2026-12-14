@extends('adminlte::page')

@section('title', 'Commande ' . $order->order_number)

@section('content_header')
    <h1>Commande {{ $order->order_number }}
        @if($order->is_guest)<small class="badge badge-secondary">Commande sans compte</small>@endif
    </h1>
@stop

@section('content')
    @include('admin.partials.flash')
    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header"><h3 class="card-title">Articles commandés</h3></div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-striped">
                        <thead>
                            <tr><th>Produit</th><th>Prix unitaire</th><th>Quantité</th><th class="text-right">Total</th></tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                                <tr>
                                    <td><strong>{{ $item->product_name }}</strong>
                                        @unless($item->product)<span class="badge badge-warning">Produit supprimé</span>@endunless
                                    </td>
                                    <td>{{ $item->formatted_price }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td class="text-right">{{ $item->formatted_total }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr><td colspan="3" class="text-right">Sous-total</td><td class="text-right">{{ $order->formatted_subtotal }}</td></tr>
                            @if($order->tax_amount > 0)
                                <tr><td colspan="3" class="text-right">Taxe</td><td class="text-right">{{ $order->formatted_tax_amount }}</td></tr>
                            @endif
                            <tr><td colspan="3" class="text-right">Livraison</td>
                                <td class="text-right">{{ $order->shipping_cost > 0 ? $order->formatted_shipping_cost : 'À confirmer avec le client' }}</td></tr>
                            <tr><th colspan="3" class="text-right">Total</th><th class="text-right">{{ $order->formatted_total }}</th></tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h3 class="card-title">Note du client</h3></div>
                <div class="card-body">{{ $order->notes ?: 'Aucune note' }}</div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card card-info">
                <div class="card-header"><h3 class="card-title">Client à contacter</h3></div>
                <div class="card-body">
                    <p class="mb-1"><strong>{{ $order->customer_display_name }}</strong></p>
                    <p class="mb-1"><i class="fas fa-phone mr-1"></i>
                        @if($order->customer_phone)
                            <a href="tel:{{ preg_replace('/\s+/', '', $order->customer_phone) }}">{{ $order->customer_phone }}</a>
                            &middot;
                            <a target="_blank" href="https://wa.me/{{ preg_replace('/\D+/', '', $order->customer_phone) }}"><i class="fab fa-whatsapp"></i> WhatsApp</a>
                        @else — @endif
                    </p>
                    @if($order->customer_email)
                        <p class="mb-1"><i class="fas fa-envelope mr-1"></i><a href="mailto:{{ $order->customer_email }}">{{ $order->customer_email }}</a></p>
                    @endif
                    <hr>
                    <p class="mb-0"><i class="fas fa-map-marker-alt mr-1"></i><strong>Livraison :</strong><br>{{ $order->formatted_shipping_address }}</p>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h3 class="card-title">Informations de la commande</h3></div>
                <div class="card-body">
                    <table class="table table-bordered table-sm">
                        <tr><th>Statut</th><td>{!! $order->status_badge !!}</td></tr>
                        <tr><th>Paiement</th><td>{{ $order->payment_method_label }} — {!! $order->payment_status_badge !!}</td></tr>
                        <tr><th>Compte client</th><td>{{ $order->customer ? $order->customer->email : 'Aucun (commande sans compte)' }}</td></tr>
                        <tr><th>Commandée le</th><td>{{ $order->created_at->format('d/m/Y H:i') }}</td></tr>
                        <tr><th>Mise à jour</th><td>{{ $order->updated_at->format('d/m/Y H:i') }}</td></tr>
                    </table>

                    <form action="{{ route('admin.orders.update-status', $order) }}" method="POST" class="mb-3">
                        @csrf
                        <div class="form-group">
                            <label for="status">Changer le statut</label>
                            <select name="status" id="status" class="form-control">
                                @foreach(['pending' => 'En attente', 'processing' => 'En traitement', 'completed' => 'Terminée', 'cancelled' => 'Annulée'] as $value => $label)
                                    <option value="{{ $value }}" {{ $order->status == $value ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                            <small class="text-muted">Annuler une commande remet les produits en stock.</small>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block"><i class="fas fa-sync-alt"></i> Mettre à jour</button>
                    </form>

                    <div class="btn-group w-100">
                        <a href="{{ route('invoice.download', $order) }}" class="btn btn-info"><i class="fas fa-file-invoice"></i> Facture</a>
                        <a href="{{ route('admin.orders.edit', $order) }}" class="btn btn-warning"><i class="fas fa-edit"></i> Modifier</a>
                        <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary"><i class="fas fa-list"></i> Liste</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop
