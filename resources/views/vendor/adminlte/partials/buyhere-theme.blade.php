{{-- Thème buyhere pour l'administration (AdminLTE 3 / Bootstrap 4) --}}
<link rel="icon" type="image/png" href="{{ asset('assets/buyhere/favicon-buyhere.png') }}">
<link rel="preconnect" href="https://fonts.bunny.net">
<link href="https://fonts.bunny.net/css?family=sora:600,700|figtree:400,500,600,700&display=swap" rel="stylesheet">
<style>
:root {
    --bh-petrol: #1B5778; --bh-petrol-deep: #123F58; --bh-navy: #0E2233; --bh-navy-2: #15304A;
    --bh-ink: #1F252C; --bh-steel: #6E757D; --bh-signal: #3FB4E5; --bh-paper: #F2F5F7; --bh-line: #DCE3E8;
    --blue: #1B5778; --primary: #1B5778; --info: #2C86B5;
}
body, .main-header .navbar-nav .nav-link, .brand-link, .content-wrapper { font-family: 'Figtree', 'Source Sans Pro', system-ui, sans-serif; }
h1, h2, h3, h4, .content-header h1, .card-title, .brand-text { font-family: 'Sora', 'Figtree', sans-serif; letter-spacing: -.01em; }
.content-wrapper { background: var(--bh-paper); }
a { color: var(--bh-petrol); }
a:hover { color: var(--bh-petrol-deep); }

/* Couleur principale */
.btn-primary, .btn-primary:not(:disabled):not(.disabled).active, .btn-primary:not(:disabled):not(.disabled):active { background-color: var(--bh-petrol); border-color: var(--bh-petrol); }
.btn-primary:hover, .btn-primary:focus { background-color: var(--bh-petrol-deep); border-color: var(--bh-petrol-deep); box-shadow: 0 0 0 .2rem rgba(63, 180, 229, .3); }
.btn-outline-primary { color: var(--bh-petrol); border-color: var(--bh-petrol); }
.btn-outline-primary:hover { background: var(--bh-petrol); border-color: var(--bh-petrol); color: #fff; }
.btn-info { background-color: #2C86B5; border-color: #2C86B5; }
.btn { border-radius: 8px; transition: transform .15s ease, background-color .2s, box-shadow .2s; }
.btn:active { transform: scale(.97); }
.bg-primary, .badge-primary, .bg-gradient-primary { background: var(--bh-petrol) !important; color: #fff !important; }
.bg-info { background-color: #2C86B5 !important; }
.bg-success, .btn-success { background-color: #1F8A5B !important; border-color: #1F8A5B !important; }
.text-primary { color: var(--bh-petrol) !important; }
.border-primary { border-color: var(--bh-petrol) !important; }
.card-primary.card-outline, .card-outline.card-primary { border-top-color: var(--bh-petrol); }
.card-primary:not(.card-outline) > .card-header { background-color: var(--bh-petrol); }
.page-item.active .page-link { background-color: var(--bh-petrol); border-color: var(--bh-petrol); }
.page-link { color: var(--bh-petrol); }
.custom-control-input:checked ~ .custom-control-label::before { background-color: var(--bh-petrol); border-color: var(--bh-petrol); }
.custom-switch .custom-control-input:checked ~ .custom-control-label::before { background-color: var(--bh-petrol); }
.form-control:focus, .custom-select:focus { border-color: var(--bh-petrol); box-shadow: 0 0 0 .2rem rgba(63, 180, 229, .22); }
.nav-pills .nav-link.active, .nav-pills .show > .nav-link { background-color: var(--bh-petrol); }

/* Cartes */
.card { border-radius: 14px; border: 1px solid var(--bh-line); box-shadow: 0 1px 2px rgba(14, 34, 51, .04); }
.card > .card-header { border-top-left-radius: 14px; border-top-right-radius: 14px; }
.content .card, .content .small-box, .content .info-box { animation: bh-admin-in .5s cubic-bezier(.2, .7, .2, 1) both; }
.content .row > [class*="col"]:nth-child(2) > .card, .content .row > [class*="col"]:nth-child(2) > .small-box { animation-delay: .05s; }
.content .row > [class*="col"]:nth-child(3) > .card, .content .row > [class*="col"]:nth-child(3) > .small-box { animation-delay: .1s; }
.content .row > [class*="col"]:nth-child(4) > .card, .content .row > [class*="col"]:nth-child(4) > .small-box { animation-delay: .15s; }
@keyframes bh-admin-in { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: none; } }
.small-box { border-radius: 14px; overflow: hidden; transition: transform .3s cubic-bezier(.2, .7, .2, 1), box-shadow .3s; }
.small-box:hover { transform: translateY(-3px); box-shadow: 0 14px 28px -18px rgba(14, 34, 51, .6); }
.small-box.bg-info, .small-box.bg-primary { background: linear-gradient(135deg, var(--bh-petrol), var(--bh-navy-2)) !important; }
.table thead th { border-bottom-width: 1px; color: var(--bh-steel); font-weight: 600; }
.table-hover tbody tr { transition: background-color .15s; }
.table-hover tbody tr:hover { background-color: rgba(27, 87, 120, .05); }

/* Barre latérale */
.main-sidebar, .sidebar-dark-primary { background: var(--bh-navy) !important; }
.brand-link { border-bottom: 1px solid rgba(255, 255, 255, .08) !important; display: flex; align-items: center; }
.brand-link .brand-image { float: none; max-height: 34px; margin-left: .55rem; margin-right: .6rem; opacity: 1 !important; box-shadow: none; }
.brand-link .brand-text { color: #fff; font-weight: 400 !important; }
.brand-link .brand-text b { color: #9FB2C1; font-weight: 600; }
.sidebar-dark-primary .nav-sidebar > .nav-item > .nav-link { border-radius: 10px; transition: background-color .2s, color .2s, padding-left .25s ease; }
.sidebar-dark-primary .nav-sidebar > .nav-item > .nav-link:hover { padding-left: 1.2rem; }
.sidebar-dark-primary .nav-sidebar > .nav-item > .nav-link.active,
.sidebar-light-primary .nav-sidebar > .nav-item > .nav-link.active { background-color: var(--bh-petrol); box-shadow: 0 8px 16px -10px rgba(63, 180, 229, .8); }
.sidebar-dark-primary .nav-treeview > .nav-item > .nav-link.active { background: rgba(63, 180, 229, .14); color: #fff; }
.nav-sidebar .nav-link > .nav-icon { color: #8FA6B8; }
.nav-sidebar .nav-link.active > .nav-icon { color: #fff; }
.nav-sidebar .nav-header { color: #7F96A8 !important; }
[class*=sidebar-dark] .user-panel { border-bottom-color: rgba(255, 255, 255, .08); }

/* Barre du haut */
.main-header.navbar-white { border-bottom: 1px solid var(--bh-line); }
.main-header .navbar-nav .nav-link { color: var(--bh-ink); }
.user-header.bg-primary { background: var(--bh-navy) !important; }

/* Écran de chargement */
.preloader { background: var(--bh-navy) !important; }
.preloader img { filter: brightness(1.6); }

/* Connexion admin */
.login-page, .register-page { background: radial-gradient(70% 60% at 70% 30%, rgba(63, 180, 229, .18), transparent 70%), var(--bh-navy); }
.login-page .login-logo a, .register-page .register-logo a { color: #fff; }
.login-box .card, .register-box .card { border-radius: 18px; border: 0; box-shadow: 0 30px 60px -30px rgba(0, 0, 0, .6); animation: bh-admin-in .5s cubic-bezier(.2, .7, .2, 1) both; }
.login-logo img, .register-logo img { height: auto; width: 190px; }

@media (prefers-reduced-motion: reduce) {
    *, *::before, *::after { animation: none !important; transition: none !important; }
}
</style>
