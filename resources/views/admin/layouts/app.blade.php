{{-- Administration buyhere (développement sur mesure, sans AdminLTE) --}}
@php
    $adminCounters = $adminCounters ?? ['orders_pending' => 0, 'alerts_whatsapp' => 0];
    $user = auth()->user();
    $menu = [
        ['Tableau de bord', 'fa-gauge-high', 'dashboard', ['dashboard']],
        ['Catalogue'],
        ['Produits', 'fa-box', 'admin.products.index', ['admin.products.*']],
        ['Catégories', 'fa-sitemap', 'admin.categories.index', ['admin.categories.*']],
        ['Alertes de dispo', 'fa-bell', 'admin.stock-alerts.index', ['admin.stock-alerts.*'], $adminCounters['alerts_whatsapp'] ?? 0],
        ['Ventes'],
        ['Commandes', 'fa-bag-shopping', 'admin.orders.index', ['admin.orders.*'], $adminCounters['orders_pending'] ?? 0],
        ['Clients', 'fa-users', 'admin.customers.index', ['admin.customers.*']],
        ['Statistiques', 'fa-chart-line', 'admin.reports.sales', ['admin.reports.*']],
        ['Contenu'],
        ['Blog', 'fa-newspaper', 'admin.articles.index', ['admin.articles.*']],
        ['Points de vente', 'fa-location-dot', 'admin.shops.index', ['admin.shops.*']],
        ['Pages légales', 'fa-scale-balanced', 'admin.legal-pages.index', ['admin.legal-pages.*']],
        ['Réglages'],
        ['Administrateurs', 'fa-user-shield', 'admin.users.index', ['admin.users.*']],
    ];
@endphp
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Administration') | buyhere admin</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/buyhere/favicon-buyhere.png') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=sora:500,600,700|figtree:400,500,600,700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    @include('admin.partials.theme')
    @yield('css')
    @yield('styles')
    @stack('css')
</head>
<body class="ad-body">
<a href="#ad-main" class="ad-skip">Aller au contenu</a>

<aside class="ad-sidebar" id="adSidebar" aria-label="Menu de l'administration">
    <div class="ad-sidebar__brand">
        <a href="{{ route('dashboard') }}"><img src="{{ asset('assets/buyhere/logo-buyhere-light.png') }}" alt="buyhere" height="34"></a>
        <span class="ad-sidebar__tag">Admin</span>
    </div>
    <nav class="ad-nav">
        @foreach($menu as $item)
            @if(count($item) === 1)
                <div class="ad-nav__section">{{ $item[0] }}</div>
            @else
                @php
                    [$label, $icon, $routeName, $patterns] = $item;
                    $badge = $item[4] ?? 0;
                    $isActive = request()->routeIs(...$patterns);
                    $href = Route::has($routeName) ? route($routeName) : '#';
                @endphp
                <a href="{{ $href }}" class="ad-nav__link {{ $isActive ? 'is-active' : '' }}" @if($isActive) aria-current="page" @endif>
                    <i class="fas {{ $icon }}"></i><span>{{ $label }}</span>
                    @if($badge > 0)<span class="ad-nav__badge">{{ $badge }}</span>@endif
                </a>
            @endif
        @endforeach
    </nav>
    <div class="ad-sidebar__foot">
        <a href="{{ route('home') }}" target="_blank" rel="noopener" class="ad-nav__link"><i class="fas fa-arrow-up-right-from-square"></i><span>Voir le site</span></a>
    </div>
</aside>
<div class="ad-overlay" id="adOverlay"></div>

<div class="ad-main">
    <header class="ad-topbar">
        <button class="ad-icon-btn d-lg-none" id="adMenuBtn" type="button" aria-label="Ouvrir le menu" aria-controls="adSidebar"><i class="fas fa-bars"></i></button>
        <form class="ad-search d-none d-md-flex" action="{{ route('admin.products.index') }}" method="GET" role="search">
            <i class="fas fa-magnifying-glass"></i>
            <input type="search" name="search" placeholder="Rechercher un produit" value="{{ request()->routeIs('admin.products.index') ? request('search') : '' }}" aria-label="Rechercher un produit">
        </form>
        <div class="ms-auto d-flex align-items-center gap-2">
            <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm d-none d-sm-inline-flex align-items-center gap-2"><i class="fas fa-plus"></i>Nouveau produit</a>
            @if($user)
                <div class="dropdown">
                    <button class="ad-user" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="ad-user__avatar">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                        <span class="d-none d-md-inline">{{ $user->name }}</span>
                        <i class="fas fa-chevron-down small"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                        <li class="px-3 py-2 small text-muted">{{ $user->email }}</li>
                        <li><a class="dropdown-item" href="{{ route('admin.users.edit', $user) }}"><i class="fas fa-user-pen me-2"></i>Mon compte</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="dropdown-item text-danger"><i class="fas fa-right-from-bracket me-2"></i>Se déconnecter</button>
                            </form>
                        </li>
                    </ul>
                </div>
            @endif
        </div>
    </header>

    <main class="ad-content" id="ad-main">
        @hasSection('page_title')
            <div class="ad-pagehead">
                <div>
                    @hasSection('breadcrumb')<nav class="ad-crumbs" aria-label="Fil d'Ariane">@yield('breadcrumb')</nav>@endif
                    <h1>@yield('page_title')</h1>
                    @hasSection('page_subtitle')<p>@yield('page_subtitle')</p>@endif
                </div>
                @hasSection('page_actions')<div class="ad-pagehead__actions">@yield('page_actions')</div>@endif
            </div>
        @else
            @hasSection('content_header')
                <div class="ad-pagehead ad-pagehead--legacy">@yield('content_header')</div>
            @endif
        @endif

        @include('admin.partials.flash')

        @yield('content')
    </main>
</div>

<div class="ad-toasts" id="adToasts" aria-live="polite"></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
(function () {
    // Compatibilité avec les anciennes vues écrites pour Bootstrap 4
    document.querySelectorAll('[data-toggle],[data-dismiss],[data-target]').forEach(function (el) {
        ['toggle', 'dismiss', 'target'].forEach(function (k) {
            if (el.hasAttribute('data-' + k) && !el.hasAttribute('data-bs-' + k)) el.setAttribute('data-bs-' + k, el.getAttribute('data-' + k));
        });
    });
    document.querySelectorAll('.custom-file-input').forEach(function (input) {
        input.classList.add('form-control');
    });

    // Menu mobile
    var sidebar = document.getElementById('adSidebar'), overlay = document.getElementById('adOverlay'), btn = document.getElementById('adMenuBtn');
    var toggle = function (open) { sidebar.classList.toggle('is-open', open); overlay.classList.toggle('is-open', open); };
    if (btn) btn.addEventListener('click', function () { toggle(!sidebar.classList.contains('is-open')); });
    overlay.addEventListener('click', function () { toggle(false); });

    // Confirmation avant les actions irréversibles : <form data-confirm="Message">
    document.addEventListener('submit', function (e) {
        var msg = e.target.getAttribute('data-confirm');
        if (msg && !window.confirm(msg)) e.preventDefault();
    }, true);

    // Les messages de succès disparaissent seuls
    document.querySelectorAll('.ad-flash[data-autohide]').forEach(function (el) {
        setTimeout(function () { el.classList.add('is-leaving'); setTimeout(function () { el.remove(); }, 400); }, 5000);
    });

    // Apparition douce des blocs
    if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        document.querySelectorAll('.ad-content .ad-card, .ad-content .ad-stat, .ad-content .card').forEach(function (el, i) {
            el.style.animationDelay = Math.min(i, 10) * 0.035 + 's';
            el.classList.add('ad-in');
        });
    }
})();
</script>
@yield('js')
@yield('scripts')
@stack('js')
@stack('scripts')
</body>
</html>
