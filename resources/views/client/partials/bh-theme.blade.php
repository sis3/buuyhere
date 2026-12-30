{{-- Thème buyhere : couleurs, typographie et animations communes au site client --}}
<style>
:root {
    /* Couleurs reprises du logo buyhere */
    --bh-petrol: #1B5778;      /* bleu du logo : couleur principale */
    --bh-petrol-deep: #123F58; /* survol, états actifs */
    --bh-navy: #0E2233;        /* fonds sombres */
    --bh-ink: #1F252C;         /* texte principal ("here") */
    --bh-steel: #6E757D;       /* texte secondaire ("buy") */
    --bh-signal: #3FB4E5;      /* lueur, focus, détails */
    --bh-paper: #F2F5F7;       /* fond de page */
    --bh-line: #DCE3E8;        /* bordures */
    --bh-white: #FFFFFF;
    --bh-deal: #E8833A;        /* promotions uniquement */
    --bh-ok: #1F8A5B;

    --bh-font-display: 'Sora', system-ui, sans-serif;
    --bh-font: 'Figtree', system-ui, sans-serif;

    --bh-radius-lg: 22px;
    --bh-radius: 14px;
    --bh-radius-sm: 9px;
    --bh-ease: cubic-bezier(.2, .7, .2, 1);
    --bh-header-h: 72px;

    /* Compatibilité avec les anciennes pages (variables Sodafill) */
    --sodafill: var(--bh-petrol);
    --sodafill-dark: var(--bh-petrol-deep);
    --sodafill-light: rgba(27, 87, 120, .1);
    --sodafill-soft: rgba(27, 87, 120, .05);
    --sodafill-gradient: linear-gradient(135deg, var(--bh-petrol), var(--bh-petrol-deep));

    /* Bootstrap */
    --bs-primary: #1B5778;
    --bs-primary-rgb: 27, 87, 120;
    --bs-link-color: #1B5778;
    --bs-link-color-rgb: 27, 87, 120;
    --bs-link-hover-color: #123F58;
    --bs-link-hover-color-rgb: 18, 63, 88;
    --bs-body-font-family: var(--bh-font);
    --bs-body-color: #1F252C;
    --bs-border-color: #DCE3E8;
}

/* ---------- Base ---------- */
html { scroll-behavior: smooth; }
body {
    font-family: var(--bh-font);
    font-size: 1rem;
    line-height: 1.55;
    color: var(--bh-ink);
    background: var(--bh-paper);
    -webkit-font-smoothing: antialiased;
}
h1, h2, h3, h4, h5, .bh-display {
    font-family: var(--bh-font-display);
    color: inherit;
    letter-spacing: -.02em;
    line-height: 1.15;
}
h1 { font-weight: 700; }
h2, h3 { font-weight: 650; }
a { color: var(--bh-petrol); text-underline-offset: 3px; }
a:hover { color: var(--bh-petrol-deep); }
img, video, iframe, svg { max-width: 100%; }
img { height: auto; }
::selection { background: var(--bh-signal); color: var(--bh-navy); }
:focus-visible { outline: 3px solid var(--bh-signal); outline-offset: 2px; border-radius: 6px; }
.bh-skip { position: absolute; left: -9999px; top: 0; z-index: 2000; background: var(--bh-navy); color: #fff; padding: .6rem 1rem; }
.bh-skip:focus { left: 1rem; top: 1rem; color: #fff; }

/* ---------- Bootstrap aux couleurs buyhere ---------- */
.btn { font-weight: 600; border-radius: var(--bh-radius-sm); transition: transform .2s var(--bh-ease), background-color .2s, box-shadow .2s, color .2s; }
.btn:active { transform: scale(.97); }
.btn-primary, .btn-sodafill, .btn-success {
    background: var(--bh-petrol); border-color: var(--bh-petrol); color: #fff;
}
.btn-primary:hover, .btn-primary:focus, .btn-sodafill:hover, .btn-sodafill:focus, .btn-success:hover {
    background: var(--bh-petrol-deep); border-color: var(--bh-petrol-deep); color: #fff;
}
.btn-outline-primary { color: var(--bh-petrol); border-color: var(--bh-petrol); }
.btn-outline-primary:hover { background: var(--bh-petrol); border-color: var(--bh-petrol); color: #fff; }
.text-primary { color: var(--bh-petrol) !important; }
.bg-primary { background-color: var(--bh-petrol) !important; }
.border-primary { border-color: var(--bh-petrol) !important; }
.form-control, .form-select { border-radius: var(--bh-radius-sm); border-color: var(--bh-line); padding: .6rem .85rem; }
.form-control:focus, .form-select:focus { border-color: var(--bh-petrol); box-shadow: 0 0 0 .2rem rgba(63, 180, 229, .25); }
.form-check-input:checked { background-color: var(--bh-petrol); border-color: var(--bh-petrol); }
.card { border-color: var(--bh-line); border-radius: var(--bh-radius); }
.page-link { color: var(--bh-petrol); border-color: var(--bh-line); }
.page-item.active .page-link { background: var(--bh-petrol); border-color: var(--bh-petrol); }
.nav-tabs .nav-link.active { color: var(--bh-petrol); }
.badge.bg-primary { background: var(--bh-petrol) !important; }
.alert { border-radius: var(--bh-radius); }
.alert-info { background: #EAF3F8; border-color: #C9DEEA; color: #123F58; }
.alert-info .alert-link { color: var(--bh-petrol-deep); }

/* ---------- Boutons buyhere ---------- */
.bh-btn {
    display: inline-flex; align-items: center; justify-content: center; gap: .55rem;
    font-family: var(--bh-font); font-weight: 650; font-size: 1rem;
    padding: .8rem 1.35rem; border-radius: 999px; border: 1.5px solid transparent;
    text-decoration: none; cursor: pointer; line-height: 1.1;
    transition: transform .25s var(--bh-ease), background-color .2s, color .2s, border-color .2s, box-shadow .25s;
}
.bh-btn:active { transform: scale(.96); }
.bh-btn--primary { background: var(--bh-petrol); color: #fff; }
.bh-btn--primary:hover { background: var(--bh-petrol-deep); color: #fff; box-shadow: 0 10px 24px -12px rgba(27, 87, 120, .8); }
.bh-btn--light { background: #fff; color: var(--bh-navy); }
.bh-btn--light:hover { background: var(--bh-signal); color: var(--bh-navy); }
.bh-btn--ghost { background: transparent; color: var(--bh-ink); border-color: var(--bh-line); }
.bh-btn--ghost:hover { border-color: var(--bh-petrol); color: var(--bh-petrol); }
.bh-btn--ghost-light { background: transparent; color: #fff; border-color: rgba(255, 255, 255, .35); }
.bh-btn--ghost-light:hover { border-color: #fff; color: #fff; background: rgba(255, 255, 255, .08); }
.bh-btn--whatsapp { background: #1FAF5A; color: #fff; }
.bh-btn--whatsapp:hover { background: #178F49; color: #fff; }
.bh-btn--block { width: 100%; }
.bh-btn[disabled], .bh-btn.is-loading { opacity: .65; pointer-events: none; }

/* ---------- Bandeau d'information ---------- */
.bh-topbar { background: var(--bh-navy); color: #C7D4DE; font-size: .875rem; }
.bh-topbar .container { display: flex; align-items: center; justify-content: space-between; gap: 1rem; min-height: 38px; }
.bh-topbar a { color: #fff; text-decoration: none; }
.bh-topbar a:hover { color: var(--bh-signal); }
.bh-topbar i { color: var(--bh-signal); margin-right: .35rem; }

/* ---------- En-tête ---------- */
.bh-header {
    position: sticky; top: 0; z-index: 1030;
    background: rgba(255, 255, 255, .92);
    backdrop-filter: saturate(160%) blur(12px);
    -webkit-backdrop-filter: saturate(160%) blur(12px);
    border-bottom: 1px solid var(--bh-line);
    transition: box-shadow .3s;
}
.bh-header.is-scrolled { box-shadow: 0 10px 30px -20px rgba(14, 34, 51, .45); }
.bh-header__row { display: flex; align-items: center; gap: 1.25rem; min-height: var(--bh-header-h); }
.bh-logo { display: inline-flex; flex-shrink: 0; }
.bh-logo img { height: 38px; width: auto; transition: height .3s var(--bh-ease); }
.bh-header.is-scrolled .bh-logo img { height: 32px; }
.bh-search { flex: 1; max-width: 560px; position: relative; }
.bh-search input {
    width: 100%; height: 46px; border-radius: 999px; border: 1.5px solid var(--bh-line);
    background: var(--bh-paper); padding: 0 3.25rem 0 1.15rem; font-size: .975rem; color: var(--bh-ink);
    transition: border-color .2s, background .2s, box-shadow .2s;
}
.bh-search input::placeholder { color: #8A929A; }
.bh-search input:focus { outline: none; border-color: var(--bh-petrol); background: #fff; box-shadow: 0 0 0 4px rgba(63, 180, 229, .18); }
.bh-search button {
    position: absolute; right: 5px; top: 5px; width: 36px; height: 36px; border-radius: 50%;
    border: 0; background: var(--bh-petrol); color: #fff; display: grid; place-items: center;
    transition: background .2s, transform .2s var(--bh-ease);
}
.bh-search button:hover { background: var(--bh-petrol-deep); transform: scale(1.06); }
.bh-actions { display: flex; align-items: center; gap: .35rem; margin-left: auto; }
.bh-icon-btn {
    position: relative; display: inline-flex; align-items: center; gap: .5rem;
    height: 44px; padding: 0 .8rem; border-radius: 999px; border: 0; background: transparent;
    color: var(--bh-ink); text-decoration: none; font-weight: 600; font-size: .95rem;
    transition: background .2s, color .2s;
}
.bh-icon-btn:hover { background: var(--bh-paper); color: var(--bh-petrol); }
.bh-icon-btn i { font-size: 1.15rem; }
.bh-avatar {
    width: 30px; height: 30px; border-radius: 50%; background: var(--bh-petrol); color: #fff;
    display: grid; place-items: center; font-size: .75rem; font-weight: 700;
}
.bh-cart-icon { position: relative; display: inline-flex; }
.cart-badge {
    position: absolute; top: -9px; right: -12px; min-width: 19px; height: 19px; padding: 0 5px;
    border-radius: 999px; background: var(--bh-deal); color: #fff;
    font-size: .7rem; font-weight: 700; display: grid; place-items: center; line-height: 1;
    border: 2px solid #fff;
}
.cart-badge[hidden] { display: none; }
.cart-badge.is-bumping { animation: bh-bump .55s var(--bh-ease); }
@keyframes bh-bump { 0% { transform: scale(1); } 35% { transform: scale(1.45); } 70% { transform: scale(.9); } 100% { transform: scale(1); } }

/* Catégories */
.bh-cats { border-top: 1px solid var(--bh-line); position: relative; }
.bh-cats__row { display: flex; align-items: center; gap: .75rem; min-height: 48px; }
.bh-cats__all {
    display: inline-flex; align-items: center; gap: .55rem; flex-shrink: 0;
    height: 36px; padding: 0 .95rem; border-radius: 999px; border: 0;
    background: var(--bh-navy); color: #fff; font-weight: 650; font-size: .9rem;
    transition: background .2s;
}
.bh-cats__all:hover, .bh-cats__all[aria-expanded="true"] { background: var(--bh-petrol); }
.bh-cats__chev { font-size: .7rem; transition: transform .3s var(--bh-ease); }
.bh-cats__all[aria-expanded="true"] .bh-cats__chev { transform: rotate(180deg); }
.bh-cats__list { display: flex; gap: .15rem; list-style: none; margin: 0; padding: 0; overflow: hidden; flex-wrap: nowrap; min-width: 0; flex: 1; }
.bh-cats__list li[hidden] { display: none; }
.bh-cats__list .is-deal { margin-left: auto; }
.bh-cats__list a {
    display: inline-flex; align-items: center; gap: .4rem; white-space: nowrap;
    padding: .42rem .65rem; border-radius: 999px; font-size: .9rem; font-weight: 550;
    color: #3A424B; text-decoration: none; transition: background .2s, color .2s;
}
.bh-cats__list a:hover, .bh-cats__list a.active { background: rgba(27, 87, 120, .08); color: var(--bh-petrol); }
.bh-cats__list .is-deal a { color: var(--bh-deal); }
.bh-mega { position: absolute; left: 0; right: 0; top: 100%; z-index: 1035; padding-bottom: 1rem; }
.bh-mega[hidden] { display: none; }
.bh-mega__panel {
    display: grid; grid-template-columns: 280px 1fr; min-height: 340px; max-height: calc(100vh - 190px);
    background: #fff; border: 1px solid var(--bh-line); border-radius: 0 0 var(--bh-radius-lg) var(--bh-radius-lg);
    box-shadow: 0 30px 60px -30px rgba(14, 34, 51, .45); overflow: hidden;
    animation: bh-mega-in .28s var(--bh-ease) both;
}
@keyframes bh-mega-in { from { opacity: 0; transform: translateY(-8px); } to { opacity: 1; transform: none; } }
.bh-mega__roots { list-style: none; margin: 0; padding: .6rem; background: var(--bh-paper); overflow-y: auto; border-right: 1px solid var(--bh-line); }
.bh-mega__root {
    display: flex; align-items: center; gap: .7rem; padding: .62rem .75rem; border-radius: 10px;
    color: var(--bh-ink); text-decoration: none; font-weight: 600; font-size: .95rem;
}
.bh-mega__root > i:first-child { width: 1.2rem; text-align: center; color: var(--bh-steel); }
.bh-mega__root > i:last-child { margin-left: auto; font-size: .7rem; color: #A9B3BB; opacity: 0; transform: translateX(-4px); transition: opacity .2s, transform .2s; }
.bh-mega__root.is-active, .bh-mega__root:hover { background: #fff; color: var(--bh-petrol); box-shadow: 0 1px 0 var(--bh-line); }
.bh-mega__root.is-active > i, .bh-mega__root:hover > i { color: var(--bh-petrol); opacity: 1; transform: none; }
.bh-mega__root--all { color: var(--bh-petrol); }
.bh-mega__content { padding: 1.4rem 1.75rem; overflow-y: auto; animation: bh-mega-in .25s var(--bh-ease) both; }
.bh-mega__head { display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 1rem; }
.bh-mega__head strong { font-family: var(--bh-font-display); font-size: 1.2rem; }
.bh-mega__grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.1rem 1.5rem; }
.bh-mega__group { display: flex; flex-direction: column; gap: .3rem; }
.bh-mega__sub { font-weight: 650; color: var(--bh-ink); text-decoration: none; padding: .15rem 0; }
.bh-mega__sub:hover { color: var(--bh-petrol); }
.bh-mega__leaf { color: var(--bh-steel); text-decoration: none; font-size: .92rem; }
.bh-mega__leaf:hover { color: var(--bh-petrol); }
.bh-mega-backdrop { position: fixed; inset: 0; background: rgba(14, 34, 51, .25); z-index: 1020; animation: bh-fade-in .25s both; }
@keyframes bh-fade-in { from { opacity: 0; } }

/* Arbre des catégories (mobile) */
.bh-tree .nav-link, .bh-tree__toggle { width: 100%; background: none; border: 0; text-align: left; }
.bh-tree__chev { font-size: .75rem; transition: transform .3s var(--bh-ease); width: auto !important; }
.bh-tree__toggle[aria-expanded="true"] .bh-tree__chev { transform: rotate(180deg); }
.bh-tree__sub { display: block; padding: .5rem 0 .5rem 2rem; color: #3A424B; text-decoration: none; border-bottom: 1px solid #F1F4F6; font-size: .95rem; }
.bh-tree__sub:first-child { color: var(--bh-petrol); font-weight: 600; }

/* Menu mobile */
.bh-offcanvas .offcanvas-header { border-bottom: 1px solid var(--bh-line); }
.bh-offcanvas .nav-link { display: flex; align-items: center; gap: .75rem; padding: .7rem .25rem; color: var(--bh-ink); font-weight: 550; border-bottom: 1px solid #EEF2F5; }
.bh-offcanvas .nav-link i { width: 1.25rem; text-align: center; color: var(--bh-petrol); }
.bh-offcanvas .nav-link.active { color: var(--bh-petrol); }
.bh-offcanvas h6 { font-family: var(--bh-font); font-size: .85rem; color: var(--bh-steel); margin: 1.25rem 0 .25rem; }

/* ---------- Messages ---------- */
.flash-stack { position: fixed; top: calc(var(--bh-header-h) + 1rem); right: 1rem; z-index: 1080; width: min(420px, calc(100% - 2rem)); }
.flash-stack .alert { animation: bh-slide-in .45s var(--bh-ease) both; }
.bh-toast-zone { position: fixed; bottom: 1.25rem; left: 50%; transform: translateX(-50%); z-index: 1090; display: grid; gap: .5rem; width: min(440px, calc(100% - 2rem)); pointer-events: none; }
.bh-toast {
    pointer-events: auto; display: flex; align-items: center; gap: .75rem;
    background: var(--bh-navy); color: #fff; padding: .85rem 1rem; border-radius: var(--bh-radius);
    box-shadow: 0 20px 40px -20px rgba(14, 34, 51, .8);
    animation: bh-toast-in .45s var(--bh-ease) both;
}
.bh-toast.is-leaving { animation: bh-toast-out .35s ease both; }
.bh-toast__icon { width: 34px; height: 34px; border-radius: 50%; background: var(--bh-ok); display: grid; place-items: center; flex-shrink: 0; }
.bh-toast.is-error .bh-toast__icon { background: #C0392B; }
.bh-toast__text { flex: 1; font-size: .95rem; line-height: 1.35; }
.bh-toast a { color: var(--bh-signal); font-weight: 700; white-space: nowrap; text-decoration: none; }
@keyframes bh-toast-in { from { opacity: 0; transform: translateY(20px) scale(.96); } to { opacity: 1; transform: none; } }
@keyframes bh-toast-out { to { opacity: 0; transform: translateY(12px); } }
@keyframes bh-slide-in { from { opacity: 0; transform: translateX(30px); } to { opacity: 1; transform: none; } }

/* Point qui vole vers le panier */
.bh-fly {
    position: fixed; z-index: 2000; width: 54px; height: 54px; border-radius: 14px; pointer-events: none;
    background-size: cover; background-position: center; background-color: #fff;
    box-shadow: 0 10px 25px -8px rgba(14, 34, 51, .6); border: 2px solid #fff;
}

/* ---------- Sections ---------- */
.bh-section { padding: 4.5rem 0; }
.bh-section--tight { padding: 3rem 0; }
.bh-section__head { display: flex; align-items: flex-end; justify-content: space-between; gap: 1rem; margin-bottom: 1.75rem; flex-wrap: wrap; }
.bh-section__head h2 { font-size: clamp(1.6rem, 2.6vw, 2.15rem); margin: 0; }
.bh-section__head p { margin: .4rem 0 0; color: var(--bh-steel); max-width: 52ch; }
.bh-link { font-weight: 650; text-decoration: none; display: inline-flex; align-items: center; gap: .4rem; }
.bh-link i { transition: transform .25s var(--bh-ease); }
.bh-link:hover i { transform: translateX(4px); }

/* En-tête de page (pages internes) */
.bh-pagehead { background: var(--bh-navy); color: #fff; padding: 3rem 0 2.75rem; position: relative; overflow: hidden; }
.bh-pagehead h1 { color: #fff; font-size: clamp(1.9rem, 3.6vw, 2.8rem); margin: 0 0 .5rem; }
.bh-pagehead p { color: #B6C5D1; margin: 0; max-width: 60ch; }
.bh-pagehead .breadcrumb { --bs-breadcrumb-divider-color: #6F8496; margin-bottom: 1rem; font-size: .9rem; }
.bh-pagehead .breadcrumb a { color: #B6C5D1; text-decoration: none; }
.bh-pagehead .breadcrumb a:hover { color: #fff; }
.bh-pagehead .breadcrumb-item.active { color: var(--bh-signal); }
.bh-pagehead::after { /* écho des arcs du logo */
    content: ""; position: absolute; right: -80px; top: 50%; width: 340px; height: 340px; transform: translateY(-50%);
    border-radius: 50%; border: 2px solid rgba(63, 180, 229, .18); border-left-color: transparent; border-right-color: transparent;
    animation: bh-orbit 22s linear infinite;
}

/* ---------- Carte produit ---------- */
.bh-grid { display: grid; gap: 1.25rem; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); }
.bh-card {
    position: relative; display: flex; flex-direction: column; height: 100%;
    background: #fff; border-radius: var(--bh-radius); border: 1px solid var(--bh-line);
    overflow: hidden; transition: border-color .25s, box-shadow .35s var(--bh-ease), transform .35s var(--bh-ease);
}
.bh-card:hover { border-color: #C3D2DC; box-shadow: 0 22px 40px -28px rgba(14, 34, 51, .55); transform: translateY(-3px); }
.bh-card__media { position: relative; display: block; aspect-ratio: 1 / 1; background: linear-gradient(160deg, #F7F9FA, #E9EFF3); overflow: hidden; }
.bh-card__media img { width: 100%; height: 100%; object-fit: contain; padding: 1.1rem; transition: transform .6s var(--bh-ease); }
.bh-card:hover .bh-card__media img { transform: scale(1.06); }
.bh-card__tags { position: absolute; top: .7rem; left: .7rem; display: flex; flex-direction: column; gap: .35rem; align-items: flex-start; z-index: 1; }
.bh-tag { display: inline-flex; align-items: center; gap: .3rem; font-size: .78rem; font-weight: 700; padding: .25rem .55rem; border-radius: 6px; line-height: 1.2; }
.bh-tag--deal { background: var(--bh-deal); color: #fff; }
.bh-tag--soon { background: var(--bh-navy); color: #fff; }
.bh-tag--out { background: #fff; color: #9AA3AB; border: 1px solid var(--bh-line); }
.bh-tag--low { background: #FFF4E8; color: #A3561A; }
.bh-card__body { display: flex; flex-direction: column; gap: .3rem; padding: .95rem 1rem 1rem; flex: 1; }
.bh-card__brand { font-size: .8rem; color: var(--bh-steel); font-weight: 600; }
.bh-card__title { font-family: var(--bh-font); font-size: 1rem; font-weight: 650; line-height: 1.3; color: var(--bh-ink); text-decoration: none; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; min-height: 2.6em; }
.bh-card__title:hover { color: var(--bh-petrol); }
.bh-card__foot { display: flex; align-items: flex-end; justify-content: space-between; gap: .5rem; margin-top: auto; padding-top: .5rem; }
.bh-price { font-family: var(--bh-font-display); font-weight: 700; font-size: 1.1rem; color: var(--bh-ink); letter-spacing: -.01em; white-space: nowrap; }
.bh-price-old { display: block; font-size: .82rem; color: #98A1A9; text-decoration: line-through; font-weight: 500; }
.bh-add {
    flex-shrink: 0; width: 44px; height: 44px; border-radius: 12px; border: 0;
    background: var(--bh-petrol); color: #fff; display: grid; place-items: center; font-size: 1.05rem;
    transition: background .2s, transform .25s var(--bh-ease), width .3s var(--bh-ease);
}
.bh-add:hover { background: var(--bh-petrol-deep); transform: translateY(-2px); }
.bh-add.is-done { background: var(--bh-ok); }
.bh-add.is-done i { animation: bh-pop .4s var(--bh-ease); }
.bh-add[disabled] { background: #E3E8EC; color: #9AA3AB; }
.bh-add--notify { background: #fff; color: var(--bh-petrol); border: 1.5px solid var(--bh-petrol); text-decoration: none; }
.bh-add--notify:hover { background: var(--bh-petrol); color: #fff; }
.bh-add--notify:hover i { animation: bh-ring-bell .6s ease; }
@keyframes bh-ring-bell { 0%, 100% { transform: rotate(0); } 20% { transform: rotate(18deg); } 40% { transform: rotate(-14deg); } 60% { transform: rotate(9deg); } 80% { transform: rotate(-5deg); } }
@keyframes bh-pop { 0% { transform: scale(.3); } 70% { transform: scale(1.25); } 100% { transform: scale(1); } }

/* ---------- Apparition au défilement ---------- */
.js [data-reveal] { opacity: 0; transform: translateY(18px); transition: opacity .7s var(--bh-ease), transform .7s var(--bh-ease); transition-delay: var(--bh-delay, 0s); }
.js [data-reveal].is-visible { opacity: 1; transform: none; }

/* ---------- Pied de page ---------- */
.bh-services { background: #fff; border-top: 1px solid var(--bh-line); }
.bh-services__grid { display: grid; grid-template-columns: repeat(4, 1fr); }
.bh-service { display: flex; gap: .85rem; align-items: flex-start; padding: 1.6rem 1.25rem; border-left: 1px solid var(--bh-line); }
.bh-service:first-child { border-left: 0; padding-left: 0; }
.bh-service i { font-size: 1.35rem; color: var(--bh-petrol); margin-top: .15rem; }
.bh-service strong { display: block; font-size: .975rem; }
.bh-service span { font-size: .875rem; color: var(--bh-steel); }
.bh-footer { background: var(--bh-navy); color: #AFC0CD; padding: 3.5rem 0 1.5rem; font-size: .95rem; }
.bh-footer h5 { font-family: var(--bh-font); color: #fff; font-size: 1rem; font-weight: 700; margin-bottom: 1rem; letter-spacing: 0; }
.bh-footer ul { list-style: none; padding: 0; margin: 0; }
.bh-footer li { margin-bottom: .55rem; }
.bh-footer a { color: #AFC0CD; text-decoration: none; transition: color .2s; }
.bh-footer a:hover { color: #fff; }
.bh-footer__logo { height: 36px; width: auto; margin-bottom: 1rem; }
.bh-footer__social { display: flex; gap: .5rem; margin-top: 1.25rem; }
.bh-footer__social a { width: 40px; height: 40px; border-radius: 50%; border: 1px solid rgba(255, 255, 255, .15); display: grid; place-items: center; color: #fff; transition: background .2s, border-color .2s, transform .25s var(--bh-ease); }
.bh-footer__social a:hover { background: var(--bh-petrol); border-color: var(--bh-petrol); transform: translateY(-3px); }
.bh-footer__bottom { border-top: 1px solid rgba(255, 255, 255, .1); margin-top: 2.5rem; padding-top: 1.25rem; display: flex; justify-content: space-between; gap: 1rem; flex-wrap: wrap; font-size: .85rem; }
.bh-pay { display: flex; gap: .5rem; flex-wrap: wrap; }
.bh-pay span { border: 1px solid rgba(255, 255, 255, .18); border-radius: 6px; padding: .2rem .55rem; font-size: .8rem; color: #D5E0E8; }

/* ---------- WhatsApp ---------- */
.whatsapp-float {
    position: fixed; right: 20px; bottom: 20px; z-index: 1040; width: 58px; height: 58px; border-radius: 50%;
    background: #1FAF5A; color: #fff; border: 0; font-size: 1.75rem; display: grid; place-items: center;
    box-shadow: 0 12px 28px -10px rgba(31, 175, 90, .8); transition: transform .3s var(--bh-ease);
}
.whatsapp-float:hover { transform: scale(1.08); }
.whatsapp-float::before { content: ""; position: absolute; inset: 0; border-radius: 50%; border: 2px solid #1FAF5A; animation: bh-ring 2.6s ease-out infinite; }
@keyframes bh-ring { 0% { transform: scale(1); opacity: .7; } 80%, 100% { transform: scale(1.6); opacity: 0; } }
.bh-wa-panel {
    position: fixed; right: 20px; bottom: 92px; z-index: 1045; width: min(360px, calc(100% - 40px));
    background: #fff; border-radius: var(--bh-radius-lg); overflow: hidden;
    box-shadow: 0 30px 60px -25px rgba(14, 34, 51, .55);
    transform-origin: bottom right; transform: scale(.85) translateY(10px); opacity: 0; visibility: hidden;
    transition: transform .35s var(--bh-ease), opacity .25s, visibility .35s;
}
.bh-wa-panel.show { transform: none; opacity: 1; visibility: visible; }
.bh-wa-panel header { background: var(--bh-navy); color: #fff; padding: 1rem 1.1rem; display: flex; align-items: center; justify-content: space-between; }
.bh-wa-panel header strong { font-family: var(--bh-font-display); }
.bh-wa-panel header button { background: none; border: 0; color: #fff; font-size: 1.1rem; }
.bh-wa-panel .bh-wa-body { padding: 1rem 1.1rem 1.1rem; display: grid; gap: .5rem; }
.bh-wa-panel .msg-btn { text-align: left; border: 1px solid var(--bh-line); background: var(--bh-paper); border-radius: 10px; padding: .6rem .8rem; font-size: .925rem; display: flex; gap: .6rem; align-items: center; transition: border-color .2s, background .2s; }
.bh-wa-panel .msg-btn:hover { border-color: #1FAF5A; background: #F1FBF5; }
.bh-wa-panel .msg-btn i { color: #1FAF5A; width: 1rem; }
.bh-wa-panel textarea { border: 1px solid var(--bh-line); border-radius: 10px; padding: .6rem .8rem; resize: none; min-height: 70px; font-size: .925rem; }

@keyframes bh-orbit { to { transform: translateY(-50%) rotate(360deg); } }

/* ---------- Responsive ---------- */
@media (max-width: 991.98px) {
    :root { --bh-header-h: 62px; }
    .bh-logo img { height: 30px; }
    .bh-header.is-scrolled .bh-logo img { height: 28px; }
    .bh-services__grid { grid-template-columns: repeat(2, 1fr); }
    .bh-service:nth-child(3) { border-left: 0; padding-left: 0; }
    .bh-service { border-top: 1px solid var(--bh-line); }
    .bh-service:nth-child(-n+2) { border-top: 0; }
    .bh-section { padding: 3.25rem 0; }
}
@media (max-width: 575.98px) {
    .bh-grid { grid-template-columns: repeat(2, 1fr); gap: .75rem; }
    .bh-card__body { padding: .75rem; }
    .bh-card__title { font-size: .925rem; }
    .bh-price { font-size: 1rem; }
    .bh-add { width: 38px; height: 38px; border-radius: 10px; }
    .bh-services__grid { grid-template-columns: 1fr; }
    .bh-service { border-left: 0 !important; padding-left: 0 !important; border-top: 1px solid var(--bh-line) !important; }
    .bh-service:first-child { border-top: 0 !important; }
    .bh-icon-btn { padding: 0 .55rem; }
}

@media (prefers-reduced-motion: reduce) {
    *, *::before, *::after { animation-duration: .01ms !important; animation-iteration-count: 1 !important; transition-duration: .01ms !important; scroll-behavior: auto !important; }
    .js [data-reveal] { opacity: 1; transform: none; }
}
</style>
