# buyhere

🇫🇷 Français · [🇬🇧 English](README.md)

Boutique en ligne de **gadgets en tout genre** : maison, cuisine, téléphonie, audio, beauté, auto, sport, jeux et idées cadeaux.
Les clients commandent sans compte et **paient à la livraison**.

L'application est construite avec **Laravel**. Elle contient :
- un site client ;
- une administration faite sur mesure ;
- des alertes de retour en stock ;
- des notifications Discord.

---

## Sommaire

1. [Fonctionnalités](#fonctionnalités)
2. [Prérequis](#prérequis)
3. [Installation](#installation)
4. [Configuration du .env](#configuration-du-env)
5. [Seeders et données de démonstration](#seeders-et-données-de-démonstration)
6. [Utilisation de l'administration](#utilisation-de-ladministration)
7. [Alertes de disponibilité](#alertes-de-disponibilité)
8. [Notifications Discord](#notifications-discord)
9. [Commandes artisan utiles](#commandes-artisan-utiles)
10. [Structure du projet](#structure-du-projet)
11. [Mise en production](#mise-en-production)
12. [Dépannage](#dépannage)

---

## Fonctionnalités

### Site client
- **Accueil** :
  - vitrine animée des derniers produits ;
  - tuiles des catégories ;
  - coups de cœur, nouveautés et derniers articles du blog.
- **Catégories et sous-catégories** sur autant de niveaux que nécessaire :
  - un grand menu « Toutes les catégories » (catégories à gauche, sous-catégories à droite) ;
  - un menu en accordéon sur mobile ;
  - une page par catégorie (`/categorie/{nom}`), qui montre aussi les produits des sous-catégories.
- **Boutique** :
  - recherche ;
  - filtres par budget, « disponible tout de suite », promotions et coups de cœur ;
  - tri par date, prix ou nom ;
  - les produits disponibles s'affichent en premier.
- **Fiche produit** :
  - galerie de photos avec loupe au survol ;
  - prix barré et économie réalisée ;
  - stock en direct ;
  - choix de la quantité ;
  - question sur le produit par WhatsApp ;
  - produits similaires.
- **Alerte « On vous prévient ? »** sur les produits épuisés ou « Arrive bientôt » : le client choisit email, WhatsApp ou les deux.
- **Panier sans rechargement** : la vignette du produit vole vers le panier, le compteur s'anime et un message confirme l'ajout.
- **Commande** :
  - avec ou sans compte ;
  - paiement à la livraison ;
  - facture PDF.
- **Espace client** :
  - historique des commandes ;
  - annulation tant que la commande est en attente ;
  - recommande en un clic ;
  - factures.
- **Pages d'information** :
  - FAQ avec recherche instantanée ;
  - contact ;
  - à propos ;
  - points de vente sur carte ;
  - blog ;
  - pages légales.
- **Design** :
  - couleurs du logo et adapté au mobile ;
  - animations légères, coupées si le visiteur a demandé « réduire les animations » sur son appareil ;
  - bouton WhatsApp flottant.

### Administration (`/dashboard`, `/admin/...`)
- **Tableau de bord** :
  - ventes du mois, commandes en attente, alertes, produits épuisés ;
  - dernières commandes, produits les plus attendus, stock faible.
- **Produits** :
  - recherche et filtres (catégorie, stock, coups de cœur) ;
  - photo principale et galerie ;
  - prix barré, stock, « Arrive bientôt » ;
  - plusieurs catégories par produit, dont une principale.
- **Catégories** :
  - arbre dépliable, sur autant de niveaux que nécessaire ;
  - ordre, icône, image, visibilité, mise en avant sur l'accueil.
- **Alertes de dispo** :
  - liste des personnes à prévenir ;
  - envoi WhatsApp en un clic ;
  - renvoi d'un email.
- **Commandes** :
  - onglets par statut ;
  - fiche avec boutons « Appeler » et « WhatsApp » ;
  - changement de statut ;
  - facture PDF.
- **Clients**, **Statistiques des ventes** (graphiques et export PDF).
- **Blog**, **Points de vente** (carte), **Pages légales** (historique des versions et restauration).
- **Administrateurs**, avec des rôles.

---

## Prérequis

- **PHP 8.2** ou plus récent, avec ces extensions :
  - `pdo_mysql` (ou `pdo_sqlite`) ;
  - `mbstring`, `openssl`, `fileinfo`, `gd`, `xml`, `zip`.
- **Composer 2**
- **MySQL 8** / **MariaDB 10.6+**, ou **SQLite**
- Un serveur web (Apache ou Nginx) dont la racine pointe sur le dossier `public/`.
- Un compte email SMTP, pour les commandes et les alertes de disponibilité.

Paquets principaux :
- `laravel/framework` ;
- `laravel/ui` (connexion de l'administration) ;
- `spatie/laravel-permission` (rôles) ;
- `barryvdh/laravel-dompdf` (factures et rapports PDF).

Ressources chargées depuis un CDN, sans rien à installer :
- Bootstrap 5 et Font Awesome 6 ;
- polices Sora et Figtree ;
- éditeur de texte Quill ;
- Chart.js.

---

## Installation

```bash
# 1. Récupérer le projet puis installer les dépendances PHP
composer install

# 2. Créer le fichier de configuration
cp .env.example .env
php artisan key:generate

# 3. Renseigner la base de données et les réglages buyhere dans .env (voir plus bas)

# 4. Créer les tables
php artisan migrate

# 5. Remplir la base (admin, catégories, pages légales, + démo hors production)
php artisan db:seed

# 6. Lien public pour les fichiers envoyés
php artisan storage:link

# 7. Vider les caches
php artisan optimize:clear
```

Ensuite, connectez-vous sur `/login` avec le compte administrateur. Par défaut : `admin@buyhere.local` / `password`.

> Le dossier `public/` du projet contient le logo, le favicon et les images de démonstration (`public/assets/buyhere/`, `public/images/products/demo/`). Il doit être déployé avec le reste du code.

### Mise à jour d'une installation qui utilisait AdminLTE

AdminLTE n'est plus utilisé. Sur une ancienne installation :

```bash
rm -f config/adminlte.php
rm -rf resources/views/vendor/adminlte lang/vendor/adminlte
composer remove jeroennoppen/laravel-adminlte   # facultatif
php artisan migrate
php artisan optimize:clear
```

---

## Configuration du .env

### Base de données et application

```env
APP_NAME=buyhere
APP_ENV=production
APP_DEBUG=false
APP_URL=https://votre-domaine.com     # utilisé dans les liens des emails et de Discord

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=buyhere
DB_USERNAME=...
DB_PASSWORD=...
```

### Boutique

| Variable | Rôle | Par défaut |
|---|---|---|
| `SHOP_NAME` | Nom affiché (emails, Discord, factures) | `buyhere` |
| `SHOP_PHONE` | Téléphone affiché sur le site | `+225 07 89 46 17 30` |
| `SHOP_WHATSAPP` | Numéro WhatsApp, chiffres seulement avec l'indicatif | `2250789461730` |
| `SHOP_COUNTRY_CODE` | Indicatif ajouté aux numéros saisis sans indicatif (225 Côte d'Ivoire, 223 Mali) | `225` |
| `SHOP_EMAIL` | Email de contact affiché | vide |
| `SHOP_ADDRESS` | Adresse affichée | `Abidjan, Côte d'Ivoire` |
| `SHOP_ORDER_EMAIL` | Email qui reçoit chaque nouvelle commande | vide |
| `SHOP_CURRENCY` | Devise | `FCFA` |
| `SHOP_SHIPPING_FEE` | Frais de livraison (0 = à confirmer par téléphone) | `0` |
| `SHOP_FREE_SHIPPING_THRESHOLD` | Montant à partir duquel la livraison est offerte | vide |
| `SHOP_TAX_RATE` | Taux de taxe | `0` |
| `SHOP_MAX_QTY` | Quantité maximale d'un même produit par commande | `10` |
| `SHOP_LEGAL_ID` | Mention légale en bas des emails (ex. : RCCM) | vide |

### Emails (obligatoire pour les alertes de disponibilité)

```env
MAIL_MAILER=smtp
MAIL_HOST=...
MAIL_PORT=587
MAIL_USERNAME=...
MAIL_PASSWORD=...
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@votre-domaine.com
MAIL_FROM_NAME="buyhere"
```

### Discord et premier compte admin

```env
DISCORD_WEBHOOK_URL=            # vide = salon partagé avec SODA (voir « Notifications Discord »)

ADMIN_EMAIL=admin@buyhere.local # utilisés par RoleSeeder
ADMIN_PASSWORD=password
ADMIN_NAME="Administrateur buyhere"

SEED_DEMO=false                 # true = ajoute les données de démo même en production
```

---

## Seeders et données de démonstration

Tous les seeders peuvent être relancés : ils mettent à jour au lieu de créer des doublons.

| Commande | Contenu |
|---|---|
| `php artisan db:seed` | Toujours : rôles et admin, catégories, pages légales. Hors production (ou avec `SEED_DEMO=true`) : toutes les données de démo |
| `php artisan db:seed --class=RoleSeeder` | Rôles `admin`, `moderator`, `customer` + compte administrateur, avec email déjà vérifié |
| `php artisan db:seed --class=CategorySeeder` | 10 catégories et 34 sous-catégories |
| `php artisan db:seed --class=LegalPagesSeeder` | Politique de confidentialité et conditions d'utilisation |
| `php artisan db:seed --class=ProductSeeder` | 37 produits rangés dans les catégories, avec images. Certains sont en promo, épuisés ou « Arrive bientôt » |
| `php artisan db:seed --class=ShopSeeder` | 3 points de vente fictifs (Abidjan Cocody, Abidjan Plateau, Bamako) |
| `php artisan db:seed --class=DemoSeeder` | 8 clients, 18 commandes sur 2 mois, 18 alertes de dispo, 3 articles |

- Les clients de démonstration ont le mot de passe `password` et une adresse en `@example.com`.
- Pour repartir de zéro en local : `php artisan migrate:fresh --seed`. **Cette commande efface toute la base.**

---

## Utilisation de l'administration

### Ranger le catalogue
1. **Catégories > Nouvelle catégorie.** Laissez « Rangée dans » vide pour une catégorie principale, ou choisissez un parent pour en faire une sous-catégorie.
2. Choisissez une icône : elle apparaît dans le menu du site.
3. Cochez **Mise en avant sur l'accueil** pour afficher la catégorie dans les tuiles de la page d'accueil.
4. Changez l'ordre avec les flèches ↑ ↓ de la liste.

Supprimer une catégorie ne supprime pas ses produits. Ses sous-catégories remontent d'un niveau.

### Ajouter un produit
1. **Produits > Nouveau produit.**
2. Renseignez le nom, la description, la photo principale et les autres photos.
3. Indiquez le prix, et éventuellement le prix barré pour une promotion. Le stock ne peut pas être négatif.
4. Cochez les **catégories**. Cocher une sous-catégorie coche aussi sa catégorie parente. La plus précise devient la catégorie **principale** : elle sert au fil d'Ariane et aux cartes produit.
5. Choisissez la visibilité :
   - **En ligne** : le produit est visible sur le site ;
   - **Arrive bientôt** : le produit est affiché mais pas encore en vente, et les clients peuvent demander une alerte ;
   - **Coup de cœur** : le produit est mis en avant sur l'accueil.

À 0 en stock, le produit reste visible avec la mention « Épuisé » et le formulaire d'alerte.

### Traiter une commande
1. **Commandes > En attente**, puis ouvrez la commande.
2. **Appeler** ou **Écrire sur WhatsApp** au client pour confirmer.
3. Passez la commande **En traitement**, puis **Terminée** après la livraison.

Une commande **Annulée** remet ses produits en stock, ce qui peut déclencher les alertes de disponibilité.

---

## Alertes de disponibilité

```
Client : produit épuisé / « Arrive bientôt »  ──►  formulaire « On vous prévient ? »
                                                       (email, WhatsApp ou les deux)
                                                              │
Admin : ajoute du stock, décoche « Arrive bientôt »  ─────────┤
        ou annule une commande                                │
                                                              ▼
                                         ProductObserver : le produit redevient achetable
                                                              │
                         ┌────────────────────────────────────┼──────────────────────────────┐
                         ▼                                    ▼                              ▼
              Emails envoyés tout seuls          Message Discord à l'équipe      WhatsApp à envoyer :
              (lien du produit + lien             (nb d'emails, nb de WhatsApp)   Admin > Alertes de dispo,
               de désinscription)                                                 un clic ouvre WhatsApp
                                                                                  avec le message prêt
```

- **Automatique** : les emails partent juste après l'enregistrement, quel que soit l'endroit du changement (admin, annulation de commande…).
- **WhatsApp** : envoyer un WhatsApp automatiquement demande un fournisseur payant (API WhatsApp Business). Ici, l'admin clique sur « Envoyer » et WhatsApp s'ouvre avec le message et le lien du produit déjà remplis.
- **Une seule fois** : une personne prévenue ne reçoit plus rien pour ce produit. Une même personne n'est pas inscrite deux fois.
- **Désinscription** : chaque email contient un lien « Ne plus recevoir d'alerte ».
- **Envoi manuel** : sur la fiche d'un produit disponible qui a des alertes en attente, le bouton **Prévenir maintenant** envoie les emails tout de suite.
- **Email qui ne part pas** : il reste « en attente », l'erreur est notée dans `storage/logs/laravel.log` et l'email peut être renvoyé depuis l'admin.

Fichiers concernés :
- `app/Models/StockAlert.php`
- `app/Services/StockAlertService.php`
- `app/Observers/ProductObserver.php`
- `app/Mail/BackInStockMail.php`
- `resources/views/emails/back-in-stock.blade.php`

---

## Notifications Discord

L'équipe reçoit sur Discord :
- chaque nouvelle commande, avec la facture PDF en pièce jointe ;
- les retours en stock qui ont des personnes à prévenir ;
- les erreurs du site.

- Chaque message commence par **🔷 [BUYHERE]** et vient de « buyhere Commandes », « buyhere Alertes » ou « buyhere Erreurs ». On le distingue ainsi des messages de SODA, qui partagent le même salon.
- Pour utiliser un autre salon, mettez son webhook dans `DISCORD_WEBHOOK_URL`, puis lancez `php artisan config:clear`.
- Pour tester :
  - `php artisan discord:test` envoie un message de test ;
  - `php artisan discord:test --order` renvoie la dernière commande.

> ⚠️ Le webhook du salon partagé est écrit dans `app/Support/DiscordNotifier.php`. Ne publiez pas ce fichier dans un dépôt public. Si l'adresse a fuité, créez un nouveau webhook dans Discord.

---

## Commandes artisan utiles

| Commande | Effet |
|---|---|
| `php artisan discord:test [--order]` | Teste la notification Discord |
| `php artisan orders:delete-old` | Supprime les commandes annulées de plus d'un mois (lancée chaque jour par le planificateur) |
| `php artisan cart:fix-sessions` | Répare les paniers dont la session ne correspond plus |
| `php artisan sodafill:install-legal-pages` | Réinstalle les pages légales par défaut |
| `php artisan optimize:clear` | Vide tous les caches (config, routes, vues, cache applicatif) |

Pour que les tâches planifiées s'exécutent, ajoutez cette ligne au cron du serveur :

```cron
* * * * * cd /chemin/vers/buyhere && php artisan schedule:run >> /dev/null 2>&1
```

---

## Structure du projet

```
app/
├── Http/Controllers/
│   ├── HomeController.php            Accueil, fiche produit, recherche
│   ├── CatalogController.php         Boutique et pages de catégorie
│   ├── StockAlertController.php      Inscription / désinscription aux alertes
│   ├── CartController.php, CheckoutController.php, ...
│   └── Admin/
│       ├── DashboardController.php   Tableau de bord
│       ├── ProductController.php     Produits (catégories, galerie, filtres)
│       ├── CategoryController.php    Catégories et sous-catégories
│       ├── StockAlertController.php  Alertes de disponibilité
│       └── OrderController.php, CustomerController.php, SalesReportController.php, ...
├── Models/                           Product, Category, StockAlert, Order, Customer, ...
├── Observers/ProductObserver.php     Déclenche les alertes au retour en stock
├── Services/StockAlertService.php    Envoi des alertes, liens WhatsApp
├── Support/DiscordNotifier.php       Messages Discord marqués [BUYHERE]
└── Providers/AppServiceProvider.php  Observateur, menu des catégories, compteurs admin

config/shop.php                       Réglages de la boutique (lit le .env)

database/
├── migrations/                       Dont 2026_12_23_* : icône des catégories, alertes
└── seeders/                          Role, Category, Product, Shop, LegalPages, Demo

resources/views/
├── client/                           Site
│   ├── home/layouts/app.blade.php    Gabarit du site (en-tête, méga-menu, pied de page)
│   ├── partials/bh-theme.blade.php   Couleurs, typographie, animations
│   ├── partials/bh-scripts.blade.php Panier sans rechargement, menus, animations
│   └── partials/product-card.blade.php
├── admin/                            Administration
│   ├── layouts/app.blade.php         Gabarit admin (menu latéral, barre du haut)
│   ├── layouts/guest.blade.php       Pages de connexion
│   ├── partials/theme.blade.php      Styles de l'admin
│   └── products/, categories/, stock-alerts/, orders/, ...
├── auth/                             Connexion et mot de passe oublié (admin)
└── emails/back-in-stock.blade.php    Email « de nouveau disponible »

public/
├── assets/buyhere/                   Logo, favicon
└── images/products/demo/             Images des produits de démonstration

routes/web.php                        Routes du site et de l'admin
```

### Couleurs du thème

| Rôle | Couleur |
|---|---|
| Principale (bleu pétrole du logo) | `#1B5778` |
| Survol / actif | `#123F58` |
| Fonds sombres (bleu nuit) | `#0E2233` |
| Texte | `#1F252C` |
| Texte secondaire | `#6E757D` |
| Accent lumineux | `#3FB4E5` |
| Promotions | `#E8833A` |

---

## Mise en production

- [ ] `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` avec le vrai domaine en `https://`
- [ ] Changer le mot de passe du compte administrateur créé par le seeder
- [ ] Configurer `MAIL_*` et envoyer un email de test
- [ ] `php artisan migrate --force`
- [ ] `php artisan db:seed --force`. Sans `SEED_DEMO=true`, aucune fausse commande ni faux client n'est créé.
- [ ] `php artisan storage:link`
- [ ] `php artisan config:cache && php artisan route:cache && php artisan view:cache`
- [ ] Cron `schedule:run` en place
- [ ] Droits d'écriture du serveur web sur :
  - `storage/` et `bootstrap/cache/` ;
  - `public/images/products/`, `public/images/categories/` et `public/images/articles/`.
- [ ] Remplacer les liens Facebook, Instagram et TikTok du pied de page (`resources/views/client/home/layouts/app.blade.php`)
- [ ] `php artisan discord:test`

---

## Dépannage

| Problème | Solution |
|---|---|
| Page d'erreur sur `/admin` mentionnant `adminlte` | Il reste d'anciens fichiers AdminLTE : voir [Mise à jour d'une installation qui utilisait AdminLTE](#mise-à-jour-dune-installation-qui-utilisait-adminlte), puis `php artisan optimize:clear` |
| Erreur « table stock_alerts n'existe pas » | `php artisan migrate` |
| Le menu des catégories ne se met pas à jour | Il est en cache 10 minutes et se vide à chaque modification de catégorie. Sinon : `php artisan cache:clear` |
| Les emails d'alerte ne partent pas | Vérifier `MAIL_*`, puis lire `storage/logs/laravel.log`. Renvoyer depuis Admin > Alertes de dispo |
| Lien WhatsApp vers un mauvais numéro | Vérifier `SHOP_COUNTRY_CODE` (indicatif ajouté aux numéros saisis sans indicatif) |
| Impossible d'accéder à l'admin après connexion | Le compte doit avoir le rôle `admin` et un email vérifié : relancer `php artisan db:seed --class=RoleSeeder` |
| Produits marqués « À ranger » dans l'admin | Ils n'ont pas de catégorie : ouvrez-les et cochez une catégorie |
| Images de produits manquantes | Copier le dossier `public/` du projet et vérifier les droits d'écriture de `public/images/products/` |
| Pas de message Discord | `php artisan discord:test`, puis vérifier `DISCORD_WEBHOOK_URL` et les logs |
