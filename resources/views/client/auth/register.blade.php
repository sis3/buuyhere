@extends('client.home.layouts.app')

@section('title', 'Inscription Client | buyhere')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg border-0">
                <div class="card-header text-white text-center py-4" style="background-color: #1B5778">
                    <h3 class="mb-0">
                        <i class="fas fa-user-plus me-2"></i>
                        Créer un compte client
                    </h3>
                    <p class="mb-0 mt-2">Rejoignez notre communauté de clients satisfaits</p>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('customer.register') }}">
                        @csrf

                        <div class="row mb-4">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label fw-bold">
                                    <i class="fas fa-user me-2" style="color: #1B5778"></i>Nom complet *
                                </label>
                                <input type="text"
                                       class="form-control @error('name') is-invalid @enderror"
                                       id="name"
                                       name="name"
                                       value="{{ old('name') }}"
                                       placeholder="John Doe"
                                       required>
                                @error('name')
                                    <div class="invalid-feedback d-block">
                                        <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label fw-bold">
                                    <i class="fas fa-envelope me-2" style="color: #1B5778"></i>Email *
                                </label>
                                <input type="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       id="email"
                                       name="email"
                                       value="{{ old('email') }}"
                                       placeholder="john@example.com"
                                       required>
                                @error('email')
                                    <div class="invalid-feedback d-block">
                                        <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label fw-bold">
                                    <i class="fas fa-phone me-2" style="color: #1B5778"></i>Téléphone *
                                </label>
                                <input type="tel"
                                       class="form-control @error('phone') is-invalid @enderror"
                                       id="phone"
                                       name="phone"
                                       value="{{ old('phone') }}"
                                       placeholder="+225 01 23 45 67 89"
                                       required>
                                @error('phone')
                                    <div class="invalid-feedback d-block">
                                        <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="city" class="form-label fw-bold">
                                    <i class="fas fa-city me-2" style="color: #1B5778"></i>Ville *
                                </label>
                                <input type="text"
                                       class="form-control @error('city') is-invalid @enderror"
                                       id="city"
                                       name="city"
                                       value="{{ old('city') }}"
                                       placeholder="Abidjan"
                                       required>
                                @error('city')
                                    <div class="invalid-feedback d-block">
                                        <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="address" class="form-label fw-bold">
                                <i class="fas fa-home me-2" style="color: #1B5778"></i>Adresse complète *
                            </label>
                            <textarea class="form-control @error('address') is-invalid @enderror"
                                      id="address"
                                      name="address"
                                      rows="3"
                                      placeholder="Votre adresse complète (rue, quartier, etc.)"
                                      required>{{ old('address') }}</textarea>
                            @error('address')
                                <div class="invalid-feedback d-block">
                                    <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6 mb-3">
                                <label for="password" class="form-label fw-bold">
                                    <i class="fas fa-key me-2" style="color: #1B5778"></i>Mot de passe *
                                </label>
                                <input type="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       id="password"
                                       name="password"
                                       placeholder="Minimum 8 caractères"
                                       required>
                                @error('password')
                                    <div class="invalid-feedback d-block">
                                        <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1" style="color: #1B5778"></i>
                                    Minimum 8 caractères, avec majuscules et chiffres
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="password_confirmation" class="form-label fw-bold">
                                    <i class="fas fa-key me-2" style="color: #1B5778"></i>Confirmer le mot de passe *
                                </label>
                                <input type="password"
                                       class="form-control"
                                       id="password_confirmation"
                                       name="password_confirmation"
                                       placeholder="Répétez votre mot de passe"
                                       required>
                            </div>
                        </div>

                        <!-- CAPTCHA Compact pour l'inscription -->
                        <div class="mb-4">
                            <div class="border rounded p-3" style="border-color: #1B5778 !important; background-color: rgba(27, 87, 120, 0.05);">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <label class="form-label fw-semibold mb-0">
                                        <i class="fas fa-shield-alt me-2" style="color: #1B5778"></i>
                                        Vérification de sécurité
                                    </label>
                                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="refreshCaptcha()" style="font-size: 0.8rem;">
                                        <i class="fas fa-redo-alt"></i>
                                    </button>
                                </div>

                                <div class="text-center mb-2">
                                    <small class="text-muted d-block mb-1">Résolvez :</small>
                                    <div class="h3 fw-bold mb-1" style="color: #1B5778">
                                        {{ session('register_captcha_question', '5 + 3') }} = ?
                                    </div>
                                </div>

                                <div class="mb-1">
                                    <input type="number"
                                           class="form-control form-control-sm text-center @error('captcha_answer') is-invalid @enderror"
                                           id="captcha_answer"
                                           name="captcha_answer"
                                           placeholder="Résultat"
                                           required
                                           min="-100"
                                           max="100"
                                           step="1"
                                           style="border-color: #1B5778">
                                    @error('captcha_answer')
                                        <div class="invalid-feedback d-block">
                                            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <small class="text-muted d-block text-center">
                                    <i class="fas fa-clock me-1"></i>Expire dans 5 min
                                </small>
                            </div>
                        </div>

                        <div class="mb-4">
                            <div class="form-check">
                                <input type="checkbox"
                                       class="form-check-input"
                                       id="terms"
                                       name="terms"
                                       required
                                       style="border-color: #1B5778">
                                <label class="form-check-label" for="terms">
                                    J'accepte les
                                    <a href="{{ route('terms.service') }}" class="text-decoration-none" style="color: #1B5778">Conditions d'utilisation</a>
                                    et la
                                    <a href="{{ route('privacy.policy') }}" class="text-decoration-none" style="color: #1B5778">Politique de confidentialité</a>
                                </label>
                            </div>
                        </div>

                        <div class="d-grid gap-2 mb-4">
                            <button type="submit" class="btn btn-lg text-white" id="registerBtn" style="background-color: #1B5778; border-color: #1B5778">
                                <i class="fas fa-user-check me-2"></i>Créer mon compte
                            </button>
                        </div>

                        <div class="text-center">
                            <p class="mb-3">
                                Déjà client ?
                                <a href="{{ route('customer.login') }}" class="text-decoration-none fw-bold" style="color: #1B5778">
                                    Connectez-vous ici
                                </a>
                            </p>

                            <small class="text-muted">
                                <i class="fas fa-shield-alt me-1" style="color: #1B5778"></i>
                                Vos informations sont sécurisées avec cryptage SSL
                            </small>
                        </div>

                        <hr class="my-4">

                        <div class="text-center">
                            <h5 class="mb-3">Avantages de notre compte client :</h5>
                            <div class="row">
                                <div class="col-md-3 mb-3">
                                    <div class="text-center">
                                        <i class="fas fa-shopping-cart fa-2x mb-2" style="color: #1B5778"></i>
                                        <p class="small mb-0">Panier sauvegardé</p>
                                    </div>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <div class="text-center">
                                        <i class="fas fa-shipping-fast fa-2x mb-2" style="color: #1B5778"></i>
                                        <p class="small mb-0">Livraison rapide</p>
                                    </div>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <div class="text-center">
                                        <i class="fas fa-tags fa-2x mb-2" style="color: #1B5778"></i>
                                        <p class="small mb-0">Promotions exclusives</p>
                                    </div>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <div class="text-center">
                                        <i class="fas fa-history fa-2x mb-2" style="color: #1B5778"></i>
                                        <p class="small mb-0">Historique des commandes</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="card-footer bg-light text-center py-3">
                    <small class="text-muted">
                        <i class="fas fa-question-circle me-1" style="color: #1B5778"></i>
                        Besoin d'aide ? Contactez-nous au
                        <a href="tel:+2250789461730" class="text-decoration-none" style="color: #1B5778">+2250789461730</a>
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.card {
    border-radius: 20px;
    overflow: hidden;
    border: 1px solid rgba(27, 87, 120, 0.2);
}
.card-header {
    border-radius: 20px 20px 0 0 !important;
}
.btn-lg {
    padding: 0.75rem 1.5rem;
    font-size: 1.1rem;
}
.form-control, .form-select {
    border-radius: 10px;
    padding: 0.75rem 1rem;
    border: 1px solid #dee2e6;
}
.form-control:focus, .form-select:focus {
    border-color: #1B5778;
    box-shadow: 0 0 0 0.25rem rgba(27, 87, 120, 0.25);
}
.invalid-feedback {
    color: #dc3545;
}
.form-check-input:checked {
    background-color: #1B5778;
    border-color: #1B5778;
}
.form-text {
    color: #6c757d;
    font-size: 0.875rem;
    margin-top: 0.25rem;
}
</style>

<script>
// Fonction pour rafraîchir le CAPTCHA
function refreshCaptcha() {
    const btn = document.querySelector('button[onclick="refreshCaptcha()"]');
    const icon = btn.querySelector('i');
    const originalClass = icon.className;

    icon.className = 'fas fa-spinner fa-spin';
    btn.disabled = true;

    fetch('{{ route("customer.register") }}', {
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.text())
    .then(html => {
        const parser = new DOMParser();
        const doc = parser.parseFromString(html, 'text/html');
        const newCaptcha = doc.querySelector('[style*="color: #1B5778"].h3');

        if (newCaptcha) {
            document.querySelector('[style*="color: #1B5778"].h3').innerHTML = newCaptcha.innerHTML;
            document.getElementById('captcha_answer').value = '';
            showToast('Nouvelle opération générée', 'success');
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        showToast('Erreur, rafraîchissez la page', 'danger');
    })
    .finally(() => {
        icon.className = originalClass;
        btn.disabled = false;
    });
}

// Fonction pour afficher des toasts
function showToast(message, type) {
    const toastId = 'toast-' + Date.now();
    const toastHtml = `
        <div id="${toastId}" class="toast align-items-center text-bg-${type} border-0 position-fixed"
             style="top: 20px; right: 20px; z-index: 1050" role="alert">
            <div class="d-flex">
                <div class="toast-body">
                    <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'} me-2"></i>
                    ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    `;

    document.body.insertAdjacentHTML('beforeend', toastHtml);
    const toastElement = document.getElementById(toastId);
    const toast = new bootstrap.Toast(toastElement, { delay: 3000 });
    toast.show();

    toastElement.addEventListener('hidden.bs.toast', function () {
        toastElement.remove();
    });
}

// Validation côté client
document.getElementById('registerBtn').closest('form').addEventListener('submit', function(e) {
    const captchaInput = document.getElementById('captcha_answer');
    const termsInput = document.getElementById('terms');
    const registerBtn = document.getElementById('registerBtn');

    // Vérifier le CAPTCHA
    if (!captchaInput.value.trim()) {
        e.preventDefault();
        captchaInput.focus();
        showToast('Veuillez résoudre l\'opération de sécurité', 'warning');
        return;
    }

    // Vérifier les conditions
    if (!termsInput.checked) {
        e.preventDefault();
        termsInput.focus();
        showToast('Veuillez accepter les conditions d\'utilisation', 'warning');
        return;
    }

    // Vérifier le mot de passe
    const password = document.getElementById('password').value;
    const passwordConfirm = document.getElementById('password_confirmation').value;

    if (password.length < 8) {
        e.preventDefault();
        showToast('Le mot de passe doit faire au moins 8 caractères', 'warning');
        return;
    }

    if (password !== passwordConfirm) {
        e.preventDefault();
        showToast('Les mots de passe ne correspondent pas', 'warning');
        return;
    }

    registerBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Création du compte...';
    registerBtn.disabled = true;
});

// Validation en temps réel pour le mot de passe
document.getElementById('password').addEventListener('input', function(e) {
    const password = e.target.value;
    const feedback = document.createElement('small');
    feedback.className = 'form-text d-block';

    let messages = [];

    if (password.length < 8) {
        messages.push('Minimum 8 caractères');
    }
    if (!/[A-Z]/.test(password)) {
        messages.push('Au moins une majuscule');
    }
    if (!/\d/.test(password)) {
        messages.push('Au moins un chiffre');
    }

    // Supprimer l'ancien feedback s'il existe
    const oldFeedback = document.getElementById('password-feedback');
    if (oldFeedback) {
        oldFeedback.remove();
    }

    if (messages.length > 0) {
        feedback.id = 'password-feedback';
        feedback.innerHTML = '<i class="fas fa-exclamation-circle me-1"></i>' + messages.join(', ');
        feedback.style.color = '#dc3545';
        e.target.parentNode.appendChild(feedback);
    }
});

// Focus sur CAPTCHA si erreur
@if($errors->has('captcha_answer'))
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('captcha_answer').focus();
    });
@endif

// Effet de focus sur les champs
document.querySelectorAll('.form-control, .form-select').forEach(element => {
    element.addEventListener('focus', function() {
        this.style.borderColor = '#1B5778';
        this.style.boxShadow = '0 0 0 0.25rem rgba(27, 87, 120, 0.25)';
    });

    element.addEventListener('blur', function() {
        this.style.borderColor = '';
        this.style.boxShadow = '';
    });
});
</script>
@endsection
