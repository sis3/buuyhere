<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Boutique buyhere : réglages de commande
    |--------------------------------------------------------------------------
    | Tout est surchargeable depuis le fichier .env.
    */

    // Devise affichée (les prix sont des entiers, sans décimales)
    'currency' => env('SHOP_CURRENCY', 'FCFA'),

    // Taux de taxe ajouté au sous-total (0 = prix TTC déjà inclus). Ex : 0.18
    'tax_rate' => (float) env('SHOP_TAX_RATE', 0),

    // Frais de livraison forfaitaires. 0 = "à confirmer par téléphone".
    'shipping_fee' => (float) env('SHOP_SHIPPING_FEE', 0),

    // Livraison offerte au-dessus de ce sous-total (null = jamais)
    'free_shipping_threshold' => env('SHOP_FREE_SHIPPING_THRESHOLD') !== null
        ? (float) env('SHOP_FREE_SHIPPING_THRESHOLD')
        : null,

    // Quantité maximale par produit et par commande
    'max_quantity_per_item' => (int) env('SHOP_MAX_QTY', 10),

    // Adresse qui reçoit un email à chaque nouvelle commande.
    // Si vide : email du premier compte administrateur.
    'order_notification_email' => env('SHOP_ORDER_EMAIL'),

    // Webhook Discord qui reçoit le détail de chaque nouvelle commande.
    // Discord > Paramètres du salon > Intégrations > Webhooks > Copier l'URL
    // (format : https://discord.com/api/webhooks/123.../abc...). Vide = désactivé.
    'discord_webhook_url' => env('DISCORD_WEBHOOK_URL'),

    // Informations affichées sur les factures PDF
    'name' => env('SHOP_NAME', 'buyhere'),
    // Logo de la facture, chemin dans le dossier public/
    'logo' => env('SHOP_LOGO', 'assets/buyhere/logo-buyhere.png'),
    'address' => env('SHOP_ADDRESS', "Abidjan, Côte d'Ivoire"),
    'email' => env('SHOP_EMAIL'),
    'legal_id' => env('SHOP_LEGAL_ID'), // ex : "RCCM CI-ABJ-2024-B-12345"

    // Téléphone affiché sur la page de confirmation
    'phone' => env('SHOP_PHONE', '+225 07 89 46 17 30'),
    'whatsapp' => env('SHOP_WHATSAPP', '2250789461730'),

    // Indicatif du pays ajouté aux numéros locaux pour les liens WhatsApp (225 = Côte d'Ivoire, 223 = Mali)
    'country_code' => env('SHOP_COUNTRY_CODE', '225'),

    // Les catégories et sous-catégories se gèrent maintenant dans Admin > Catégories.
];
