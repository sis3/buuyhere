# buyhere : boutique de gadgets en tout genre

## Installation (sur le serveur ou en local)

1. Remplacez les dossiers du projet par ceux de ce zip (`app`, `bootstrap`, `config`, `database`, `resources`, `routes`).
2. Copiez le dossier **`public/`** du zip dans le `public/` de votre projet : logo, favicon, image par défaut, images de démonstration.
3. Supprimez l'ancienne configuration AdminLTE si elle existe encore sur le serveur :
   - le fichier `config/adminlte.php` ;
   - le dossier `resources/views/vendor/adminlte`.
4. Lancez les migrations. Elles ajoutent :
   - la marque des produits ;
   - l'icône des catégories ;
   - la table des alertes de disponibilité.
   ```
   php artisan migrate
   ```
5. Videz les caches :
   ```
   php artisan optimize:clear
   ```
6. Remplissez la base avec les seeders (voir « Seeders » plus bas) :
   ```
   php artisan db:seed
   ```
7. Dans le `.env`, vérifiez :
   - **`MAIL_*`** : sans configuration email, les alertes par email ne peuvent pas partir. Elles restent alors « en attente » et se renvoient depuis l'admin.
   - **`SHOP_COUNTRY_CODE`** : indicatif ajouté aux numéros locaux pour WhatsApp (225 par défaut, 223 pour le Mali).
   - Les coordonnées de la boutique : `SHOP_NAME`, `SHOP_PHONE`, `SHOP_WHATSAPP`, `SHOP_EMAIL`, `SHOP_ADDRESS`.
8. Facultatif : le paquet AdminLTE n'est plus utilisé. Vous pouvez le retirer avec `composer remove jeroennoppen/laravel-adminlte`.

## Seeders

Tous les seeders peuvent être relancés sans créer de doublon.

| Commande | Ce qu'elle ajoute |
|---|---|
| `php artisan db:seed` | Tout ce qu'il faut pour démarrer (détail ci-dessous) |
| `php artisan db:seed --class=RoleSeeder` | Rôles admin, moderator, customer + compte administrateur |
| `php artisan db:seed --class=CategorySeeder` | 10 catégories et 34 sous-catégories |
| `php artisan db:seed --class=LegalPagesSeeder` | Politique de confidentialité et conditions d'utilisation buyhere |
| `php artisan db:seed --class=ProductSeeder` | 37 produits de démonstration rangés dans les catégories, avec images |
| `php artisan db:seed --class=ShopSeeder` | 3 points de vente fictifs (Abidjan Cocody, Abidjan Plateau, Bamako) |
| `php artisan db:seed --class=DemoSeeder` | 8 clients, 18 commandes sur les 2 derniers mois, 18 alertes de dispo, 3 articles de blog |

`php artisan db:seed` lance toujours RoleSeeder, CategorySeeder et LegalPagesSeeder.

Il ajoute aussi les données de démonstration (produits, points de vente, clients, commandes, alertes, articles) dans deux cas :
- hors production (`APP_ENV=local`) ;
- avec `SEED_DEMO=true` dans le `.env`.

Compte administrateur créé par RoleSeeder :
- par défaut : `admin@buyhere.local`, mot de passe `password` ;
- pour choisir avant de lancer le seeder : `ADMIN_EMAIL`, `ADMIN_PASSWORD` et `ADMIN_NAME` dans le `.env`.

**Changez ce mot de passe tout de suite en production.**

Les clients de démonstration ont tous le mot de passe `password` et une adresse en `@example.com`.

Pour repartir de zéro en local (attention, ceci efface toute la base) :
```
php artisan migrate:fresh --seed
```

## Nouvelle administration (sans AdminLTE)

La page d'erreur sur `/admin` venait d'AdminLTE. Toute l'administration a maintenant sa propre mise en page :
- `resources/views/admin/layouts/app.blade.php` : menu latéral, barre du haut, messages ;
- `resources/views/admin/layouts/guest.blade.php` : pages de connexion ;
- `resources/views/admin/partials/theme.blade.php` : couleurs et styles.

### Pages refaites
- **Connexion**, mot de passe oublié, nouveau mot de passe, confirmation, vérification de l'email.
- **Tableau de bord** :
  - ventes du mois, commandes en attente, alertes, produits épuisés ;
  - dernières commandes, produits les plus attendus, stock faible.
- **Produits** :
  - liste avec recherche et filtres (catégorie, stock, coups de cœur) ;
  - formulaire unique pour créer et modifier : photo principale + galerie, prix barré, stock, « Arrive bientôt », catégories en arbre avec la catégorie principale.
- **Catégories** (nouveau) :
  - arbre dépliable, sur autant de niveaux que nécessaire ;
  - ordre (monter / descendre), icône, image, visibilité, mise en avant sur l'accueil.
- **Alertes de disponibilité** (nouveau).
- **Commandes** : liste par statut, fiche avec boutons « Appeler » et « WhatsApp ».

### Pages reprises telles quelles, dans le nouveau thème
Clients, statistiques, blog, points de vente, pages légales, administrateurs, création et modification de commande.

### Éditeur de texte
TinyMCE (clé d'essai expirée) est remplacé par Quill, gratuit et sans clé. Il sert pour :
- les produits ;
- les articles ;
- les pages légales.

## Catégories et sous-catégories

- Une catégorie peut contenir des sous-catégories, qui peuvent elles-mêmes en contenir (ex. : Audio > Écouteurs > Écouteurs sans fil).
- Un produit peut être rangé dans plusieurs catégories, dont une principale. La principale sert au fil d'Ariane et aux cartes produit.
- Côté site :
  - bouton **« Toutes les catégories »** qui ouvre un grand menu, comme sur Amazon : catégories à gauche, sous-catégories à droite ;
  - pages de catégorie `/categorie/{nom}`, qui montrent aussi les produits des sous-catégories ;
  - sous-catégories cliquables en haut de page ;
  - filtres : budget, « disponible tout de suite », promotions, coups de cœur ;
  - menu mobile en accordéon.
- Le menu du site est mis en cache 10 minutes et se met à jour dès qu'une catégorie est modifiée.
- L'ancienne liste fixe de rayons (`product_types` dans `config/shop.php`) est supprimée.

## Alertes « Prévenez-moi quand c'est disponible »

### Côté client
- Sur un produit épuisé ou « Arrive bientôt », un bloc « On vous prévient ? » s'affiche.
- Le client choisit Email, WhatsApp ou les deux, puis laisse ses coordonnées. Il n'a pas besoin de compte.
- Sur les cartes produit, une cloche remplace le bouton panier.

### Retour en stock
Dès qu'un produit redevient achetable (stock ajouté, « Arrive bientôt » décoché ou produit remis en ligne), quel que soit l'endroit du changement (admin, annulation de commande…) :
- les **emails partent automatiquement**, avec le lien du produit et un lien pour se désinscrire ;
- un message **Discord** prévient l'équipe : nombre d'emails envoyés et de WhatsApp à faire ;
- les **WhatsApp** apparaissent dans **Admin > Alertes de dispo** : un clic ouvre WhatsApp avec le message et le lien déjà remplis.

### Autres points
- Une même personne n'est pas inscrite deux fois pour le même produit.
- Une personne déjà prévenue ne reçoit rien de plus lors d'un second réassort.

### Fichiers
- `app/Models/StockAlert.php`
- `app/Services/StockAlertService.php`
- `app/Observers/ProductObserver.php`
- `app/Mail/BackInStockMail.php`
- `resources/views/emails/back-in-stock.blade.php`
- `app/Http/Controllers/StockAlertController.php` (site)
- `app/Http/Controllers/Admin/StockAlertController.php` (admin)

## Site : gadgets en tout genre
- Les textes ne parlent plus seulement d'électronique : accueil, méta-descriptions, à propos, FAQ, blog, recherche.
- La boutique affiche aussi les produits épuisés ou à venir, placés après ceux disponibles, pour qu'on puisse demander une alerte.
- Dates en français dans tout le site et l'admin.

## Fichiers backend ajoutés ou modifiés
- Contrôleurs :
  - `CatalogController` (boutique et catégories) ;
  - `Admin/CategoryController`, `Admin/StockAlertController`, `Admin/DashboardController` ;
  - `Admin/ProductController` réécrit : catégories, galerie, recherche, filtres, adresse unique pour chaque produit.
- Modèles : `Category` (arbre, cache, icône), `Product` (disponibilité, alertes, catégorie affichée), `StockAlert`.
- Migrations :
  - `2026_12_23_000001_add_icon_to_categories_table.php` ;
  - `2026_12_23_000002_create_stock_alerts_table.php`.
- Seeders : voir la section « Seeders » (RoleSeeder, ShopSeeder et LegalPagesSeeder repris pour buyhere, DemoSeeder ajouté).
- `routes/web.php` :
  - `/categorie/{slug}` ;
  - `/produit/{slug}/alerte` ;
  - `/alerte/{token}/annuler` ;
  - `admin/categories`, `admin/alertes`.
- `app/Providers/AppServiceProvider.php` : surveillance des produits, menu des catégories, compteurs de l'admin.

## Notifications Discord
Même salon que SODA. Chaque message commence par **[BUYHERE]**, y compris les nouvelles alertes de retour en stock.
