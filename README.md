# buyhere

 🇬🇧 English

Online store for **all kinds of gadgets**: home, kitchen, phones, audio, beauty, car, sport, games and gift ideas.
Customers can order without an account and **pay on delivery**.

The application is built with **Laravel**. It includes:
- a customer website;
- a custom-built admin panel;
- back-in-stock alerts;
- Discord notifications.

The interface is in French.

---

## Contents

1. [Features](#features)
2. [Requirements](#requirements)
3. [Installation](#installation)
4. [.env configuration](#env-configuration)
5. [Seeders and demo data](#seeders-and-demo-data)
6. [Using the admin panel](#using-the-admin-panel)
7. [Back-in-stock alerts](#back-in-stock-alerts)
8. [Discord notifications](#discord-notifications)
9. [Useful artisan commands](#useful-artisan-commands)
10. [Project structure](#project-structure)
11. [Going to production](#going-to-production)
12. [Troubleshooting](#troubleshooting)

---

## Features

### Customer website
- **Home page**:
  - animated showcase of the latest products;
  - category tiles;
  - featured products, new arrivals and latest blog posts.
- **Categories and subcategories**, as many levels deep as needed:
  - an "All categories" mega menu (categories on the left, subcategories on the right);
  - an accordion menu on mobile;
  - one page per category (`/categorie/{name}`), which also lists products from its subcategories.
- **Shop**:
  - search;
  - filters for budget, "available now", promotions and featured;
  - sorting by date, price or name;
  - available products are listed first.
- **Product page**:
  - photo gallery with hover zoom;
  - strikethrough price and amount saved;
  - live stock status;
  - quantity picker;
  - product question by WhatsApp;
  - related products.
- **"Notify me" alert** on out-of-stock or "Coming soon" products: the customer chooses email, WhatsApp or both.
- **Add to cart without reloading**: the product thumbnail flies to the cart, the counter animates and a message confirms the addition.
- **Checkout**:
  - with or without an account;
  - cash on delivery;
  - PDF invoice.
- **Customer account**:
  - order history;
  - cancellation while the order is still pending;
  - one-click reorder;
  - invoices.
- **Information pages**:
  - FAQ with instant search;
  - contact;
  - about;
  - store locations on a map;
  - blog;
  - legal pages.
- **Design**:
  - logo colors, mobile-friendly;
  - light animations, turned off if the visitor has asked their device to reduce motion;
  - floating WhatsApp button.

### Admin panel (`/dashboard`, `/admin/...`)
- **Dashboard**:
  - monthly sales, pending orders, alerts, out-of-stock products;
  - latest orders, most-awaited products, low stock.
- **Products**:
  - search and filters (category, stock, featured);
  - main photo and gallery;
  - strikethrough price, stock, "Coming soon";
  - several categories per product, one of them main.
- **Categories**:
  - collapsible tree, as many levels deep as needed;
  - order, icon, image, visibility, featured on the home page.
- **Stock alerts**:
  - list of people to notify;
  - one-click WhatsApp sending;
  - email resend.
- **Orders**:
  - tabs by status;
  - order page with "Call" and "WhatsApp" buttons;
  - status update;
  - PDF invoice.
- **Customers**, **Sales statistics** (charts and PDF export).
- **Blog**, **Store locations** (map), **Legal pages** (version history and restore).
- **Administrators**, with roles.

---

## Requirements

- **PHP 8.2** or newer, with these extensions:
  - `pdo_mysql` (or `pdo_sqlite`);
  - `mbstring`, `openssl`, `fileinfo`, `gd`, `xml`, `zip`.
- **Composer 2**
- **MySQL 8** / **MariaDB 10.6+**, or **SQLite**
- A web server (Apache or Nginx) whose document root points to the `public/` folder.
- An SMTP email account, for orders and back-in-stock alerts.

Main packages:
- `laravel/framework`;
- `laravel/ui` (admin login);
- `spatie/laravel-permission` (roles);
- `barryvdh/laravel-dompdf` (PDF invoices and reports).

Loaded from a CDN, nothing to install:
- Bootstrap 5 and Font Awesome 6;
- Sora and Figtree fonts;
- Quill text editor;
- Chart.js.

---

## Installation

```bash
# 1. Get the project, then install PHP dependencies
composer install

# 2. Create the configuration file
cp .env.example .env
php artisan key:generate

# 3. Fill in the database and buyhere settings in .env (see below)

# 4. Create the tables
php artisan migrate

# 5. Fill the database (admin, categories, legal pages, + demo data outside production)
php artisan db:seed

# 6. Public link for uploaded files
php artisan storage:link

# 7. Clear caches
php artisan optimize:clear
```

Then log in at `/login` with the admin account. Default: `admin@buyhere.local` / `password`.

> The project's `public/` folder holds the logo, favicon and demo images (`public/assets/buyhere/`, `public/images/products/demo/`). Deploy it along with the rest of the code.

### Upgrading an install that used AdminLTE

AdminLTE is no longer used. On an older install:

```bash
rm -f config/adminlte.php
rm -rf resources/views/vendor/adminlte lang/vendor/adminlte
composer remove jeroennoppen/laravel-adminlte   # optional
php artisan migrate
php artisan optimize:clear
```

---

## .env configuration

### Database and application

```env
APP_NAME=buyhere
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com       # used in email and Discord links

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=buyhere
DB_USERNAME=...
DB_PASSWORD=...
```

### Store

| Variable | Purpose | Default |
|---|---|---|
| `SHOP_NAME` | Name shown in emails, Discord and invoices | `buyhere` |
| `SHOP_PHONE` | Phone number shown on the site | `+225 07 89 46 17 30` |
| `SHOP_WHATSAPP` | WhatsApp number, digits only, with country code | `2250789461730` |
| `SHOP_COUNTRY_CODE` | Country code added to numbers entered without one (225 Côte d'Ivoire, 223 Mali) | `225` |
| `SHOP_EMAIL` | Contact email shown on the site | empty |
| `SHOP_ADDRESS` | Address shown on the site | `Abidjan, Côte d'Ivoire` |
| `SHOP_ORDER_EMAIL` | Email that receives every new order | empty |
| `SHOP_CURRENCY` | Currency | `FCFA` |
| `SHOP_SHIPPING_FEE` | Delivery fee (0 = confirmed by phone) | `0` |
| `SHOP_FREE_SHIPPING_THRESHOLD` | Order amount above which delivery is free | empty |
| `SHOP_TAX_RATE` | Tax rate | `0` |
| `SHOP_MAX_QTY` | Maximum quantity of one product per order | `10` |
| `SHOP_LEGAL_ID` | Legal notice at the bottom of emails (e.g. company registration number) | empty |

### Email (required for back-in-stock alerts)

```env
MAIL_MAILER=smtp
MAIL_HOST=...
MAIL_PORT=587
MAIL_USERNAME=...
MAIL_PASSWORD=...
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@your-domain.com
MAIL_FROM_NAME="buyhere"
```

### Discord and first admin account

```env
DISCORD_WEBHOOK_URL=            # empty = channel shared with SODA (see "Discord notifications")

ADMIN_EMAIL=admin@buyhere.local # used by RoleSeeder
ADMIN_PASSWORD=password
ADMIN_NAME="Administrateur buyhere"

SEED_DEMO=false                 # true = add demo data even in production
```

---

## Seeders and demo data

Every seeder can be run again safely: it updates existing records instead of creating duplicates.

| Command | Content |
|---|---|
| `php artisan db:seed` | Always: roles and admin, categories, legal pages. Outside production (or with `SEED_DEMO=true`): all the demo data |
| `php artisan db:seed --class=RoleSeeder` | `admin`, `moderator`, `customer` roles + admin account, with email already verified |
| `php artisan db:seed --class=CategorySeeder` | 10 categories and 34 subcategories |
| `php artisan db:seed --class=LegalPagesSeeder` | Privacy policy and terms of use |
| `php artisan db:seed --class=ProductSeeder` | 37 products filed in categories, with images. Some are on sale, out of stock or "Coming soon" |
| `php artisan db:seed --class=ShopSeeder` | 3 fictional store locations (Abidjan Cocody, Abidjan Plateau, Bamako) |
| `php artisan db:seed --class=DemoSeeder` | 8 customers, 18 orders over 2 months, 18 stock alerts, 3 blog posts |

- Demo customers all use the password `password` and an `@example.com` address.
- To start over locally: `php artisan migrate:fresh --seed`. **This command wipes the whole database.**

---

## Using the admin panel

### Organising the catalogue
1. **Catégories > Nouvelle catégorie.** Leave "Rangée dans" (parent) empty for a top-level category, or choose a parent to make it a subcategory.
2. Pick an icon: it appears in the site menu.
3. Tick **Mise en avant sur l'accueil** to show the category in the home page tiles.
4. Change the order with the ↑ ↓ arrows in the list.

Deleting a category does not delete its products. Its subcategories move up one level.

### Adding a product
1. **Produits > Nouveau produit.**
2. Fill in the name, description, main photo and extra photos.
3. Enter the price, and optionally a strikethrough price for a promotion. Stock cannot be negative.
4. Tick the **categories**. Ticking a subcategory also ticks its parent category. The most specific one becomes the **main** category: it is used for breadcrumbs and product cards.
5. Choose the visibility:
   - **En ligne** (online): the product is visible on the site;
   - **Arrive bientôt** (coming soon): the product is shown but not yet for sale, and customers can ask for an alert;
   - **Coup de cœur** (featured): the product is highlighted on the home page.

At 0 stock, the product stays visible with an "Épuisé" (out of stock) label and the alert form.

### Handling an order
1. **Commandes > En attente** (pending), then open the order.
2. **Call** or **WhatsApp** the customer to confirm.
3. Set the order to **En traitement** (processing), then **Terminée** (completed) after delivery.

A **cancelled** order puts its products back in stock, which can trigger back-in-stock alerts.

---

## Back-in-stock alerts

```
Customer: product out of stock / "Coming soon"  ──►  "Notify me?" form
                                                        (email, WhatsApp or both)
                                                               │
Admin: adds stock, unticks "Coming soon"  ─────────────────────┤
       or cancels an order                                     │
                                                               ▼
                                         ProductObserver: the product can be bought again
                                                               │
                         ┌─────────────────────────────────────┼─────────────────────────────┐
                         ▼                                     ▼                             ▼
              Emails sent automatically          Discord message to the team    WhatsApp to send:
              (product link + unsubscribe         (number of emails and          Admin > Alertes de dispo,
               link)                               WhatsApp messages)            one click opens WhatsApp
                                                                                 with the message ready
```

- **Automatic**: emails go out right after the save, wherever the change happens (admin, order cancellation…).
- **WhatsApp**: sending WhatsApp messages automatically requires a paid provider (WhatsApp Business API). Here the admin clicks "Envoyer" (Send) and WhatsApp opens with the message and product link already filled in.
- **Only once**: a person who has been notified gets nothing more for that product. The same person is never signed up twice.
- **Unsubscribe**: every email has a "stop alerts for this product" link.
- **Manual send**: on an available product that still has pending alerts, the **Prévenir maintenant** (notify now) button sends the emails straight away.
- **Email that fails**: it stays pending, the error is written to `storage/logs/laravel.log`, and the email can be resent from the admin panel.

Related files:
- `app/Models/StockAlert.php`
- `app/Services/StockAlertService.php`
- `app/Observers/ProductObserver.php`
- `app/Mail/BackInStockMail.php`
- `resources/views/emails/back-in-stock.blade.php`

---

## Discord notifications

The team receives on Discord:
- every new order, with the PDF invoice attached;
- back-in-stock events that have people to notify;
- site errors.

- Every message starts with **🔷 [BUYHERE]** and comes from "buyhere Commandes", "buyhere Alertes" or "buyhere Erreurs". This tells them apart from SODA's messages, which share the same channel.
- To use another channel, put its webhook in `DISCORD_WEBHOOK_URL`, then run `php artisan config:clear`.
- To test:
  - `php artisan discord:test` sends a test message;
  - `php artisan discord:test --order` resends the latest order.

> ⚠️ The shared channel's webhook is written in `app/Support/DiscordNotifier.php`. Do not publish this file in a public repository. If the URL has leaked, create a new webhook in Discord.

---

## Useful artisan commands

| Command | Effect |
|---|---|
| `php artisan discord:test [--order]` | Tests the Discord notification |
| `php artisan orders:delete-old` | Deletes cancelled orders older than one month (run daily by the scheduler) |
| `php artisan cart:fix-sessions` | Repairs carts whose session no longer matches |
| `php artisan sodafill:install-legal-pages` | Reinstalls the default legal pages |
| `php artisan optimize:clear` | Clears all caches (config, routes, views, app cache) |

For scheduled tasks to run, add this line to the server's cron:

```cron
* * * * * cd /path/to/buyhere && php artisan schedule:run >> /dev/null 2>&1
```

---

## Project structure

```
app/
├── Http/Controllers/
│   ├── HomeController.php            Home, product page, search
│   ├── CatalogController.php         Shop and category pages
│   ├── StockAlertController.php      Alert sign-up / unsubscribe
│   ├── CartController.php, CheckoutController.php, ...
│   └── Admin/
│       ├── DashboardController.php   Dashboard
│       ├── ProductController.php     Products (categories, gallery, filters)
│       ├── CategoryController.php    Categories and subcategories
│       ├── StockAlertController.php  Back-in-stock alerts
│       └── OrderController.php, CustomerController.php, SalesReportController.php, ...
├── Models/                           Product, Category, StockAlert, Order, Customer, ...
├── Observers/ProductObserver.php     Triggers alerts when a product is back in stock
├── Services/StockAlertService.php    Sends alerts, builds WhatsApp links
├── Support/DiscordNotifier.php       Discord messages tagged [BUYHERE]
└── Providers/AppServiceProvider.php  Observer, category menu, admin counters

config/shop.php                       Store settings (read from .env)

database/
├── migrations/                       Including 2026_12_23_*: category icon, stock alerts
└── seeders/                          Role, Category, Product, Shop, LegalPages, Demo

resources/views/
├── client/                           Website
│   ├── home/layouts/app.blade.php    Site layout (header, mega menu, footer)
│   ├── partials/bh-theme.blade.php   Colors, typography, animations
│   ├── partials/bh-scripts.blade.php Cart without reload, menus, animations
│   └── partials/product-card.blade.php
├── admin/                            Admin panel
│   ├── layouts/app.blade.php         Admin layout (sidebar, top bar)
│   ├── layouts/guest.blade.php       Login pages
│   ├── partials/theme.blade.php      Admin styles
│   └── products/, categories/, stock-alerts/, orders/, ...
├── auth/                             Admin login and password reset
└── emails/back-in-stock.blade.php    "Back in stock" email

public/
├── assets/buyhere/                   Logo, favicon
└── images/products/demo/             Demo product images

routes/web.php                        Website and admin routes
```

### Theme colors

| Role | Color |
|---|---|
| Primary (logo petrol blue) | `#1B5778` |
| Hover / active | `#123F58` |
| Dark backgrounds (navy) | `#0E2233` |
| Text | `#1F252C` |
| Secondary text | `#6E757D` |
| Bright accent | `#3FB4E5` |
| Promotions | `#E8833A` |

---

## Going to production

- [ ] `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` set to the real `https://` domain
- [ ] Change the password of the admin account created by the seeder
- [ ] Configure `MAIL_*` and send a test email
- [ ] `php artisan migrate --force`
- [ ] `php artisan db:seed --force`. Without `SEED_DEMO=true`, no fake orders or customers are created.
- [ ] `php artisan storage:link`
- [ ] `php artisan config:cache && php artisan route:cache && php artisan view:cache`
- [ ] `schedule:run` cron in place
- [ ] Web server write access to:
  - `storage/` and `bootstrap/cache/`;
  - `public/images/products/`, `public/images/categories/` and `public/images/articles/`.
- [ ] Replace the Facebook, Instagram and TikTok links in the footer (`resources/views/client/home/layouts/app.blade.php`)
- [ ] `php artisan discord:test`

---

## Troubleshooting

| Problem | Fix |
|---|---|
| Error page on `/admin` mentioning `adminlte` | Old AdminLTE files remain: see [Upgrading an install that used AdminLTE](#upgrading-an-install-that-used-adminlte), then `php artisan optimize:clear` |
| "stock_alerts table doesn't exist" error | `php artisan migrate` |
| Category menu doesn't update | It is cached for 10 minutes and cleared on every category change. Otherwise: `php artisan cache:clear` |
| Alert emails are not sent | Check `MAIL_*`, then read `storage/logs/laravel.log`. Resend from Admin > Alertes de dispo |
| WhatsApp link goes to the wrong number | Check `SHOP_COUNTRY_CODE` (the code added to numbers entered without one) |
| Can't access the admin panel after logging in | The account needs the `admin` role and a verified email: run `php artisan db:seed --class=RoleSeeder` again |
| Products flagged "À ranger" in the admin | They have no category: open them and tick one |
| Missing product images | Copy the project's `public/` folder and check write access on `public/images/products/` |
| No Discord message | `php artisan discord:test`, then check `DISCORD_WEBHOOK_URL` and the logs |
