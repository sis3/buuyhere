@php
    use App\Support\Money;
    $shopName = $shop['name'] ?? 'buyhere';
@endphp
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Facture {{ $invoiceNumber }}</title>
    <style>
        @page { margin: 32px 36px; }
        * { font-family: DejaVu Sans, sans-serif; }
        body { font-size: 11px; color: #1f2a37; margin: 0; }
        .accent { color: #1B5778; }
        table { width: 100%; border-collapse: collapse; }
        .head td { vertical-align: top; }
        .brand { font-size: 24px; font-weight: bold; color: #1B5778; letter-spacing: 1px; }
        .muted { color: #6b7280; }
        .logo { max-height: 70px; max-width: 220px; }
        .title { font-size: 20px; font-weight: bold; text-align: right; }
        .meta { text-align: right; line-height: 1.6; }
        .box { border: 1px solid #e5e7eb; border-radius: 6px; padding: 10px 12px; line-height: 1.6; }
        .box-title { font-size: 9px; text-transform: uppercase; letter-spacing: 1px; color: #6b7280; margin-bottom: 4px; }
        .items th { background: #1B5778; color: #fff; font-size: 10px; text-transform: uppercase; padding: 8px; text-align: left; }
        .items td { padding: 8px; border-bottom: 1px solid #e5e7eb; }
        .items tr:nth-child(even) td { background: #f8fafb; }
        .right { text-align: right; }
        .center { text-align: center; }
        .totals td { padding: 5px 8px; }
        .totals .grand td { font-size: 14px; font-weight: bold; border-top: 2px solid #1B5778; padding-top: 8px; }
        .badge { display: inline-block; padding: 3px 8px; border-radius: 10px; font-size: 9px; font-weight: bold; }
        .paid { background: #d1fae5; color: #065f46; }
        .unpaid { background: #fef3c7; color: #92400e; }
        .footer { position: fixed; bottom: -10px; left: 0; right: 0; text-align: center; font-size: 9px; color: #9ca3af; }
    </style>
</head>
<body>

<table class="head">
    <tr>
        <td style="width: 55%;">
            @if($logo)
                <img src="{{ $logo }}" alt="{{ $shopName }}" class="logo">
            @else
                <div class="brand">{{ strtoupper($shopName) }}</div>
            @endif
            <div class="muted" style="line-height: 1.6; margin-top: 4px;">
                @if(!empty($shop['address'])){{ $shop['address'] }}<br>@endif
                @if(!empty($shop['phone']))Tél. : {{ $shop['phone'] }}<br>@endif
                @if(!empty($shop['email'])){{ $shop['email'] }}<br>@endif
                @if(!empty($shop['legal_id'])){{ $shop['legal_id'] }}@endif
            </div>
        </td>
        <td style="width: 45%;">
            <div class="title">FACTURE</div>
            <div class="meta">
                N° <strong>{{ $invoiceNumber }}</strong><br>
                Commande : {{ $order->order_number }}<br>
                Date : {{ $order->created_at?->format('d/m/Y à H:i') }}<br>
                @if($order->payment_status === 'paid')
                    <span class="badge paid">PAYÉE</span>
                @else
                    <span class="badge unpaid">À RÉGLER À LA LIVRAISON</span>
                @endif
            </div>
        </td>
    </tr>
</table>

<table style="margin-top: 24px;">
    <tr>
        <td style="width: 50%; padding-right: 8px; vertical-align: top;">
            <div class="box">
                <div class="box-title">Facturé à</div>
                <strong>{{ $order->customer_display_name }}</strong><br>
                Tél. : {{ $order->customer_phone }}<br>
                @if($order->customer_email){{ $order->customer_email }}<br>@endif
            </div>
        </td>
        <td style="width: 50%; padding-left: 8px; vertical-align: top;">
            <div class="box">
                <div class="box-title">Livraison</div>
                {{ $order->delivery_city }}<br>
                {{ $order->delivery_address }}
            </div>
        </td>
    </tr>
</table>

<table class="items" style="margin-top: 24px;">
    <thead>
        <tr>
            <th style="width: 50%;">Article</th>
            <th class="center" style="width: 12%;">Qté</th>
            <th class="right" style="width: 19%;">Prix unitaire</th>
            <th class="right" style="width: 19%;">Total</th>
        </tr>
    </thead>
    <tbody>
        @foreach($order->items as $item)
            <tr>
                <td>{{ $item->product_name }}</td>
                <td class="center">{{ $item->quantity }}</td>
                <td class="right">{{ Money::format($item->price) }}</td>
                <td class="right">{{ Money::format($item->total ?? $item->price * $item->quantity) }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

<table style="margin-top: 16px;">
    <tr>
        <td style="width: 50%; vertical-align: top;" class="muted">
            Mode de paiement : paiement à la livraison<br>
            @if($order->notes)<br>Note : {{ $order->notes }}@endif
        </td>
        <td style="width: 50%;">
            <table class="totals">
                <tr><td>Sous-total</td><td class="right">{{ Money::format($order->subtotal) }}</td></tr>
                @if((float) $order->discount_amount > 0)
                    <tr><td>Remise</td><td class="right">- {{ Money::format($order->discount_amount) }}</td></tr>
                @endif
                @if((float) $order->tax_amount > 0)
                    <tr><td>Taxes</td><td class="right">{{ Money::format($order->tax_amount) }}</td></tr>
                @endif
                <tr>
                    <td>Livraison</td>
                    <td class="right">{{ (float) $order->shipping_cost > 0 ? Money::format($order->shipping_cost) : 'À confirmer' }}</td>
                </tr>
                <tr class="grand">
                    <td>TOTAL</td>
                    <td class="right accent">{{ Money::format($order->total_amount) }}</td>
                </tr>
            </table>
        </td>
    </tr>
</table>

<p style="margin-top: 36px; text-align: center;" class="muted">
    Merci pour votre commande !
</p>

<div class="footer">
    {{ $shopName }} — Facture {{ $invoiceNumber }}
    @if(!empty($shop['phone'])) — {{ $shop['phone'] }}@endif
</div>

</body>
</html>
