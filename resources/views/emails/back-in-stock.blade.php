<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $product->name }} est disponible</title>
</head>
<body style="margin:0;padding:0;background:#F2F5F7;font-family:Arial,Helvetica,sans-serif;color:#1F252C;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#F2F5F7;padding:24px 12px;">
    <tr><td align="center">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:560px;background:#ffffff;border-radius:16px;overflow:hidden;">
            <tr>
                <td style="background:#0E2233;padding:22px 28px;">
                    <img src="{{ asset('assets/buyhere/logo-buyhere-light.png') }}" alt="{{ config('shop.name', 'buyhere') }}" height="36" style="display:block;height:36px;width:auto;">
                </td>
            </tr>
            <tr>
                <td style="padding:28px 28px 8px;">
                    <p style="margin:0 0 6px;font-size:15px;">{{ $alert->name ? 'Bonjour ' . $alert->name . ',' : 'Bonjour,' }}</p>
                    <h1 style="margin:0 0 12px;font-size:22px;line-height:1.3;color:#0E2233;">Le produit que vous attendiez est de nouveau disponible.</h1>
                    <p style="margin:0;font-size:15px;line-height:1.55;color:#3A424B;">Vous nous aviez demandé de vous prévenir. Les quantités peuvent partir vite : commandez dès maintenant si vous le voulez toujours.</p>
                </td>
            </tr>
            <tr>
                <td style="padding:20px 28px;">
                    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border:1px solid #DCE3E8;border-radius:12px;">
                        <tr>
                            <td width="120" style="padding:14px;background:#F5F8FA;border-radius:12px 0 0 12px;" align="center">
                                <img src="{{ $product->image_url }}" alt="" width="96" style="display:block;width:96px;height:auto;">
                            </td>
                            <td style="padding:14px 16px;">
                                <p style="margin:0 0 6px;font-size:16px;font-weight:bold;color:#1F252C;">{{ $product->name }}</p>
                                <p style="margin:0;font-size:18px;font-weight:bold;color:#1B5778;">{{ $product->formatted_price }}</p>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
            <tr>
                <td style="padding:4px 28px 28px;" align="left">
                    <a href="{{ $productUrl }}" style="display:inline-block;background:#1B5778;color:#ffffff;text-decoration:none;font-weight:bold;font-size:15px;padding:13px 24px;border-radius:999px;">Voir le produit et commander</a>
                    <p style="margin:16px 0 0;font-size:13px;color:#6E757D;">Paiement à la livraison. Une question ? Écrivez-nous sur WhatsApp au {{ config('shop.phone') }}.</p>
                </td>
            </tr>
            <tr>
                <td style="padding:16px 28px;border-top:1px solid #EEF2F5;font-size:12px;color:#8A929A;">
                    Vous recevez cet email parce que vous avez demandé à être prévenu pour ce produit.
                    <a href="{{ $cancelUrl }}" style="color:#6E757D;">Ne plus recevoir d'alerte pour ce produit</a>.
                </td>
            </tr>
        </table>
    </td></tr>
</table>
</body>
</html>
