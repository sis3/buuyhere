<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Services\CartService;

class CustomerRegisterController extends Controller
{
    public function showRegistrationForm()
    {
        // Générer une opération CAPTCHA simple
        $num1 = rand(1, 10);
        $num2 = rand(1, 10);
        $operators = ['+', '-', '×'];
        $operator = $operators[array_rand($operators)];

        // Calculer la réponse correcte
        switch($operator) {
            case '+': $correctAnswer = $num1 + $num2; break;
            case '-': $correctAnswer = $num1 - $num2; break;
            case '×': $correctAnswer = $num1 * $num2; break;
            default: $correctAnswer = $num1 + $num2;
        }

        // Stocker la réponse dans la session
        session([
            'register_captcha_question' => "$num1 $operator $num2",
            'register_captcha_answer' => $correctAnswer,
            'register_captcha_generated_at' => now()
        ]);

        return view('client.auth.register', [
            'captcha_question' => "$num1 $operator $num2"
        ]);
    }

    public function register(Request $request)
    {
        // Validation des données
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:customers',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'city' => 'required|string',
            'captcha_answer' => 'required|numeric',
            'terms' => 'required|accepted'
        ]);

        // Vérifier le CAPTCHA
        $userAnswer = (int) $request->input('captcha_answer');
        $correctAnswer = session('register_captcha_answer');
        $generatedAt = session('register_captcha_generated_at');

        // Vérifier si le CAPTCHA a expiré (5 minutes)
        if (!$correctAnswer || !$generatedAt || $generatedAt->lt(now()->subMinutes(5))) {
            $this->regenerateRegisterCaptcha();
            return back()
                ->withErrors(['captcha_answer' => 'Le CAPTCHA a expiré.'])
                ->withInput($request->except('password', 'password_confirmation', 'captcha_answer'));
        }

        // Vérifier la réponse
        if ($userAnswer !== $correctAnswer) {
            $this->regenerateRegisterCaptcha();
            return back()
                ->withErrors(['captcha_answer' => 'Réponse incorrecte.'])
                ->withInput($request->except('password', 'password_confirmation', 'captcha_answer'));
        }

        // Créer l'utilisateur
        $customer = Customer::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'address' => $request->address,
            'city' => $request->city,
            // On retire les champs pays et postal_code
            //'country' => null, // ou une valeur par défaut si nécessaire
            //'postal_code' => null, // ou une valeur par défaut si nécessaire
        ]);

        // Nettoyer le CAPTCHA de la session
        session()->forget(['register_captcha_question', 'register_captcha_answer', 'register_captcha_generated_at']);

        // Connecter automatiquement le client
        Auth::guard('customer')->login($customer);
        $request->session()->regenerate();

        // Le panier constitué avant l'inscription rejoint celui du compte
        app(CartService::class)->mergeGuestCartInto($customer);

        return redirect()->intended(route('home'))
            ->with('success', "Bienvenue {$customer->first_name}, votre compte a été créé !");
    }

    private function regenerateRegisterCaptcha()
    {
        $num1 = rand(1, 10);
        $num2 = rand(1, 10);
        $operators = ['+', '-', '×'];
        $operator = $operators[array_rand($operators)];

        switch($operator) {
            case '+': $correctAnswer = $num1 + $num2; break;
            case '-': $correctAnswer = $num1 - $num2; break;
            case '×': $correctAnswer = $num1 * $num2; break;
            default: $correctAnswer = $num1 + $num2;
        }

        session([
            'register_captcha_question' => "$num1 $operator $num2",
            'register_captcha_answer' => $correctAnswer,
            'register_captcha_generated_at' => now()
        ]);
    }
}
