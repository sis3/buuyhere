<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Nouvelle commande {{ $order->order_number }}</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.5; color: #333; background:#f4f6f8; margin:0; padding:20px; }
        .container { max-width: 620px; margin: 0 auto; background:#fff; border-radius:8px; overflow:hidden; }
        .header { background: #1B5778; color: #fff; padding: 20px; text-align: center; }
        .content { padding: 20px; }
        table { width:100%; border-collapse: collapse; }
        th, td { padding: 8px; border-bottom: 1px solid #eee; text-align:left; font-size: 14px; }
        td.r, th.r { text-align:right; }
        .box { background:#f8f9fa; border-left:4px solid #1B5778; padding:12px 15px; margin:15px 0; }
        .label { color:#1B5778; font-weight:bold; }
        .badge { display:inline-block; background:#fff3cd; color:#856404; padding:2px 8px; border-radius:10px; font-size:12px; }
        .btn { display:inline-block; background:#1B5778; color:#fff !important; padding:10px 18px; border-radius:6px; text-decoration:none; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h1 style="margin:0">Nouvelle commande</h1>
        <div>{{ $order->order_number }} &middot; {{ $order->created_at->format('d/m/Y H:i') }}</div>
    </div>
    <div class="content">
        <div class="box">
            <p style="margin:0 0 6px"><span class="label">Client :</span> {{ $order->customer_display_name }}
                @if($order->is_guest)<span class="badge">Commande sans compte</span>@endif
            </p>
            <p style="margin:0 0 6px"><span class="label">Téléphone :</span>
                <a href="tel:{{ preg_replace('/\s+/', '', $order->customer_phone) }}">{{ $order->customer_phone }}</a></p>
            @if($order->customer_email)
                <p style="margin:0 0 6px"><span class="label">Email :</span> {{ $order->customer_email }}</p>
            @endif
            <p style="margin:0 0 6px"><span class="label">Livraison :</span> {{ $order->formatted_shipping_address }}</p>
            <p style="margin:0"><span class="label">Paiement :</span> {{ $order->payment_method_label }}</p>
        </div>

        <table>
            <thead><tr><th>Produit</th><th class="r">Qté</th><th class="r">Prix</th><th class="r">Total</th></tr></thead>
            <tbody>
            @foreach($order->items as $item)
                <tr>
                    <td>{{ $item->product_name }}</td>
                    <td class="r">{{ $item->quantity }}</td>
                    <td class="r">{{ $item->formatted_price }}</td>
                    <td class="r">{{ $item->formatted_total }}</td>
                </tr>
            @endforeach
            </tbody>
            <tfoot>
                <tr><td colspan="3" class="r">Sous-total</td><td class="r">{{ $order->formatted_subtotal }}</td></tr>
                @if($order->tax_amount > 0)
                    <tr><td colspan="3" class="r">Taxe</td><td class="r">{{ $order->formatted_tax_amount }}</td></tr>
                @endif
                <tr><td colspan="3" class="r">Livraison</td>
                    <td class="r">{{ $order->shipping_cost > 0 ? $order->formatted_shipping_cost : 'à confirmer' }}</td></tr>
                <tr><th colspan="3" class="r">Total</th><th class="r">{{ $order->formatted_total }}</th></tr>
            </tfoot>
        </table>

        @if($order->notes)
            <div class="box"><span class="label">Note du client :</span><br>{{ $order->notes }}</div>
        @endif

        <p style="text-align:center;margin-top:25px">
            <a class="btn" href="{{ route('admin.orders.show', $order) }}">Voir la commande</a>
        </p>
    </div>
</div>
</body>
</html>
