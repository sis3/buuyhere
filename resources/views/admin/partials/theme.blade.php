{{-- Thème de l'administration buyhere --}}
<style>
:root {
    --ad-petrol: #1B5778; --ad-petrol-deep: #123F58; --ad-navy: #0E2233; --ad-navy-2: #15304A;
    --ad-ink: #1F252C; --ad-steel: #6E757D; --ad-signal: #3FB4E5; --ad-paper: #F2F5F7; --ad-line: #DCE3E8;
    --ad-ok: #1F8A5B; --ad-warn: #C26A1E; --ad-danger: #C0392B; --ad-deal: #E8833A;
    --ad-sidebar-w: 248px; --ad-radius: 14px; --ad-ease: cubic-bezier(.2, .7, .2, 1);
    --bs-primary: #1B5778; --bs-primary-rgb: 27, 87, 120;
    --bs-link-color: #1B5778; --bs-link-color-rgb: 27, 87, 120; --bs-link-hover-color: #123F58; --bs-link-hover-color-rgb: 18, 63, 88;
    --bs-body-font-family: 'Figtree', system-ui, sans-serif; --bs-body-color: #1F252C; --bs-border-color: #DCE3E8;
    --bs-success: #1F8A5B; --bs-success-rgb: 31, 138, 91;
}
body.ad-body { background: var(--ad-paper); font-family: 'Figtree', system-ui, sans-serif; font-size: .95rem; -webkit-font-smoothing: antialiased; }
h1, h2, h3, h4, h5, .ad-display { font-family: 'Sora', 'Figtree', sans-serif; letter-spacing: -.015em; color: inherit; }
a { color: var(--ad-petrol); }
:focus-visible { outline: 3px solid var(--ad-signal); outline-offset: 2px; }
.ad-skip { position: absolute; left: -9999px; z-index: 2000; background: var(--ad-navy); color: #fff; padding: .5rem 1rem; }
.ad-skip:focus { left: 1rem; top: 1rem; color: #fff; }

/* ---------- Barre latérale ---------- */
.ad-sidebar {
    position: fixed; inset: 0 auto 0 0; width: var(--ad-sidebar-w); z-index: 1040;
    background: var(--ad-navy); color: #B7C6D2; display: flex; flex-direction: column;
    transition: transform .35s var(--ad-ease);
}
.ad-sidebar__brand { display: flex; align-items: center; justify-content: space-between; padding: 1.2rem 1.2rem 1rem; border-bottom: 1px solid rgba(255, 255, 255, .07); }
.ad-sidebar__brand img { height: 32px; width: auto; }
.ad-sidebar__tag { font-size: .7rem; font-weight: 700; color: var(--ad-signal); border: 1px solid rgba(63, 180, 229, .4); padding: .1rem .45rem; border-radius: 6px; }
.ad-nav { flex: 1; overflow-y: auto; padding: .75rem .7rem; scrollbar-width: thin; scrollbar-color: #2A4660 transparent; }
.ad-nav__section { font-size: .75rem; font-weight: 700; color: #6F889C; margin: 1.1rem .6rem .35rem; }
.ad-nav__link {
    display: flex; align-items: center; gap: .75rem; padding: .58rem .7rem; border-radius: 10px;
    color: #C3D0DA; text-decoration: none; font-weight: 550; position: relative;
    transition: background .2s, color .2s, padding-left .25s var(--ad-ease);
}
.ad-nav__link i { width: 1.15rem; text-align: center; color: #7E97AB; transition: color .2s; }
.ad-nav__link:hover { background: rgba(255, 255, 255, .06); color: #fff; padding-left: .95rem; }
.ad-nav__link:hover i { color: var(--ad-signal); }
.ad-nav__link.is-active { background: var(--ad-petrol); color: #fff; box-shadow: 0 10px 20px -14px rgba(63, 180, 229, .9); }
.ad-nav__link.is-active i { color: #fff; }
.ad-nav__badge { margin-left: auto; min-width: 22px; height: 22px; padding: 0 6px; border-radius: 999px; background: var(--ad-deal); color: #fff; font-size: .75rem; font-weight: 700; display: grid; place-items: center; animation: ad-pop .5s var(--ad-ease); }
@keyframes ad-pop { 0% { transform: scale(.4); } 70% { transform: scale(1.15); } 100% { transform: scale(1); } }
.ad-sidebar__foot { padding: .7rem; border-top: 1px solid rgba(255, 255, 255, .07); }
.ad-overlay { position: fixed; inset: 0; background: rgba(14, 34, 51, .45); z-index: 1035; opacity: 0; visibility: hidden; transition: opacity .3s, visibility .3s; }

/* ---------- Zone principale ---------- */
.ad-main { margin-left: var(--ad-sidebar-w); min-height: 100vh; display: flex; flex-direction: column; }
.ad-topbar {
    position: sticky; top: 0; z-index: 1020; height: 64px; display: flex; align-items: center; gap: 1rem;
    padding: 0 1.75rem; background: rgba(255, 255, 255, .9); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px);
    border-bottom: 1px solid var(--ad-line);
}
.ad-search { align-items: center; gap: .6rem; height: 40px; width: min(380px, 40vw); padding: 0 1rem; border-radius: 999px; background: var(--ad-paper); border: 1.5px solid transparent; transition: border-color .2s, background .2s; }
.ad-search:focus-within { border-color: var(--ad-petrol); background: #fff; }
.ad-search i { color: var(--ad-steel); }
.ad-search input { border: 0; background: transparent; outline: none; width: 100%; font-size: .925rem; }
.ad-icon-btn { width: 40px; height: 40px; border-radius: 10px; border: 0; background: var(--ad-paper); color: var(--ad-ink); }
.ad-user { display: inline-flex; align-items: center; gap: .55rem; border: 0; background: transparent; padding: .3rem .5rem; border-radius: 999px; font-weight: 600; color: var(--ad-ink); }
.ad-user:hover { background: var(--ad-paper); }
.ad-user__avatar { width: 32px; height: 32px; border-radius: 50%; background: var(--ad-petrol); color: #fff; display: grid; place-items: center; font-size: .85rem; font-weight: 700; }
.ad-content { padding: 1.75rem; flex: 1; max-width: 1480px; width: 100%; }
.ad-pagehead { display: flex; align-items: flex-end; justify-content: space-between; gap: 1rem; flex-wrap: wrap; margin-bottom: 1.4rem; }
.ad-pagehead h1 { font-size: 1.6rem; font-weight: 700; margin: 0; color: var(--ad-navy); }
.ad-pagehead p { margin: .3rem 0 0; color: var(--ad-steel); }
.ad-pagehead__actions { display: flex; gap: .5rem; flex-wrap: wrap; }
.ad-pagehead--legacy { display: block; }
.ad-pagehead--legacy h1 { display: inline-block; margin-right: 1rem; }
.ad-pagehead--legacy br { display: none; }
.ad-crumbs { font-size: .85rem; color: var(--ad-steel); margin-bottom: .3rem; }
.ad-crumbs a { color: var(--ad-steel); text-decoration: none; }
.ad-crumbs a:hover { color: var(--ad-petrol); }

/* ---------- Composants ---------- */
.ad-card, .card { background: #fff; border: 1px solid var(--ad-line); border-radius: var(--ad-radius); box-shadow: 0 1px 2px rgba(14, 34, 51, .03); }
.card { margin-bottom: 1.25rem; }
.card > .card-header { background: #fff; border-bottom: 1px solid var(--ad-line); padding: .95rem 1.2rem; border-top-left-radius: var(--ad-radius); border-top-right-radius: var(--ad-radius); }
.card > .card-footer { background: #FAFBFC; border-top: 1px solid var(--ad-line); }
.card-title { font-size: 1.02rem; font-weight: 650; margin: 0; }
.card-header .card-title { float: left; }
.card-header .card-tools { float: right; }
.card-header::after { content: ""; display: table; clear: both; }
.ad-card__head { display: flex; justify-content: space-between; align-items: center; gap: 1rem; padding: 1rem 1.2rem; border-bottom: 1px solid var(--ad-line); }
.ad-card__head h2 { font-size: 1.02rem; font-weight: 650; margin: 0; display: flex; align-items: center; gap: .5rem; }
.ad-card__head h2 i { color: var(--ad-petrol); }
.ad-card__body { padding: 1.2rem; }
.ad-in { animation: ad-in .45s var(--ad-ease) both; }
@keyframes ad-in { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: none; } }

.ad-stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem; margin-bottom: 1.25rem; }
.ad-stat { position: relative; display: block; background: #fff; border: 1px solid var(--ad-line); border-radius: var(--ad-radius); padding: 1.1rem 1.2rem; text-decoration: none; color: var(--ad-ink); overflow: hidden; transition: transform .3s var(--ad-ease), box-shadow .3s, border-color .2s; }
a.ad-stat:hover { transform: translateY(-3px); box-shadow: 0 16px 30px -22px rgba(14, 34, 51, .7); border-color: #C3D2DC; color: var(--ad-ink); }
.ad-stat__label { color: var(--ad-steel); font-size: .875rem; font-weight: 600; display: flex; align-items: center; gap: .5rem; }
.ad-stat__icon { width: 34px; height: 34px; border-radius: 10px; display: grid; place-items: center; background: rgba(27, 87, 120, .09); color: var(--ad-petrol); }
.ad-stat__value { font-family: 'Sora', sans-serif; font-weight: 700; font-size: 1.65rem; margin-top: .55rem; letter-spacing: -.02em; }
.ad-stat__hint { font-size: .825rem; color: var(--ad-steel); }
.ad-stat--hero { background: linear-gradient(135deg, var(--ad-petrol), var(--ad-navy-2)); color: #fff; border: 0; }
.ad-stat--hero .ad-stat__label, .ad-stat--hero .ad-stat__hint { color: #C8DCEA; }
.ad-stat--hero .ad-stat__icon { background: rgba(255, 255, 255, .14); color: #fff; }
.ad-stat--warn .ad-stat__icon { background: #FFF1E3; color: var(--ad-warn); }
.ad-stat--alert .ad-stat__icon { background: #FDEBDD; color: var(--ad-deal); }

.ad-table { width: 100%; margin: 0; border-collapse: separate; border-spacing: 0; }
.ad-table th { font-size: .8rem; font-weight: 700; color: var(--ad-steel); background: #FAFBFC; padding: .7rem 1rem; border-bottom: 1px solid var(--ad-line); white-space: nowrap; }
.ad-table td { padding: .75rem 1rem; border-bottom: 1px solid #EEF2F5; vertical-align: middle; }
.ad-table tbody tr { transition: background .15s; }
.ad-table tbody tr:hover { background: #F7FAFC; }
.ad-table tbody tr:last-child td { border-bottom: 0; }
.table > :not(caption) > * > * { padding: .7rem .9rem; }
.table thead th { font-size: .8rem; color: var(--ad-steel); font-weight: 700; background: #FAFBFC; }
.table-hover tbody tr:hover > * { --bs-table-bg-state: #F7FAFC; }
.ad-thumb { width: 46px; height: 46px; border-radius: 10px; object-fit: contain; background: #F2F5F7; border: 1px solid var(--ad-line); padding: 3px; }
.ad-muted { color: var(--ad-steel); }
.ad-empty { text-align: center; padding: 3rem 1rem; color: var(--ad-steel); }
.ad-empty i { font-size: 2rem; margin-bottom: .75rem; color: #A9B3BB; }

.ad-pill { display: inline-flex; align-items: center; gap: .35rem; font-size: .78rem; font-weight: 700; padding: .22rem .6rem; border-radius: 999px; white-space: nowrap; }
.ad-pill--ok { background: #E6F4EC; color: #17633F; }
.ad-pill--warn { background: #FFF1E3; color: #8A4A12; }
.ad-pill--danger { background: #FBE9E7; color: #A12F23; }
.ad-pill--info { background: #E6F1F7; color: var(--ad-petrol-deep); }
.ad-pill--muted { background: #EEF2F5; color: #5A636C; }
.ad-pill--deal { background: #FDEBDD; color: #A3561A; }

.ad-filters { display: flex; gap: .5rem; flex-wrap: wrap; align-items: center; }
.ad-tabs { display: flex; gap: .35rem; flex-wrap: wrap; }
.ad-tab { display: inline-flex; align-items: center; gap: .45rem; padding: .45rem .85rem; border-radius: 999px; border: 1px solid var(--ad-line); background: #fff; color: #3A424B; text-decoration: none; font-weight: 600; font-size: .875rem; transition: all .2s; }
.ad-tab:hover { border-color: var(--ad-petrol); color: var(--ad-petrol); }
.ad-tab.is-active { background: var(--ad-navy); border-color: var(--ad-navy); color: #fff; }
.ad-tab .ad-count { background: rgba(0, 0, 0, .08); border-radius: 999px; padding: 0 .45rem; font-size: .75rem; }
.ad-tab.is-active .ad-count { background: rgba(255, 255, 255, .18); }

/* Formulaires */
.form-label, label { font-weight: 600; font-size: .9rem; }
.form-control, .form-select { border-radius: 10px; border-color: var(--ad-line); padding: .55rem .8rem; }
.form-control:focus, .form-select:focus { border-color: var(--ad-petrol); box-shadow: 0 0 0 .2rem rgba(63, 180, 229, .22); }
.form-text, small.text-muted { color: var(--ad-steel) !important; }
.form-check-input:checked { background-color: var(--ad-petrol); border-color: var(--ad-petrol); }
.form-switch .form-check-input { width: 2.6em; height: 1.4em; cursor: pointer; }
.form-switch .form-check-label { cursor: pointer; padding-left: .25rem; }
.btn { border-radius: 10px; font-weight: 600; transition: transform .15s ease, background-color .2s, box-shadow .2s, color .2s, border-color .2s; }
.btn:active { transform: scale(.97); }
.btn-primary { background: var(--ad-petrol); border-color: var(--ad-petrol); }
.btn-primary:hover, .btn-primary:focus { background: var(--ad-petrol-deep); border-color: var(--ad-petrol-deep); }
.btn-outline-primary { color: var(--ad-petrol); border-color: var(--ad-petrol); }
.btn-outline-primary:hover { background: var(--ad-petrol); border-color: var(--ad-petrol); }
.btn-success { background: var(--ad-ok); border-color: var(--ad-ok); }
.btn-whatsapp { background: #1FAF5A; border-color: #1FAF5A; color: #fff; }
.btn-whatsapp:hover { background: #178F49; border-color: #178F49; color: #fff; }
.btn-light { background: #fff; border-color: var(--ad-line); }
.btn-light:hover { background: var(--ad-paper); border-color: #C9D3DA; }
.btn-icon { width: 34px; height: 34px; padding: 0; display: inline-grid; place-items: center; }
.page-link { color: var(--ad-petrol); }
.active > .page-link, .page-link.active, .page-item.active .page-link { background: var(--ad-petrol); border-color: var(--ad-petrol); color: #fff; }
.nav-tabs .nav-link.active { color: var(--ad-petrol); font-weight: 600; }

/* Messages */
.ad-flash { display: flex; align-items: center; gap: .75rem; padding: .85rem 1rem; border-radius: 12px; margin-bottom: 1.1rem; font-weight: 500; animation: ad-in .4s var(--ad-ease) both; transition: opacity .35s, transform .35s; }
.ad-flash > i { font-size: 1.15rem; }
.ad-flash span { flex: 1; }
.ad-flash button { border: 0; background: transparent; color: inherit; opacity: .6; }
.ad-flash button:hover { opacity: 1; }
.ad-flash--success { background: #E6F4EC; color: #17633F; }
.ad-flash--danger { background: #FBE9E7; color: #A12F23; }
.ad-flash--warning { background: #FFF1E3; color: #8A4A12; }
.ad-flash--info { background: #E6F1F7; color: var(--ad-petrol-deep); }
.ad-flash.is-leaving { opacity: 0; transform: translateY(-6px); }
.alert { border-radius: 12px; }

/* ---------- Compatibilité Bootstrap 4 (anciennes vues) ---------- */
.float-right { float: right !important; } .float-left { float: left !important; }
.text-right { text-align: right !important; } .text-left { text-align: left !important; }
.ml-auto { margin-left: auto !important; } .mr-auto { margin-right: auto !important; }
.ml-1 { margin-left: .25rem !important; } .ml-2 { margin-left: .5rem !important; } .ml-3 { margin-left: 1rem !important; }
.mr-1 { margin-right: .25rem !important; } .mr-2 { margin-right: .5rem !important; } .mr-3 { margin-right: 1rem !important; }
.pl-0 { padding-left: 0 !important; } .pr-0 { padding-right: 0 !important; } .pl-3 { padding-left: 1rem !important; } .pr-3 { padding-right: 1rem !important; }
.form-group { margin-bottom: 1rem; }
.form-row { display: flex; flex-wrap: wrap; margin-right: -5px; margin-left: -5px; }
.form-row > [class*="col"] { padding-right: 5px; padding-left: 5px; }
.btn-block { display: block; width: 100%; }
.btn-default { background: #fff; border: 1px solid var(--ad-line); color: var(--ad-ink); }
.badge { font-weight: 700; border-radius: 999px; padding: .35em .65em; }
.badge-primary { background: var(--ad-petrol); color: #fff; } .badge-secondary { background: #6C757D; color: #fff; }
.badge-success { background: var(--ad-ok); color: #fff; } .badge-danger { background: var(--ad-danger); color: #fff; }
.badge-warning { background: #F0A94B; color: #3B2406; } .badge-info { background: #2C86B5; color: #fff; }
.badge-light { background: #EEF2F5; color: var(--ad-ink); } .badge-dark { background: var(--ad-navy); color: #fff; }
.input-group-append, .input-group-prepend { display: flex; }
.input-group > .input-group-append > .btn, .input-group > .input-group-append > .input-group-text { border-top-left-radius: 0; border-bottom-left-radius: 0; }
.input-group > .input-group-prepend > .btn, .input-group > .input-group-prepend > .input-group-text { border-top-right-radius: 0; border-bottom-right-radius: 0; }
.custom-control { position: relative; display: block; min-height: 1.5rem; padding-left: 1.75rem; }
.custom-control-input { position: absolute; left: 0; top: .2rem; width: 1.1rem; height: 1.1rem; accent-color: var(--ad-petrol); }
.custom-control-label { font-weight: 500; }
.custom-select { display: block; width: 100%; padding: .55rem .8rem; border: 1px solid var(--ad-line); border-radius: 10px; background: #fff; }
.custom-file { display: block; }
.custom-file-label { display: none; }
.close { border: 0; background: transparent; font-size: 1.4rem; line-height: 1; opacity: .5; }
.close:hover { opacity: .9; }
.sr-only { position: absolute; width: 1px; height: 1px; overflow: hidden; clip: rect(0, 0, 0, 0); }
.font-weight-bold { font-weight: 700 !important; } .font-weight-normal { font-weight: 400 !important; }
.no-gutters { margin-right: 0; margin-left: 0; } .no-gutters > [class*="col-"] { padding-right: 0; padding-left: 0; }
.small-box { position: relative; display: block; border-radius: var(--ad-radius); padding: 1.1rem 1.2rem; margin-bottom: 1rem; color: #fff; overflow: hidden; }
.small-box .inner h3 { font-size: 1.7rem; font-weight: 700; margin: 0; }
.small-box .icon { position: absolute; right: 1rem; top: .8rem; font-size: 2.6rem; opacity: .25; }
.small-box-footer { display: block; margin-top: .5rem; color: rgba(255, 255, 255, .85); text-decoration: none; font-size: .85rem; }
.small-box.bg-info, .small-box.bg-primary { background: linear-gradient(135deg, var(--ad-petrol), var(--ad-navy-2)) !important; }
.info-box { display: flex; gap: 1rem; align-items: center; background: #fff; border: 1px solid var(--ad-line); border-radius: var(--ad-radius); padding: 1rem; margin-bottom: 1rem; }
.info-box-icon { width: 54px; height: 54px; border-radius: 12px; display: grid; place-items: center; font-size: 1.4rem; color: #fff; }
.info-box-text { display: block; color: var(--ad-steel); font-size: .875rem; }
.info-box-number { display: block; font-weight: 700; font-size: 1.25rem; }
.bg-info { background-color: #2C86B5 !important; }
.elevation-1, .elevation-2, .elevation-3 { box-shadow: 0 1px 3px rgba(14, 34, 51, .1) !important; }

/* ---------- Mobile ---------- */
@media (max-width: 1199.98px) { .ad-stats { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 991.98px) {
    .ad-sidebar { transform: translateX(-100%); }
    .ad-sidebar.is-open { transform: none; box-shadow: 20px 0 50px -20px rgba(0, 0, 0, .5); }
    .ad-overlay.is-open { opacity: 1; visibility: visible; }
    .ad-main { margin-left: 0; }
    .ad-topbar { padding: 0 1rem; }
    .ad-content { padding: 1.1rem; }
}
@media (max-width: 575.98px) { .ad-stats { grid-template-columns: 1fr; } .ad-pagehead h1 { font-size: 1.35rem; } }
@media (prefers-reduced-motion: reduce) { *, *::before, *::after { animation: none !important; transition: none !important; } }
</style>
