@extends('client.home.layouts.app')

@section('title', 'Commande annulée | buyhere')

@section('content')
<div class="container py-5 text-center">
    <div class="card border-0 shadow-sm mx-auto" style="max-width: 500px;">
        <div class="card-body p-5">
            <div class="mb-4">
                <div class="bg-warning rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                    <i class="fas fa-times fa-2x text-white"></i>
                </div>
            </div>

            <h1 class="mb-3">Payment Cancelled</h1>
            <p class="text-muted mb-4">
                Your payment has been cancelled. No amount was deducted from your account.
            </p>

            <div class="alert alert-warning mb-4">
                <div class="d-flex">
                    <i class="fas fa-exclamation-triangle me-2 mt-1"></i>
                    <div>
                        <strong>Payment Not Completed</strong><br>
                        You can try again or contact us if you need assistance.
                    </div>
                </div>
            </div>

            <div class="d-grid gap-2">
                <a href="{{ route('cart.index') }}" class="btn btn-primary">
                    <i class="fas fa-shopping-cart me-2"></i>Return to Cart
                </a>
                <a href="{{ route('home') }}" class="btn btn-outline-primary">
                    <i class="fas fa-home me-2"></i>Continue Shopping
                </a>
            </div>

            <hr class="my-4">

            <p class="small text-muted">
                Need help? Contact our <a href="{{ route('contact') }}">customer support</a>.
            </p>
        </div>
    </div>
</div>
@endsection
