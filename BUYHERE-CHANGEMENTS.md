# buyhere : passage de SODA à une boutique de gadgets et d'électronique

## Installation (sur le serveur ou en local)

1. Remplacez les dossiers du projet par ceux de ce zip (`app`, `config`, `database`, `resources`, `routes`…).
2. Copiez le dossier **`public/`** du zip dans le `public/` de votre projet : il contient le logo, le favicon, l'image par défaut et les images de démonstration.
3. Lancez la nouvelle migration (ajoute la colonne « marque » aux produits) :
   ```
   php artisan migrate
   ```
4. Videz les caches :
   ```
   php artisan optimize:clear
   ```
5. Facultatif, pour avoir 8 produits de démonstration :
   ```
   php artisan db:seed --class=ProductSeeder
   ```
6. Dans le `.env`, mettez à jour au besoin : `SHOP_NAME=buyhere`, `SHOP_PHONE`, `SHOP_WHATSAPP`, `SHOP_EMAIL`, `SHOP_ADDRESS`.

## Ce qui a changé

### Site client (nouveau front)
- Nouveau gabarit : `resources/views/client/home/layouts/app.blade.php`
  - en-tête avec recherche, compte, panier et barre des rayons ;
  - pied de page, bouton et fenêtre WhatsApp aux couleurs buyhere.
- Thème commun : `resources/views/client/partials/bh-theme.blade.php` (couleurs du logo, typographies Sora et Figtree).
- Animations : `resources/views/client/partials/bh-scripts.blade.php`
  - apparition des éléments au défilement ;
  - ajout au panier sans recharger la page, avec la vignette qui vole vers le panier, le compteur qui rebondit et un message de confirmation ;
  - l'en-tête se resserre quand on fait défiler la page.
  - Les animations sont coupées si le visiteur a demandé « réduire les animations » dans son système.
- Carte produit réutilisable : `resources/views/client/partials/product-card.blade.php`.
- Pages réécrites :
  - accueil (vitrine animée des derniers produits) ;
  - boutique avec filtres par rayon et par budget ;
  - fiche produit (loupe, galerie, quantité, WhatsApp) ;
  - recherche, FAQ, contact et à propos.
- Pages recolorées et renommées : panier, commande, confirmation, compte client, connexion et inscription, blog, points de vente, pages légales.

### Rayons (catégories)
- Liste dans `config/shop.php` → `product_types` (téléphones, audio, montres, informatique, gaming, photo, maison, accessoires).
- Modifiez-la à cet endroit : le menu, les filtres et le formulaire admin suivent automatiquement.

### Administration
- Couleurs buyhere, logo et favicon : `resources/views/vendor/adminlte/partials/buyhere-theme.blade.php` (chargé par `master.blade.php`) et `config/adminlte.php`.
- Formulaire produit : nouveaux champs **Rayon**, **Marque** et **Prix barré** (`resources/views/admin/products/create|edit.blade.php`).
- Ces champs sont acceptés par `Admin/ProductController` (validation uniquement).

### Backend : seules retouches
- `HomeController@index` transmet aussi `recentProducts` à l'accueil.
- `FAQController` contient les nouvelles questions et réponses. La recherche FAQ, qui renvoyait une page inexistante, fonctionne de nouveau.
- Migration `2026_12_14_000000_add_vendor_to_products_table.php` : ajoute la colonne `vendor` (la marque), déjà prévue par le modèle.
- `ProductSeeder` : produits de démonstration buyhere à la place des produits Sodafill.
- Noms « Sodafill » remplacés par « buyhere » dans :
  - les emails ;
  - les notifications Discord ;
  - les valeurs par défaut des factures.

### Notifications Discord
- buyhere utilise le **même salon Discord que SODA**.
- Chaque message est marqué pour qu'on sache de quel site il vient :
  - l'expéditeur s'appelle « buyhere Commandes » ou « buyhere Erreurs » ;
  - le texte commence par 🔷 **[BUYHERE]** ;
  - l'adresse du site est ajoutée si `APP_URL` est renseignée.
- Le marquage se fait dans `DiscordNotifier::send()`, donc il s'applique aussi aux erreurs Laravel et à `php artisan discord:test`.
- Correction : la facture PDF est maintenant vraiment jointe au message de commande. Avant, elle était préparée mais jamais envoyée.
- Pour changer de salon plus tard, mettez simplement `DISCORD_WEBHOOK_URL` dans le `.env`.

### Non modifié
- Routes, panier, commande, paiement à la livraison, factures, comptes clients, rôles : la logique reste la même.
- `database/database.sqlite` n'a pas été touchée : elle contient encore les anciens produits Sodafill.
