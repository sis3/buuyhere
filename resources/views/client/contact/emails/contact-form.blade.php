<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $isCustomerCopy ? 'Confirmation de votre message' : 'Nouveau message de contact' }}</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #1B5778; color: white; padding: 20px; text-align: center; }
        .content { background: #f8f9fa; padding: 20px; border-radius: 0 0 5px 5px; }
        .info-item { margin-bottom: 10px; }
        .label { font-weight: bold; color: #1B5778; }
        .message { background: white; padding: 15px; border-left: 4px solid #1B5778; margin: 15px 0; }
        .footer { text-align: center; margin-top: 20px; font-size: 12px; color: #666; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1 style="margin:0;font-weight:700;letter-spacing:-.5px">buyhere</h1>
            <h2>{{ $isCustomerCopy ? 'Confirmation de votre message' : 'Nouveau message de contact' }}</h2>
        </div>

        <div class="content">
            @if($isCustomerCopy)
                <p>Bonjour {{ $data['name'] }},</p>
                <p>Nous avons bien reçu votre message et vous en remercions. Notre équipe vous répondra dans les plus brefs délais.</p>
                <p>Voici un récapitulatif de votre message :</p>
            @else
                <p>Bonjour l'équipe buyhere,</p>
                <p>Vous avez reçu un nouveau message de contact :</p>
            @endif

            <div class="info-item">
                <span class="label">Nom :</span> {{ $data['name'] }}
            </div>

            <div class="info-item">
                <span class="label">Email :</span> {{ $data['email'] }}
            </div>

            <div class="info-item">
                <span class="label">Sujet :</span> {{ $data['subject'] }}
            </div>

            <div class="message">
                <span class="label">Message :</span><br>
                {{ $data['message'] }}
            </div>

            @if(!$isCustomerCopy)
                <p><strong>Date d'envoi :</strong> {{ now()->format('d/m/Y H:i') }}</p>
            @endif

            @if($isCustomerCopy)
                <p>Cordialement,<br>L'équipe buyhere</p>
                <p>
                    <small>
                        Cet email est une confirmation automatique.
                        Pour toute question, écrivez-nous sur WhatsApp au <a href="https://wa.me/{{ config('shop.whatsapp') }}">{{ config('shop.phone') }}</a>
                    </small>
                </p>
            @endif
        </div>

        <div class="footer">
            <p>&copy; {{ date('Y') }} buyhere. Tous droits réservés.</p>
            @if(config('shop.legal_id'))<p>{{ config('shop.legal_id') }}</p>@endif
        </div>
    </div>
</body>
</html>
