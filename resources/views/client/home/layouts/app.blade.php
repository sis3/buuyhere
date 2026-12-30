{{-- Gabarit principal du site client buyhere --}}
@php
    $navCategories = $navCategories ?? collect();
    $currentCategoryId = optional(request()->route('category'))->id;
    $shopName = config('shop.name', 'buyhere');
    $logo = asset('assets/buyhere/logo-buyhere.png');
    $logoLight = asset('assets/buyhere/logo-buyhere-light.png');
@endphp
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0E2233">
    <script>document.documentElement.classList.add('js');</script>

    <title>@yield('title', 'buyhere : gadgets en tout genre livrés chez vous')</title>
    <meta name="description" content="@yield('meta-description', 'Gadgets en tout genre : maison, cuisine, téléphonie, audio, beauté, auto, jeux et idées cadeaux. Commandez sur buyhere et payez à la livraison.')">
    @yield('meta')

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="buyhere">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', 'buyhere')">
    <meta property="og:description" content="@yield('meta-description')">
    <meta property="og:image" content="@yield('og-image', $logo)">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', 'buyhere')">
    <meta name="twitter:image" content="@yield('og-image', $logo)">

    <link rel="icon" type="image/png" href="{{ asset('assets/buyhere/favicon-buyhere.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('assets/buyhere/apple-touch-icon.png') }}">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=sora:500,600,700|figtree:400,500,600,700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    @include('client.partials.bh-theme')
    @yield('styles')
</head>
<body>
    <a href="#main-content" class="bh-skip">Aller au contenu</a>

    {{-- Bandeau d'information --}}
    <div class="bh-topbar">
        <div class="container">
            <span><i class="fas fa-truck-fast"></i>Livraison rapide et paiement à la livraison</span>
            <span class="d-none d-md-inline">
                <a href="tel:{{ preg_replace('/\s+/', '', config('shop.phone')) }}"><i class="fas fa-phone"></i>{{ config('shop.phone') }}</a>
            </span>
        </div>
    </div>

    {{-- En-tête --}}
    <header class="bh-header">
        <div class="container">
            <div class="bh-header__row">
                <button class="bh-icon-btn d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasMenu" aria-label="Ouvrir le menu">
                    <i class="fas fa-bars"></i>
                </button>

                <a href="{{ route('home') }}" class="bh-logo" aria-label="buyhere, retour à l'accueil">
                    <img src="{{ $logo }}" alt="buyhere" width="190" height="58">
                </a>

                <form action="{{ route('chopp.roduit') }}" method="GET" class="bh-search d-none d-md-block" role="search">
                    <label for="bhSearch" class="visually-hidden">Rechercher un produit</label>
                    <input type="search" id="bhSearch" name="search" value="{{ request('search') }}"
                           placeholder="Rechercher un gadget, un accessoire, une idée cadeau…" autocomplete="off">
                    <button type="submit" aria-label="Rechercher"><i class="fas fa-magnifying-glass"></i></button>
                </form>

                <div class="bh-actions">
                    <button type="button" class="bh-icon-btn d-md-none" data-bs-toggle="collapse" data-bs-target="#bhMobileSearch" aria-label="Rechercher">
                        <i class="fas fa-magnifying-glass"></i>
                    </button>

                    @auth('customer')
                        @php $customer = Auth::guard('customer')->user(); @endphp
                        <div class="dropdown">
                            <button class="bh-icon-btn" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Mon compte">
                                <span class="bh-avatar">{{ $customer->initials }}</span>
                                <span class="d-none d-xl-inline">{{ \Illuminate\Support\Str::of($customer->name)->before(' ') }}</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                                <li class="px-3 py-2 small text-muted">{{ $customer->email }}</li>
                                <li><a class="dropdown-item" href="{{ route('profile.index') }}"><i class="fas fa-box me-2"></i>Mes commandes</a></li>
                                <li><a class="dropdown-item" href="{{ route('cart.index') }}"><i class="fas fa-cart-shopping me-2"></i>Mon panier</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('customer.logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item"><i class="fas fa-right-from-bracket me-2"></i>Se déconnecter</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <a href="{{ route('customer.login') }}" class="bh-icon-btn" aria-label="Se connecter">
                            <i class="far fa-user"></i><span class="d-none d-xl-inline">Se connecter</span>
                        </a>
                    @endauth

                    <a href="{{ route('cart.index') }}" class="bh-icon-btn bh-cart-link" aria-label="Panier ({{ $cartCount ?? 0 }} article(s))">
                        <span class="bh-cart-icon"><i class="fas fa-cart-shopping"></i><span class="cart-badge" @if(($cartCount ?? 0) < 1) hidden @endif>{{ $cartCount ?? 0 }}</span></span><span class="d-none d-xl-inline ms-1">Panier</span>
                    </a>

                    @auth('web')
                        <a href="{{ route('dashboard') }}" class="bh-icon-btn" title="Administration" aria-label="Administration">
                            <i class="fas fa-gauge"></i>
                        </a>
                    @endauth
                </div>
            </div>

            <div class="collapse d-md-none pb-3" id="bhMobileSearch">
                <form action="{{ route('chopp.roduit') }}" method="GET" class="bh-search" role="search">
                    <input type="search" name="search" value="{{ request('search') }}" placeholder="Rechercher un produit" aria-label="Rechercher un produit">
                    <button type="submit" aria-label="Rechercher"><i class="fas fa-magnifying-glass"></i></button>
                </form>
            </div>
        </div>

        {{-- Catégories --}}
        <nav class="bh-cats d-none d-lg-block" aria-label="Catégories">
            <div class="container bh-cats__row">
                <button type="button" class="bh-cats__all" id="bhMegaBtn" aria-expanded="false" aria-controls="bhMega">
                    <i class="fas fa-bars-staggered"></i>Toutes les catégories<i class="fas fa-chevron-down bh-cats__chev"></i>
                </button>
                <ul class="bh-cats__list">
                    @foreach($navCategories->take(7) as $root)
                        <li><a href="{{ $root->url }}" class="{{ $currentCategoryId === $root->id ? 'active' : '' }}">{{ $root->name }}</a></li>
                    @endforeach
                    <li class="is-deal"><a href="{{ route('chopp.roduit', ['promo' => 1]) }}" class="{{ request('promo') ? 'active' : '' }}"><i class="fas fa-bolt"></i>Promos</a></li>
                </ul>
            </div>

            {{-- Méga-menu : catégories à gauche, sous-catégories à droite --}}
            <div class="bh-mega" id="bhMega" hidden>
                <div class="container">
                    <div class="bh-mega__panel">
                        <ul class="bh-mega__roots" role="list">
                            @foreach($navCategories as $i => $root)
                                <li>
                                    <a href="{{ $root->url }}" class="bh-mega__root {{ $i === 0 ? 'is-active' : '' }}" data-mega="{{ $root->id }}">
                                        <i class="fas {{ $root->icon_class }}"></i><span>{{ $root->name }}</span><i class="fas fa-chevron-right"></i>
                                    </a>
                                </li>
                            @endforeach
                            <li><a href="{{ route('chopp.roduit') }}" class="bh-mega__root bh-mega__root--all"><i class="fas fa-grip"></i><span>Toute la boutique</span></a></li>
                        </ul>
                        @foreach($navCategories as $i => $root)
                            <div class="bh-mega__content" data-mega-panel="{{ $root->id }}" @if($i > 0) hidden @endif>
                                <div class="bh-mega__head">
                                    <strong>{{ $root->name }}</strong>
                                    <a href="{{ $root->url }}" class="bh-link">Tout voir <i class="fas fa-arrow-right"></i></a>
                                </div>
                                @if($root->children->isNotEmpty())
                                    <div class="bh-mega__grid">
                                        @foreach($root->children as $child)
                                            <div class="bh-mega__group">
                                                <a href="{{ $child->url }}" class="bh-mega__sub">{{ $child->name }}</a>
                                                @foreach($child->children->take(6) as $leaf)
                                                    <a href="{{ $leaf->url }}" class="bh-mega__leaf">{{ $leaf->name }}</a>
                                                @endforeach
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="text-muted mb-0">Découvrez tous les produits de cette catégorie.</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </nav>
    </header>

    {{-- Menu mobile --}}
    <div class="offcanvas offcanvas-start bh-offcanvas" tabindex="-1" id="offcanvasMenu" aria-labelledby="offcanvasMenuLabel">
        <div class="offcanvas-header">
            <img src="{{ $logo }}" alt="buyhere" height="30" style="height:30px;width:auto" id="offcanvasMenuLabel">
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Fermer"></button>
        </div>
        <div class="offcanvas-body">
            @auth('customer')
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="bh-avatar">{{ Auth::guard('customer')->user()->initials }}</span>
                    <div class="small"><strong class="d-block">{{ Auth::guard('customer')->user()->name }}</strong><span class="text-muted">{{ Auth::guard('customer')->user()->email }}</span></div>
                </div>
            @else
                <div class="d-grid gap-2 mb-2">
                    <a href="{{ route('customer.login') }}" class="bh-btn bh-btn--primary">Se connecter</a>
                    <a href="{{ route('customer.register') }}" class="bh-btn bh-btn--ghost">Créer un compte</a>
                </div>
            @endauth

            <h6>Catégories</h6>
            <nav class="bh-tree" aria-label="Catégories">
                <a class="nav-link" href="{{ route('chopp.roduit') }}"><i class="fas fa-grip"></i>Toute la boutique</a>
                @foreach($navCategories as $root)
                    @if($root->children->isNotEmpty())
                        <div class="bh-tree__item">
                            <button class="nav-link bh-tree__toggle" type="button" data-bs-toggle="collapse" data-bs-target="#mcat{{ $root->id }}" aria-expanded="false">
                                <i class="fas {{ $root->icon_class }}"></i>{{ $root->name }}<i class="fas fa-chevron-down ms-auto bh-tree__chev"></i>
                            </button>
                            <div class="collapse" id="mcat{{ $root->id }}">
                                <a class="bh-tree__sub" href="{{ $root->url }}">Tout {{ $root->name }}</a>
                                @foreach($root->children as $child)
                                    <a class="bh-tree__sub" href="{{ $child->url }}">{{ $child->name }}</a>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <a class="nav-link" href="{{ $root->url }}"><i class="fas {{ $root->icon_class }}"></i>{{ $root->name }}</a>
                    @endif
                @endforeach
                <a class="nav-link" href="{{ route('chopp.roduit', ['promo' => 1]) }}"><i class="fas fa-bolt"></i>Promos</a>
            </nav>

            <h6>Aide</h6>
            <nav class="nav flex-column">
                @auth('customer')
                    <a class="nav-link" href="{{ route('profile.index') }}"><i class="fas fa-box"></i>Mes commandes</a>
                @endauth
                <a class="nav-link" href="{{ route('shops.index') }}"><i class="fas fa-location-dot"></i>Nos points de vente</a>
                <a class="nav-link" href="{{ route('faq') }}"><i class="fas fa-circle-question"></i>Questions fréquentes</a>
                <a class="nav-link" href="{{ route('contact') }}"><i class="fas fa-envelope"></i>Nous contacter</a>
                <a class="nav-link" href="{{ route('about') }}"><i class="fas fa-circle-info"></i>À propos</a>
                @auth('customer')
                    <form method="POST" action="{{ route('customer.logout') }}" class="mt-3">
                        @csrf
                        <button type="submit" class="bh-btn bh-btn--ghost bh-btn--block">Se déconnecter</button>
                    </form>
                @endauth
            </nav>
        </div>
    </div>

    {{-- Messages (succès / erreur) --}}
    @unless(View::hasSection('no_global_flash'))
        @php
            $flashes = collect(['success' => 'success', 'error' => 'danger', 'warning' => 'warning', 'info' => 'info', 'status' => 'success'])
                ->map(fn ($type, $key) => session($key) ? ['type' => $type, 'message' => session($key)] : null)
                ->filter();
        @endphp
        @if($flashes->isNotEmpty())
            <div class="flash-stack" role="region" aria-label="Notifications">
                @foreach($flashes as $flash)
                    <div class="alert alert-{{ $flash['type'] }} alert-dismissible fade show shadow" role="alert" data-autohide="{{ $flash['type'] === 'danger' ? 0 : 6000 }}">
                        <i class="fas {{ $flash['type'] === 'danger' ? 'fa-circle-exclamation' : ($flash['type'] === 'warning' ? 'fa-triangle-exclamation' : 'fa-circle-check') }} me-2"></i>{{ $flash['message'] }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
                    </div>
                @endforeach
            </div>
        @endif
    @endunless

    <main id="main-content">
        @yield('content')
    </main>

    {{-- Engagements --}}
    <section class="bh-services" aria-label="Nos engagements">
        <div class="container">
            <div class="bh-services__grid">
                <div class="bh-service"><i class="fas fa-truck-fast"></i><div><strong>Livraison rapide</strong><span>On vous appelle pour fixer le passage</span></div></div>
                <div class="bh-service"><i class="fas fa-hand-holding-dollar"></i><div><strong>Paiement à la livraison</strong><span>Vous payez quand vous avez le produit</span></div></div>
                <div class="bh-service"><i class="fas fa-user-check"></i><div><strong>Sans compte</strong><span>Nom, téléphone et adresse suffisent</span></div></div>
                <div class="bh-service"><i class="fab fa-whatsapp"></i><div><strong>Conseil sur WhatsApp</strong><span>Une question avant d'acheter ? Écrivez-nous</span></div></div>
            </div>
        </div>
    </section>

    {{-- Pied de page --}}
    <footer class="bh-footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <img src="{{ $logoLight }}" alt="buyhere" class="bh-footer__logo">
                    <p class="mb-0" style="max-width:34ch">Des gadgets en tout genre, utiles ou amusants, au bon prix et livrés chez vous.</p>
                    <div class="bh-footer__social">
                        <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="#" aria-label="TikTok"><i class="fab fa-tiktok"></i></a>
                        <a href="https://wa.me/{{ config('shop.whatsapp') }}" aria-label="WhatsApp" target="_blank" rel="noopener"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <h5>Catégories</h5>
                    <ul>
                        @foreach($navCategories->take(6) as $root)
                            <li><a href="{{ $root->url }}">{{ $root->name }}</a></li>
                        @endforeach
                    </ul>
                </div>
                <div class="col-6 col-lg-2">
                    <h5>Aide</h5>
                    <ul>
                        <li><a href="{{ route('faq') }}">Questions fréquentes</a></li>
                        <li><a href="{{ route('contact') }}">Nous contacter</a></li>
                        <li><a href="{{ route('shops.index') }}">Points de vente</a></li>
                        <li><a href="{{ route('profile.index') }}">Suivre ma commande</a></li>
                    </ul>
                </div>
                <div class="col-lg-3">
                    <h5>buyhere</h5>
                    <ul>
                        <li><a href="{{ route('about') }}">À propos</a></li>
                        <li><a href="{{ route('client.articles.index') }}">Blog</a></li>
                        <li><a href="{{ route('terms.of.use') }}">Conditions d'utilisation</a></li>
                        <li><a href="{{ route('privacy.policy') }}">Politique de confidentialité</a></li>
                    </ul>
                </div>
            </div>
            <div class="bh-footer__bottom">
                <span>&copy; {{ date('Y') }} buyhere. Tous droits réservés.</span>
                <div class="bh-pay" aria-label="Moyen de paiement">
                    <span><i class="fas fa-hand-holding-dollar me-1"></i>Paiement à la livraison</span>
                </div>
            </div>
        </div>
    </footer>

    {{-- WhatsApp --}}
    <button class="whatsapp-float" id="whatsappButton" aria-label="Nous écrire sur WhatsApp" aria-expanded="false" aria-controls="whatsappModal">
        <i class="fab fa-whatsapp"></i>
    </button>
    <div class="bh-wa-panel" id="whatsappModal" role="dialog" aria-label="Écrire à buyhere sur WhatsApp">
        <header>
            <strong><i class="fab fa-whatsapp me-2"></i>Écrire à buyhere</strong>
            <button type="button" data-close aria-label="Fermer"><i class="fas fa-xmark"></i></button>
        </header>
        <div class="bh-wa-body">
            <p class="small text-muted mb-1">Choisissez un message ou écrivez le vôtre. WhatsApp s'ouvre avec le texte prêt à envoyer.</p>
            <button class="msg-btn" data-message="Bonjour buyhere, ce produit est-il disponible ?"><i class="fas fa-box-open"></i>Disponibilité d'un produit</button>
            <button class="msg-btn" data-message="Bonjour buyhere, je voudrais suivre ma commande."><i class="fas fa-truck"></i>Suivre ma commande</button>
            <button class="msg-btn" data-message="Bonjour buyhere, j'ai besoin d'aide pour choisir un appareil."><i class="fas fa-lightbulb"></i>Conseil avant achat</button>
            <button class="msg-btn" data-message="Bonjour buyhere, j'ai un souci avec un appareil acheté chez vous."><i class="fas fa-screwdriver-wrench"></i>Service après-vente</button>
            <textarea id="customMessage" placeholder="Votre message" aria-label="Votre message"></textarea>
            <button class="bh-btn bh-btn--whatsapp" id="sendMessage" type="button"><i class="fab fa-whatsapp"></i>Ouvrir WhatsApp</button>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @include('client.partials.bh-scripts')
    @yield('scripts')
</body>
</html>
