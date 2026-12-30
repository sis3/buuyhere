{{-- Scripts communs buyhere : animations, ajout au panier sans rechargement, WhatsApp --}}
<div class="bh-toast-zone" id="bhToastZone" aria-live="polite"></div>

<script>
(function () {
    'use strict';
    var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var csrfMeta = document.querySelector('meta[name="csrf-token"]');
    var csrf = csrfMeta ? csrfMeta.content : '';
    var cartUrl = @json(route('cart.index'));

    /* ---------- En-tête qui se resserre au défilement ---------- */
    var header = document.querySelector('.bh-header');
    if (header) {
        var onScroll = function () { header.classList.toggle('is-scrolled', window.scrollY > 10); };
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
    }

    /* ---------- Barre des catégories : on n'affiche que ce qui tient en entier ---------- */
    var catList = document.querySelector('.bh-cats__list');
    if (catList) {
        var fitCats = function () {
            var items = Array.prototype.slice.call(catList.children).filter(function (li) { return !li.classList.contains('is-deal'); });
            items.forEach(function (li) { li.hidden = false; });
            for (var i = items.length - 1; i >= 0 && catList.scrollWidth > catList.clientWidth + 1; i--) { items[i].hidden = true; }
        };
        fitCats();
        window.addEventListener('resize', fitCats);
        if (document.fonts && document.fonts.ready) document.fonts.ready.then(fitCats);
    }

    /* ---------- Méga-menu des catégories ---------- */
    var megaBtn = document.getElementById('bhMegaBtn');
    var mega = document.getElementById('bhMega');
    if (megaBtn && mega) {
        var backdrop = null, closeTimer = null, openedAt = 0;
        var openMega = function () {
            clearTimeout(closeTimer);
            if (!mega.hidden) return;
            openedAt = Date.now();
            mega.hidden = false;
            megaBtn.setAttribute('aria-expanded', 'true');
            backdrop = document.createElement('div');
            backdrop.className = 'bh-mega-backdrop';
            backdrop.addEventListener('click', closeMega);
            document.body.appendChild(backdrop);
        };
        var closeMega = function () {
            mega.hidden = true;
            megaBtn.setAttribute('aria-expanded', 'false');
            if (backdrop) { backdrop.remove(); backdrop = null; }
        };
        megaBtn.addEventListener('click', function () {
            if (mega.hidden) { openMega(); return; }
            // ouvert par le survol juste avant le clic : on le laisse ouvert
            if (Date.now() - openedAt > 500) closeMega();
        });
        var fine = window.matchMedia('(hover: hover)').matches;
        if (fine) {
            megaBtn.addEventListener('mouseenter', openMega);
            [megaBtn, mega].forEach(function (el) {
                el.addEventListener('mouseleave', function () { closeTimer = setTimeout(closeMega, 250); });
                el.addEventListener('mouseenter', function () { clearTimeout(closeTimer); });
            });
        }
        var showPanel = function (id) {
            mega.querySelectorAll('[data-mega]').forEach(function (a) { a.classList.toggle('is-active', a.dataset.mega === id); });
            mega.querySelectorAll('[data-mega-panel]').forEach(function (p) { p.hidden = p.dataset.megaPanel !== id; });
        };
        mega.querySelectorAll('[data-mega]').forEach(function (a) {
            a.addEventListener('mouseenter', function () { showPanel(a.dataset.mega); });
            a.addEventListener('focus', function () { showPanel(a.dataset.mega); });
        });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !mega.hidden) { closeMega(); megaBtn.focus(); } });
    }

    /* ---------- Apparition au défilement ---------- */
    var revealables = document.querySelectorAll('[data-reveal]');
    if ('IntersectionObserver' in window && !reduceMotion) {
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    io.unobserve(entry.target);
                }
            });
        }, { rootMargin: '0px 0px -8% 0px', threshold: .08 });
        revealables.forEach(function (el) {
            // Décalage en cascade pour les éléments d'une même grille
            var siblings = el.parentElement ? el.parentElement.querySelectorAll(':scope > [data-reveal]') : [];
            var index = Array.prototype.indexOf.call(siblings, el);
            if (index > 0) el.style.setProperty('--bh-delay', Math.min(index, 7) * 0.06 + 's');
            io.observe(el);
        });
    } else {
        revealables.forEach(function (el) { el.classList.add('is-visible'); });
    }

    /* ---------- Messages courts en bas de l'écran ---------- */
    function toast(message, isError) {
        var zone = document.getElementById('bhToastZone');
        if (!zone) return;
        var el = document.createElement('div');
        el.className = 'bh-toast' + (isError ? ' is-error' : '');
        el.setAttribute('role', 'status');
        el.innerHTML = '<span class="bh-toast__icon"><i class="fas ' + (isError ? 'fa-exclamation' : 'fa-check') + '"></i></span>' +
            '<span class="bh-toast__text"></span>' +
            (isError ? '' : '<a href="' + cartUrl + '">Voir le panier</a>');
        el.querySelector('.bh-toast__text').textContent = message;
        zone.appendChild(el);
        setTimeout(function () {
            el.classList.add('is-leaving');
            setTimeout(function () { el.remove(); }, 400);
        }, isError ? 5000 : 3800);
    }
    window.bhToast = toast;

    /* ---------- Compteur du panier ---------- */
    function setCartCount(count) {
        document.querySelectorAll('.cart-badge').forEach(function (badge) {
            badge.textContent = count;
            badge.hidden = !(count > 0);
            badge.classList.remove('is-bumping');
            void badge.offsetWidth; // relance l'animation
            badge.classList.add('is-bumping');
        });
    }
    window.bhSetCartCount = setCartCount;

    /* ---------- Vignette qui vole vers le panier ---------- */
    function flyToCart(imgSrc, fromEl) {
        var target = document.querySelector('.bh-cart-link');
        if (!target || !fromEl || reduceMotion || !imgSrc) return;
        var a = fromEl.getBoundingClientRect();
        var b = target.getBoundingClientRect();
        var fly = document.createElement('div');
        fly.className = 'bh-fly';
        fly.style.backgroundImage = 'url("' + imgSrc.replace(/"/g, '%22') + '")';
        fly.style.left = (a.left + a.width / 2 - 27) + 'px';
        fly.style.top = (a.top + a.height / 2 - 27) + 'px';
        document.body.appendChild(fly);
        var dx = (b.left + b.width / 2) - (a.left + a.width / 2);
        var dy = (b.top + b.height / 2) - (a.top + a.height / 2);
        var anim = fly.animate([
            { transform: 'translate(0,0) scale(1)', opacity: 1 },
            { transform: 'translate(' + dx * 0.55 + 'px,' + (dy - 90) + 'px) scale(.8) rotate(-10deg)', opacity: 1, offset: .55 },
            { transform: 'translate(' + dx + 'px,' + dy + 'px) scale(.2) rotate(-20deg)', opacity: .3 }
        ], { duration: 750, easing: 'cubic-bezier(.5,0,.3,1)' });
        anim.onfinish = function () { fly.remove(); };
    }

    /* ---------- Ajout au panier sans recharger la page ---------- */
    document.addEventListener('submit', function (e) {
        var form = e.target;
        if (!form.matches('form[data-ajax-cart]')) return;
        if (e.submitter && e.submitter.name === 'buy_now') return; // « Acheter maintenant » : envoi normal
        if (!window.fetch) return;
        e.preventDefault();

        var btn = form.querySelector('[type="submit"]');
        var originalHtml = btn ? btn.innerHTML : '';
        if (btn) btn.disabled = true;

        fetch(form.action, {
            method: 'POST',
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': csrf },
            body: new FormData(form),
            credentials: 'same-origin'
        })
        .then(function (r) { return r.json().then(function (d) { return { ok: r.ok, data: d }; }); })
        .then(function (res) {
            if (!res.ok || !res.data.success) throw new Error(res.data.message || 'Ajout impossible.');
            flyToCart(form.dataset.image, form.closest('[data-fly-from]') || btn);
            setTimeout(function () { setCartCount(res.data.count); }, reduceMotion ? 0 : 700);
            toast(res.data.message, false);
            if (btn) {
                btn.classList.add('is-done');
                if (btn.classList.contains('bh-add')) btn.innerHTML = '<i class="fas fa-check"></i>';
                setTimeout(function () { btn.classList.remove('is-done'); btn.innerHTML = originalHtml; }, 1800);
            }
        })
        .catch(function (err) {
            toast(err.message || "Impossible d'ajouter ce produit. Rechargez la page et réessayez.", true);
        })
        .finally(function () { if (btn) btn.disabled = false; });
    });

    /* ---------- Messages de confirmation du serveur ---------- */
    document.querySelectorAll('.flash-stack .alert[data-autohide]').forEach(function (el) {
        var delay = parseInt(el.getAttribute('data-autohide'), 10);
        if (delay > 0 && window.bootstrap) {
            setTimeout(function () { bootstrap.Alert.getOrCreateInstance(el).close(); }, delay);
        }
    });

    /* ---------- WhatsApp ---------- */
    var waBtn = document.getElementById('whatsappButton');
    var waPanel = document.getElementById('whatsappModal');
    if (waBtn && waPanel) {
        var phone = @json(config('shop.whatsapp'));
        var openWa = function (message) {
            window.open('https://wa.me/' + phone + '?text=' + encodeURIComponent(message), '_blank', 'noopener');
        };
        var closePanel = function () { waPanel.classList.remove('show'); waBtn.setAttribute('aria-expanded', 'false'); };
        waBtn.addEventListener('click', function () {
            var open = waPanel.classList.toggle('show');
            waBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
        waPanel.querySelector('[data-close]').addEventListener('click', closePanel);
        waPanel.querySelectorAll('.msg-btn').forEach(function (b) {
            b.addEventListener('click', function () { openWa(b.dataset.message); closePanel(); });
        });
        var custom = document.getElementById('customMessage');
        document.getElementById('sendMessage').addEventListener('click', function () {
            var msg = custom.value.trim();
            if (!msg) { custom.focus(); return; }
            openWa(msg); custom.value = ''; closePanel();
        });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closePanel(); });
    }
})();
</script>
