@extends('client.home.layouts.app')

@section('title', 'Nouveau mot de passe | buyhere')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg border-0">
                <div class="card-header text-white text-center py-4" style="background-color: #1B5778">
                    <h3 class="mb-0">
                        <i class="fas fa-lock me-2"></i>
                        Nouveau mot de passe
                    </h3>
                    <p class="mb-0 mt-2">Définissez votre nouveau mot de passe</p>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('customer.password.update') }}">
                        @csrf

                        <input type="hidden" name="token" value="{{ $token }}">

                        <div class="mb-4">
                            <label for="email" class="form-label fw-bold">
                                <i class="fas fa-envelope me-2"></i>Adresse Email
                            </label>
                            <input type="email"
                                   class="form-control form-control-lg @error('email') is-invalid @enderror"
                                   id="email"
                                   name="email"
                                   value="{{ $email ?? old('email') }}"
                                   placeholder="votre@email.com"
                                   required
                                   autofocus
                                   readonly>
                            @error('email')
                                <div class="invalid-feedback d-block">
                                    <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label fw-bold">
                                <i class="fas fa-lock me-2"></i>Nouveau mot de passe
                            </label>
                            <input type="password"
                                   class="form-control form-control-lg @error('password') is-invalid @enderror"
                                   id="password"
                                   name="password"
                                   placeholder="Minimum 8 caractères"
                                   required>
                            @error('password')
                                <div class="invalid-feedback d-block">
                                    <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                </div>
                            @enderror
                            <small class="form-text text-muted">Minimum 8 caractères</small>
                        </div>

                        <div class="mb-4">
                            <label for="password-confirm" class="form-label fw-bold">
                                <i class="fas fa-lock me-2"></i>Confirmer le mot de passe
                            </label>
                            <input type="password"
                                   class="form-control form-control-lg"
                                   id="password-confirm"
                                   name="password_confirmation"
                                   placeholder="Répétez votre mot de passe"
                                   required>
                        </div>

                        <div class="d-grid mb-4">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-save me-2"></i>Réinitialiser le mot de passe
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
