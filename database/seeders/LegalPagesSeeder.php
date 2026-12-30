<?php

namespace Database\Seeders;

use App\Models\LegalPage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LegalPagesSeeder extends Seeder
{
    public function run()
    {
        // Politique de confidentialité par défaut
        LegalPage::updateOrCreate(
            ['type' => 'privacy_policy'],
            [
                'title' => 'Politique de confidentialité - buyhere',
                'content' => $this->getDefaultPrivacyPolicy(),
                'summary' => 'Notre engagement pour la protection de vos données personnelles',
                'meta_title' => 'Politique de confidentialité | buyhere',
                'meta_description' => 'Découvrez comment buyhere protège vos données personnelles et respecte votre vie privée.',
                'meta_keywords' => 'confidentialité, données personnelles, RGPD, protection des données',
                'version' => 1,
                'published_at' => now(),
                'last_modified_at' => now()
            ]
        );

        // Conditions d'utilisation par défaut
        LegalPage::updateOrCreate(
            ['type' => 'terms_of_use'],
            [
                'title' => 'Conditions générales d\'utilisation - buyhere',
                'content' => $this->getDefaultTermsOfUse(),
                'summary' => 'Les conditions qui régissent l\'utilisation de nos services',
                'meta_title' => 'Conditions d\'utilisation | buyhere',
                'meta_description' => 'Consultez les conditions générales d\'utilisation des services de buyhere.',
                'meta_keywords' => 'conditions, utilisation, CGU, services',
                'version' => 1,
                'published_at' => now(),
                'last_modified_at' => now()
            ]
        );
    }

    private function getDefaultPrivacyPolicy()
    {
        return "# Politique de confidentialité de buyhere

## 1. Introduction
buyhere s'engage à protéger la confidentialité des données personnelles de ses clients, partenaires et visiteurs.

## 2. Données collectées
Nous collectons les informations suivantes :
- Nom et prénom
- Adresse email
- Numéro de téléphone
- Adresse professionnelle
- Informations de paiement

## 3. Utilisation des données
Vos données sont utilisées pour :
- Traiter vos commandes
- Vous fournir nos services
- Améliorer notre site web
- Vous informer de nos offres

## 4. Sécurité
Nous mettons en œuvre des mesures de sécurité techniques et organisationnelles pour protéger vos données.

## 5. Vos droits
Conformément à la loi ivoirienne, vous disposez d'un droit d'accès, de rectification et de suppression de vos données.

## 6. Contact
Pour toute question concernant vos données, contactez-nous à : " . (config('shop.email') ?: 'WhatsApp ' . config('shop.phone')) . "";
    }

    private function getDefaultTermsOfUse()
    {
        return "# Conditions générales d'utilisation - buyhere

## 1. Objet
Les présentes conditions régissent l'utilisation du site web et des services de buyhere.

## 2. Acceptation
En utilisant notre site, vous acceptez pleinement et entièrement les présentes conditions.

## 3. Services
buyhere vend en ligne des gadgets en tout genre, livrés à domicile avec paiement à la livraison.

## 4. Responsabilités
Nous nous engageons à fournir des services de qualité mais ne saurions être tenus responsables des dommages indirects.

## 5. Propriété intellectuelle
Tout le contenu du site (textes, images, logos) est la propriété exclusive de buyhere.

## 6. Modification
Nous nous réservons le droit de modifier ces conditions à tout moment.

## 7. Droit applicable
Les présentes conditions sont soumises au droit ivoirien.";
    }
}
