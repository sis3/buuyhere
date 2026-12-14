@extends('client.home.layouts.app')

@section('title', 'Nous contacter | buyhere')
@section('meta-description', 'Une question sur un produit ou une commande ? Écrivez à buyhere sur WhatsApp, par téléphone ou via le formulaire.')

@section('styles')
<style>
.bh-contact { display: grid; grid-template-columns: 1fr 1.3fr; gap: 2rem; align-items: start; }
.bh-channel { display: flex; gap: 1rem; align-items: flex-start; padding: 1.25rem; background: #fff; border: 1px solid var(--bh-line); border-radius: var(--bh-radius); text-decoration: none; color: var(--bh-ink); transition: border-color .25s, transform .35s var(--bh-ease); }
.bh-channel + .bh-channel { margin-top: .75rem; }
.bh-channel:hover { border-color: var(--bh-petrol); transform: translateX(4px); color: var(--bh-ink); }
.bh-channel__icon { width: 48px; height: 48px; flex-shrink: 0; border-radius: 14px; display: grid; place-items: center; font-size: 1.25rem; background: rgba(27, 87, 120, .08); color: var(--bh-petrol); }
.bh-channel--wa .bh-channel__icon { background: #E8F7EE; color: #1FAF5A; }
.bh-channel strong { display: block; font-size: 1.05rem; }
.bh-channel span { color: var(--bh-steel); font-size: .925rem; }
.bh-form { background: #fff; border: 1px solid var(--bh-line); border-radius: var(--bh-radius-lg); padding: 2rem; }
.bh-form label { font-weight: 600; font-size: .925rem; margin-bottom: .35rem; }
@media (max-width: 991.98px) { .bh-contact { grid-template-columns: 1fr; } .bh-form { padding: 1.4rem; } }
</style>
@endsection

@section('content')
<header class="bh-pagehead">
    <div class="container position-relative" style="z-index:1">
        <h1>Nous contacter</h1>
        <p>Une question sur un produit, une commande en cours ou un appareil acheté chez nous ? Le plus rapide, c'est WhatsApp.</p>
    </div>
</header>

<div class="container py-5">
    <div class="bh-contact">
        <div>
            <a class="bh-channel bh-channel--wa" data-reveal href="https://wa.me/{{ config('shop.whatsapp') }}?text={{ rawurlencode('Bonjour buyhere,') }}" target="_blank" rel="noopener">
                <span class="bh-channel__icon"><i class="fab fa-whatsapp"></i></span>
                <span><strong>WhatsApp</strong><span>Réponse la plus rapide, photos et liens acceptés</span></span>
            </a>
            <a class="bh-channel" data-reveal href="tel:{{ preg_replace('/\s+/', '', config('shop.phone')) }}">
                <span class="bh-channel__icon"><i class="fas fa-phone"></i></span>
                <span><strong>{{ config('shop.phone') }}</strong><span>Appel ou SMS</span></span>
            </a>
            @if(config('shop.email'))
                <a class="bh-channel" data-reveal href="mailto:{{ config('shop.email') }}">
                    <span class="bh-channel__icon"><i class="fas fa-envelope"></i></span>
                    <span><strong>{{ config('shop.email') }}</strong><span>Pour les demandes détaillées ou les entreprises</span></span>
                </a>
            @endif
            <a class="bh-channel" data-reveal href="{{ route('shops.index') }}">
                <span class="bh-channel__icon"><i class="fas fa-location-dot"></i></span>
                <span><strong>Nos points de vente</strong><span>{{ config('shop.address') }}</span></span>
            </a>
            <a class="bh-channel" data-reveal href="{{ route('faq') }}">
                <span class="bh-channel__icon"><i class="fas fa-circle-question"></i></span>
                <span><strong>Questions fréquentes</strong><span>Livraison, paiement, suivi de commande</span></span>
            </a>
        </div>

        <div class="bh-form" data-reveal>
            <h2 class="h4 mb-1">Écrire un message</h2>
            <p class="text-muted mb-4">On vous répond par email. Pour une commande, pensez à indiquer son numéro.</p>

            @if($errors->any())
                <div class="alert alert-danger">
                    <strong>Le message n'est pas parti.</strong> Corrigez les champs indiqués ci-dessous.
                </div>
            @endif

            <form action="{{ route('contact.submit') }}" method="POST" id="contactForm" novalidate>
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="name" class="form-label">Nom complet</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required autocomplete="name">
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required autocomplete="email">
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label for="subject" class="form-label">Sujet</label>
                        <input type="text" class="form-control @error('subject') is-invalid @enderror" id="subject" name="subject" value="{{ old('subject') }}" required placeholder="Ex : disponibilité d'un modèle, suivi de commande">
                        @error('subject')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label for="message" class="form-label">Message</label>
                        <textarea class="form-control @error('message') is-invalid @enderror" id="message" name="message" rows="6" required minlength="10">{{ old('message') }}</textarea>
                        @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="newsletter" name="newsletter" value="1" @checked(old('newsletter'))>
                            <label class="form-check-label fw-normal" for="newsletter">Recevoir les nouveautés et les promotions par email</label>
                        </div>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="bh-btn bh-btn--primary" id="contactSubmit"><i class="fas fa-paper-plane"></i>Envoyer le message</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.getElementById('contactForm').addEventListener('submit', function () {
    var b = document.getElementById('contactSubmit');
    b.classList.add('is-loading');
    b.innerHTML = '<span class="spinner-border spinner-border-sm"></span>Envoi en cours';
});
</script>
@endsection
