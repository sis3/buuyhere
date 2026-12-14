@extends('client.home.layouts.app')

@section('title', 'Questions fréquentes | buyhere')
@section('meta-description', 'Commande, paiement à la livraison, frais de livraison, suivi et service après-vente : les réponses aux questions fréquentes sur buyhere.')

@section('styles')
<style>
.bh-faq { display: grid; grid-template-columns: 240px 1fr; gap: 2.5rem; align-items: start; }
.bh-faq__nav { position: sticky; top: calc(var(--bh-header-h) + 70px); }
.bh-faq__nav a { display: flex; align-items: center; gap: .6rem; padding: .55rem .75rem; border-radius: 10px; color: #3A424B; text-decoration: none; font-weight: 550; }
.bh-faq__nav a i { color: var(--bh-steel); width: 1.1rem; text-align: center; }
.bh-faq__nav a:hover { background: #fff; color: var(--bh-petrol); }
.bh-faq__search { position: relative; margin-bottom: 2rem; }
.bh-faq__search input { width: 100%; height: 54px; border-radius: 999px; border: 1.5px solid var(--bh-line); padding: 0 1.25rem 0 3rem; font-size: 1rem; background: #fff; }
.bh-faq__search input:focus { outline: none; border-color: var(--bh-petrol); box-shadow: 0 0 0 4px rgba(63, 180, 229, .18); }
.bh-faq__search i { position: absolute; left: 1.2rem; top: 50%; transform: translateY(-50%); color: var(--bh-steel); }
.bh-faq__group { margin-bottom: 2.5rem; scroll-margin-top: calc(var(--bh-header-h) + 80px); }
.bh-faq__group h2 { font-size: 1.35rem; margin-bottom: 1rem; display: flex; align-items: center; gap: .6rem; }
.bh-faq__group h2 i { color: var(--bh-petrol); font-size: 1.05rem; }
.bh-qa { background: #fff; border: 1px solid var(--bh-line); border-radius: var(--bh-radius); margin-bottom: .6rem; overflow: hidden; transition: border-color .25s; }
.bh-qa[open] { border-color: #B9CCD8; }
.bh-qa summary { list-style: none; cursor: pointer; padding: 1.05rem 1.25rem; display: flex; justify-content: space-between; gap: 1rem; align-items: center; font-weight: 650; }
.bh-qa summary::-webkit-details-marker { display: none; }
.bh-qa summary::after { content: "+"; flex-shrink: 0; width: 28px; height: 28px; border-radius: 50%; display: grid; place-items: center; background: var(--bh-paper); color: var(--bh-petrol); font-size: 1.1rem; transition: transform .35s var(--bh-ease), background .2s, color .2s; }
.bh-qa[open] summary::after { transform: rotate(45deg); background: var(--bh-petrol); color: #fff; }
.bh-qa summary:hover { color: var(--bh-petrol); }
.bh-qa__body { padding: 0 1.25rem 1.15rem; color: #3A424B; line-height: 1.65; max-width: 72ch; }
.bh-qa[open] .bh-qa__body { animation: bh-open .4s var(--bh-ease) both; }
@keyframes bh-open { from { opacity: 0; transform: translateY(-6px); } }
.bh-qa mark { background: rgba(63, 180, 229, .3); padding: 0 2px; border-radius: 3px; }
.bh-faq__none { display: none; padding: 2rem; text-align: center; background: #fff; border: 1px dashed var(--bh-line); border-radius: var(--bh-radius); }
.bh-faq__cta { background: var(--bh-navy); color: #C7D4DE; border-radius: var(--bh-radius-lg); padding: 2rem; display: flex; justify-content: space-between; align-items: center; gap: 1.5rem; flex-wrap: wrap; }
.bh-faq__cta h2 { color: #fff; font-size: 1.35rem; margin: 0 0 .25rem; }
@media (max-width: 991.98px) { .bh-faq { grid-template-columns: 1fr; } .bh-faq__nav { display: none; } }
</style>
@endsection

@section('content')
<header class="bh-pagehead">
    <div class="container position-relative" style="z-index:1">
        <h1>Questions fréquentes</h1>
        <p>Commande, paiement, livraison et après-vente. Si votre réponse n'est pas ici, écrivez-nous.</p>
    </div>
</header>

<div class="container py-5">
    <div class="bh-faq">
        <nav class="bh-faq__nav" aria-label="Thèmes">
            @foreach($categories as $category)
                <a href="#{{ $category['id'] }}"><i class="fas {{ $category['icon'] ?? 'fa-circle-question' }}"></i>{{ $category['title'] }}</a>
            @endforeach
        </nav>

        <div>
            <div class="bh-faq__search">
                <i class="fas fa-magnifying-glass"></i>
                <label for="faqSearch" class="visually-hidden">Rechercher dans les questions</label>
                <input type="search" id="faqSearch" placeholder="Rechercher : livraison, facture, annuler…" autocomplete="off">
            </div>

            <div class="bh-faq__none" id="faqNone">
                <p class="mb-2"><strong>Aucune question ne correspond.</strong></p>
                <p class="text-muted mb-3">Essayez un autre mot ou posez-nous directement la question.</p>
                <a href="https://wa.me/{{ config('shop.whatsapp') }}" target="_blank" rel="noopener" class="bh-btn bh-btn--whatsapp"><i class="fab fa-whatsapp"></i>Poser ma question</a>
            </div>

            @foreach($categories as $category)
                <section class="bh-faq__group" id="{{ $category['id'] }}">
                    <h2><i class="fas {{ $category['icon'] ?? 'fa-circle-question' }}"></i>{{ $category['title'] }}</h2>
                    @foreach($category['questions'] as $faq)
                        <details class="bh-qa" @if($faq['expanded'] && $loop->parent->first) open @endif>
                            <summary>{{ $faq['question'] }}</summary>
                            <div class="bh-qa__body">{!! $faq['answer'] !!}</div>
                        </details>
                    @endforeach
                </section>
            @endforeach

            <div class="bh-faq__cta" data-reveal>
                <div>
                    <h2>Vous n'avez pas trouvé ?</h2>
                    <p class="mb-0">On répond à toutes les questions, même avant l'achat.</p>
                </div>
                <div class="d-flex gap-2 flex-wrap">
                    <a href="https://wa.me/{{ config('shop.whatsapp') }}" target="_blank" rel="noopener" class="bh-btn bh-btn--whatsapp"><i class="fab fa-whatsapp"></i>WhatsApp</a>
                    <a href="{{ route('contact') }}" class="bh-btn bh-btn--ghost-light">Autres moyens de contact</a>
                </div>
            </div>
        </div>
    </div>
</div>

@php
    $faqSchema = [];
    foreach ($categories as $category) {
        foreach ($category['questions'] as $faq) {
            $faqSchema[] = ['@type' => 'Question', 'name' => $faq['question'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => strip_tags($faq['answer'])]];
        }
    }
@endphp
<script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $faqSchema], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
@endsection

@section('scripts')
<script>
(function () {
    var input = document.getElementById('faqSearch');
    var items = document.querySelectorAll('.bh-qa');
    var groups = document.querySelectorAll('.bh-faq__group');
    var none = document.getElementById('faqNone');
    var norm = function (s) { return s.toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, ''); };

    input.addEventListener('input', function () {
        var q = norm(input.value.trim());
        var shown = 0;
        items.forEach(function (item) {
            var match = !q || norm(item.textContent).indexOf(q) !== -1;
            item.hidden = !match;
            if (match) shown++;
            if (q && match) item.open = true;
        });
        groups.forEach(function (g) { g.hidden = !g.querySelector('.bh-qa:not([hidden])'); });
        none.style.display = shown ? 'none' : 'block';
    });

    // Ouvrir une question précise via ?q=
    var params = new URLSearchParams(location.search);
    if (params.get('q')) { input.value = params.get('q'); input.dispatchEvent(new Event('input')); }
})();
</script>
@endsection
