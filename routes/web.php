<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ShopController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\Auth\CustomerLoginController;
use App\Http\Controllers\Auth\CustomerRegisterController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Client\ContactController;
use App\Http\Controllers\Client\CustomerController;
use App\Http\Controllers\Client\ShopController as ClientShopController;
use App\Http\Controllers\FAQController;
use App\Http\Controllers\CustomerForgotPasswordController;
use App\Http\Controllers\CustomerResetPasswordController;
use App\Http\Controllers\Client\ProfileController;
use App\Http\Controllers\Admin\LegalPageController;
use App\Http\Controllers\LegalController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Client\ArticleController as ClientArticleController;
// Routes principales
Route::get("/", [HomeController::class, "index"])->name("home");
Route::get("/about", [HomeController::class, "about"])->name("about");
Route::get("/contact", [HomeController::class, "contact"])->name("contact");
Route::get("/shop/produit", [\App\Http\Controllers\CatalogController::class, "index"])->name("chopp.roduit");
// Catégories et sous-catégories (buyhere)
Route::get("/categorie/{category:slug}", [\App\Http\Controllers\CatalogController::class, "category"])->name("categories.show");
// Alertes « prévenez-moi quand c'est disponible »
Route::post("/produit/{product:slug}/alerte", [\App\Http\Controllers\StockAlertController::class, "store"])
    ->middleware("throttle:8,1")
    ->name("stock-alerts.store");
Route::get("/alerte/{token}/annuler", [\App\Http\Controllers\StockAlertController::class, "cancel"])->name("stock-alerts.cancel");
// Boutiques
Route::prefix("boutiques")->group(function () {
    Route::get("/", [ClientShopController::class, "index"])->name(
        "shops.index",
    );
    Route::get("/{slug}", [ClientShopController::class, "show"])->name(
        "shops.show",
    );
});

Route::get("/politique-confidentialite", [
    LegalController::class,
    "privacyPolicy",
])->name("privacy.policy");
Route::get("/conditions-utilisation", [
    LegalController::class,
    "termsOfUse",
])->name("terms.of.use");

Route::prefix("blogs")
    ->name("client.articles.")
    ->group(function () {
        Route::get("/article", [ClientArticleController::class, "index"])->name(
            "index",
        );
        Route::get("/article/{slug}", [
            ClientArticleController::class,
            "show",
        ])->name("show");
        Route::post("/article/{slug}/comment", [
            ClientArticleController::class,
            "comment",
        ])->name("comment");
    });

// Routes de réinitialisation de mot de passe pour les clients
Route::prefix("customer")
    ->name("customer.")
    ->group(function () {
        // ... vos autres routes ...

        // Réinitialisation de mot de passe
        Route::get("/password/reset", [
            CustomerForgotPasswordController::class,
            "showLinkRequestForm",
        ])->name("password.request");

        Route::post("/password/email", [
            CustomerForgotPasswordController::class,
            "sendResetLinkEmail",
        ])->name("password.email");

        Route::get("/password/reset/{token}", [
            CustomerResetPasswordController::class,
            "showResetForm",
        ])->name("password.reset");

        Route::post("/password/reset", [
            CustomerResetPasswordController::class,
            "reset",
        ])->name("password.update");
    });

// Dans routes/web.php ou routes/auth.php

// Routes FAQ
Route::get("/faq", [FAQController::class, "index"])->name("faq");
Route::get("/faq/search", [FAQController::class, "search"])->name("faq.search");
Route::get("/api/faq", [FAQController::class, "apiIndex"])->name("faq.api");

// Pages supplémentaires
Route::get("/refill", [HomeController::class, "refill"])->name("refill");
Route::get("/warranty", [HomeController::class, "warranty"])->name("warranty");
//Route::get('/faq', [HomeController::class, 'faq'])->name('faq');
Route::get("/shipping-info", [HomeController::class, "shippingInfo"])->name(
    "shipping.info",
);
//Route::get('/privacy-policy', [HomeController::class, 'privacyPolicy'])->name('privacy.policy');
Route::get("/terms-of-service", [
    HomeController::class,
    "termsOfService",
])->name("terms.service");
Route::get("/return-refund", [HomeController::class, "returnRefund"])->name(
    "return.refund",
);

// Produits
Route::get("/products", [HomeController::class, "index"])->name(
    "products.index",
);
Route::get("/products/{product:slug}", [HomeController::class, "show"])->name(
    "products.show",
);

// Recherche de produits

Route::get("/search", [HomeController::class, "search"])->name(
    "products.search",
);
Route::post("/contact/submit", [ContactController::class, "submit"])->name(
    "contact.submit",
);

// ============================================
// ROUTES CLIENTS (CUSTOMER)
// ============================================

// Authentification clients - invités
Route::middleware("guest:customer")->group(function () {
    Route::get("/customer/login", [
        CustomerLoginController::class,
        "showLoginForm",
    ])->name("customer.login");
    Route::post("/customer/login", [CustomerLoginController::class, "login"]);
    Route::get("/customer/register", [
        CustomerRegisterController::class,
        "showRegistrationForm",
    ])->name("customer.register");
    Route::post("/customer/register", [
        CustomerRegisterController::class,
        "register",
    ]);
});

Route::middleware("auth:customer")
    ->prefix("profile")
    ->name("profile.")
    ->group(function () {
        Route::get("/", [ProfileController::class, "index"])->name("index");

        // panier
        Route::delete("/cart/clear", [
            ProfileController::class,
            "clearCart",
        ])->name("cart.clear");
        Route::delete("/cart/item/{id}", [
            ProfileController::class,
            "removeItem",
        ])->name("cart.remove");

        // commandes
        Route::post("/order/{order}/cancel", [
            ProfileController::class,
            "cancelOrder",
        ])->name("order.cancel");

        Route::get("/order/{order}", [
            ProfileController::class,
            "showOrder",
        ])->name("order.show");

        Route::post("/order/{order}/reorder", [
            ProfileController::class,
            "reorder",
        ])->name("order.reorder");

        Route::delete("/order/{order}/delete", [
            ProfileController::class,
            "deleteOrder",
        ])->name("order.delete");
    });

// Panier : accessible sans compte (invité identifié par sa session)
Route::prefix("cart")
    ->name("cart.")
    ->group(function () {
        Route::get("/", [CartController::class, "index"])->name("index");
        Route::post("/add/{product}", [CartController::class, "add"])->name(
            "add",
        );
        Route::put("/update/{cartItem}", [
            CartController::class,
            "update",
        ])->name("update");
        Route::delete("/remove/{cartItem}", [
            CartController::class,
            "destroy",
        ])->name("destroy");

        Route::match(["post", "delete"], "/clear", [
            CartController::class,
            "clear",
        ])->name("clear");
    });
// Anciennes URLs "my-account" : redirigées vers l'espace client (profile.*)
Route::middleware(["auth:customer"])->group(function () {
    Route::redirect("/my-account/dashboard", "/profile")->name("customer.dashboard");
    Route::redirect("/my-account/profile", "/profile")->name("customer.profile");
    Route::redirect("/my-account/orders", "/profile")->name("customer.orders.index");
    Route::redirect("/orders", "/profile")->name("orders.index");
});

// Factures PDF (admin, client propriétaire ou invité de la même session)
Route::get("/facture/{order}", [\App\Http\Controllers\InvoiceController::class, "download"])->name("invoice.download");
Route::get("/facture/{order}/voir", [\App\Http\Controllers\InvoiceController::class, "show"])->name("invoice.show");

// Checkout : commande possible avec ou sans compte
Route::prefix("checkout")
    ->name("checkout.")
    ->group(function () {
        Route::get("/", [CheckoutController::class, "index"])->name("index");
        Route::post("/process", [CheckoutController::class, "process"])
            ->middleware("throttle:12,1")
            ->name("process");
        Route::get("/success/{order}", [
            CheckoutController::class,
            "success",
        ])->name("success");
        Route::get("/cancel", [CheckoutController::class, "cancel"])->name(
            "cancel",
        );
    });

// Auth logout client → middleware auth
Route::middleware("auth:customer")
    ->post("/customer/logout", [CustomerLoginController::class, "logout"])
    ->name("customer.logout");

// ============================================
// ROUTES ADMIN (USER)
// ============================================

// Auth admin (l'inscription publique est désactivée)
Auth::routes(["register" => false]);

// Routes admin protégées
Route::middleware(["auth:web", "verified"])->group(function () {
    Route::get("/dashboard", \App\Http\Controllers\Admin\DashboardController::class)->name("dashboard");

    Route::middleware(["role:admin"])
        ->prefix("admin")
        ->name("admin.")
        ->group(function () {
            Route::resource("users", UserController::class);
            // Catégories et sous-catégories
            Route::resource("categories", \App\Http\Controllers\Admin\CategoryController::class)->except(["show"]);
            Route::post("categories/{category}/move", [\App\Http\Controllers\Admin\CategoryController::class, "move"])->name("categories.move");
            Route::post("categories/{category}/toggle", [\App\Http\Controllers\Admin\CategoryController::class, "toggle"])->name("categories.toggle");
            // Alertes de disponibilité
            Route::get("alertes", [\App\Http\Controllers\Admin\StockAlertController::class, "index"])->name("stock-alerts.index");
            Route::post("alertes/{alert}/whatsapp", [\App\Http\Controllers\Admin\StockAlertController::class, "whatsapp"])->name("stock-alerts.whatsapp");
            Route::post("alertes/{alert}/email", [\App\Http\Controllers\Admin\StockAlertController::class, "email"])->name("stock-alerts.email");
            Route::delete("alertes/{alert}", [\App\Http\Controllers\Admin\StockAlertController::class, "destroy"])->name("stock-alerts.destroy");
            Route::post("alertes/produit/{product}/prevenir", [\App\Http\Controllers\Admin\StockAlertController::class, "notifyProduct"])->name("stock-alerts.notify-product");
            Route::resource("articles", ArticleController::class);
            Route::resource("products", ProductController::class);
            Route::resource("customers", \App\Http\Controllers\Admin\CustomerController::class)->only(["index", "show", "destroy"]);

            Route::post("products/{product}/toggle-featured", [
                ProductController::class,
                "toggleFeatured",
            ])->name("products.toggle-featured");
            Route::resource("orders", OrderController::class);

            // Statistiques des ventes (+ export PDF)
            Route::get("reports/sales", [\App\Http\Controllers\Admin\SalesReportController::class, "index"])->name("reports.sales");
            Route::get("reports/sales/pdf", [\App\Http\Controllers\Admin\SalesReportController::class, "pdf"])->name("reports.sales.pdf");
            Route::post("orders/{order}/update-status", [
                OrderController::class,
                "updateStatus",
            ])->name("orders.update-status");
            Route::resource("shops", ShopController::class);
            Route::post("shops/geocode", [
                ShopController::class,
                "geocode",
            ])->name("shops.geocode");
            Route::get("shops/map", [ShopController::class, "map"])->name(
                "shops.map",
            );

            Route::resource("legal-pages", LegalPageController::class)->except([
                "create",
                "store",
                "destroy",
            ]);
            Route::get("/legal/{type}/history", [
                LegalPageController::class,
                "history",
            ])->name("legal-pages.history");
            Route::post("/legal/{type}/restore/{version}", [
                LegalPageController::class,
                "restore",
            ])->name("legal-pages.restore");
            Route::get("/legal/{type}/preview", [
                LegalPageController::class,
                "preview",
            ])->name("legal-pages.preview");
            Route::get("/legal-settings", [
                LegalPageController::class,
                "settings",
            ])->name("legal-pages.settings");
        });
});
