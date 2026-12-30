@extends('client.home.layouts.app')

@section('title', 'À propos | buyhere')
@section('meta-description', 'buyhere vend des gadgets en tout genre en ligne : maison, cuisine, téléphonie, audio, beauté, auto, jeux et idées cadeaux, avec paiement à la livraison.')

@section('styles')
<style>
.bh-about { display: grid; grid-template-columns: 1.1fr 1fr; gap: 3rem; align-items: center; }
.bh-about h2 { font-size: clamp(1.6rem, 3vw, 2.3rem); margin-bottom: 1rem; }
.bh-about p { color: #3A424B; font-size: 1.05rem; max-width: 60ch; }
.bh-about__mark { position: relative; aspect-ratio: 1; max-width: 380px; margin-inline: auto; display: grid; place-items: center; }
.bh-about__mark img { width: 52%; animation: bh-float 6s ease-in-out infinite; }
.bh-about__mark::before, .bh-about__mark::after { content: ""; position: absolute; inset: 4%; border-radius: 50%; border: 3px solid transparent; border-left-color: var(--bh-petrol); border-right-color: rgba(27, 87, 120, .3); animation: bh-spin 16s linear infinite; }
.bh-about__mark::after { inset: 15%; border-width: 2px; border-left-color: rgba(63, 180, 229, .5); border-right-color: var(--bh-signal); animation-duration: 22s; animation-direction: reverse; }
@keyframes bh-spin { to { transform: rotate(360deg); } }
@keyframes bh-float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-10px); } }
.bh-promises { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; }
.bh-promise { background: #fff; border: 1px solid var(--bh-line); border-radius: var(--bh-radius); padding: 1.5rem; }
.bh-promise i { font-size: 1.4rem; color: var(--bh-petrol); margin-bottom: .9rem; display: block; }
.bh-promise h3 { font-size: 1.1rem; margin-bottom: .4rem; }
.bh-promise p { margin: 0; color: #4A535C; font-size: .95rem; }
@media (max-width: 991.98px) { .bh-about { grid-template-columns: 1fr; } .bh-promises { grid-template-columns: 1fr; } .bh-about__mark { max-width: 260px; order: -1; } }
</style>
@endsection

@section('content')
<header class="bh-pagehead">
    <div class="container position-relative" style="z-index:1">
        <h1>À propos de buyhere</h1>
        <p>Une boutique en ligne de gadgets en tout genre, pensée pour commander simplement et payer en toute confiance.</p>
    </div>
</header>

<section class="bh-section">
    <div class="container">
        <div class="bh-about">
            <div data-reveal>
                <h2>Des gadgets utiles et amusants, sans prendre de risque</h2>
                <p>Chez buyhere, on sélectionne des gadgets pour la maison, la cuisine, le téléphone, la voiture, le sport, la beauté, et des idées cadeaux pour toutes les occasions. Chaque fiche produit indique le prix, le stock disponible et les caractéristiques utiles.</p>
                <p>Vous commandez en ligne, avec ou sans compte. On vous appelle pour confirmer, puis on vous livre. Vous ne payez qu'à la réception.</p>
                <a href="{{ route('chopp.roduit') }}" class="bh-btn bh-btn--primary mt-2"><i class="fas fa-bag-shopping"></i>Voir la boutique</a>
            </div>
            <div class="bh-about__mark" aria-hidden="true">
                <img src="{{ asset('assets/buyhere/icon-buyhere.png') }}" alt="">
            </div>
        </div>
    </div>
</section>

<section class="bh-section pt-0">
    <div class="container">
        <div class="bh-promises">
            <div class="bh-promise" data-reveal>
                <i class="fas fa-hand-holding-dollar"></i>
                <h3>Vous payez à la livraison</h3>
                <p>Aucun paiement en ligne. Vous réglez quand le produit est entre vos mains.</p>
            </div>
            <div class="bh-promise" data-reveal>
                <i class="fab fa-whatsapp"></i>
                <h3>Un vrai conseil avant d'acheter</h3>
                <p>Compatibilité, modèle, budget : posez vos questions sur WhatsApp, on vous répond.</p>
            </div>
            <div class="bh-promise" data-reveal>
                <i class="fas fa-bell"></i>
                <h3>Prévenu dès le retour en stock</h3>
                <p>Un produit épuisé ou pas encore arrivé ? Laissez votre email ou votre WhatsApp, on vous envoie le lien dès qu'il est là.</p>
            </div>
        </div>
    </div>
</section>
@endsection
