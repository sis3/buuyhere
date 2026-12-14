@extends('client.home.layouts.app')

@section('title', 'Connexion Client | buyhere')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow-lg border-0">
                <div class="card-header text-white text-center py-3" style="background-color: #1B5778">
                    <h4 class="mb-0">
                        <i class="fas fa-user-circle me-2"></i>
                        Connexion Client
                    </h4>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('customer.login') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">
                                <i class="fas fa-envelope me-2 text-muted"></i>Email
                            </label>
                            <input type="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   id="email"
                                   name="email"
                                   value="{{ old('email') }}"
                                   placeholder="votre@email.com"
                                   required
                                   autofocus>
                            @error('email')
                                <div class="invalid-feedback d-block">
                                    <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold">
                                <i class="fas fa-lock me-2 text-muted"></i>Mot de passe
                            </label>
                            <input type="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   id="password"
                                   name="password"
                                   placeholder="Votre mot de passe"
                                   required>
                            @error('password')
                                <div class="invalid-feedback d-block">
                                    <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- CAPTCHA Compact -->
                        <div class="mb-3">
                            <div class="border rounded p-3" style="border-color: #1B5778 !important; background-color: rgba(27, 87, 120, 0.05);">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <label class="form-label fw-semibold mb-0">
                                        <i class="fas fa-shield-alt me-2" style="color: #1B5778"></i>
                                        Sécurité
                                    </label>
                                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="refreshCaptcha()" style="font-size: 0.8rem;">
                                        <i class="fas fa-redo-alt"></i>
                                    </button>
                                </div>

                                <div class="text-center mb-2">
                                    <small class="text-muted d-block mb-1">Résolvez :</small>
                                    <div class="h3 fw-bold mb-1" style="color: #1B5778">
                                        {{ session('captcha_question', '5 + 3') }} = ?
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

                        <div class="mb-3">
                            <div class="form-check">
                                <input type="checkbox"
                                       class="form-check-input"
                                       id="remember"
                                       name="remember"
                                       style="border-color: #1B5778">
                                <label class="form-check-label" for="remember">
                                    Se souvenir de moi
                                </label>
                            </div>
                        </div>

                        <div class="d-grid mb-3">
                            <button type="submit" class="btn text-white btn-lg" id="loginBtn" style="background-color: #1B5778; border-color: #1B5778">
                                <i class="fas fa-sign-in-alt me-2"></i>Se connecter
                            </button>
                        </div>

                        <div class="text-center mb-3">
                            <a href="{{ route('customer.password.request') }}" class="text-decoration-none" style="color: #1B5778">
                                <i class="fas fa-key me-1"></i>Mot de passe oublié ?
                            </a>
                        </div>

                        <hr class="my-3">

                        <div class="text-center">
                            <p class="mb-2 small">Pas encore de compte ?</p>
                            <a href="{{ route('customer.register') }}" class="btn btn-outline-success btn-sm">
                                <i class="fas fa-user-plus me-1"></i>Créer un compte
                            </a>
                        </div>
                    </form>
                </div>
                <div class="card-footer bg-light text-center py-2">
                    <small class="text-muted">
                        <i class="fas fa-shield-alt me-1"></i>
                        Sécurité garantie
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.card {
    border-radius: 12px;
    overflow: hidden;
    border: 1px solid rgba(27, 87, 120, 0.2);
}
.card-header {
    border-radius: 12px 12px 0 0 !important;
}
.form-control:focus {
    border-color: #1B5778;
    box-shadow: 0 0 0 0.25rem rgba(27, 87, 120, 0.25);
}
.btn-outline-success {
    border-color: #1B5778;
    color: #1B5778;
}
.btn-outline-success:hover {
    background-color: #1B5778;
    border-color: #1B5778;
    color: white;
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

    fetch('{{ route("customer.login") }}', {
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
document.getElementById('loginBtn').closest('form').addEventListener('submit', function(e) {
    const captchaInput = document.getElementById('captcha_answer');
    const loginBtn = document.getElementById('loginBtn');

    if (!captchaInput.value.trim()) {
        e.preventDefault();
        captchaInput.focus();
        showToast('Veuillez résoudre l\'opération', 'warning');
        return;
    }

    loginBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Connexion...';
    loginBtn.disabled = true;
});

// Focus sur CAPTCHA si erreur
@if($errors->has('captcha_answer'))
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('captcha_answer').focus();
    });
@endif
</script>
@endsection
