<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App\Services\CartService;

class CustomerLoginController extends Controller
{
    public function showLoginForm()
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
            'captcha_question' => "$num1 $operator $num2",
            'captcha_answer' => $correctAnswer,
            'captcha_generated_at' => now()
        ]);

        return view('client.auth.login', [
            'captcha_question' => "$num1 $operator $num2"
        ]);
    }

    public function login(Request $request)
    {
        // Validation des données
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'captcha_answer' => 'required|numeric'
        ]);

        // Vérifier le CAPTCHA
        $userAnswer = (int) $request->input('captcha_answer');
        $correctAnswer = session('captcha_answer');
        $generatedAt = session('captcha_generated_at');

        // Vérifier si le CAPTCHA a expiré (5 minutes)
        if (!$correctAnswer || !$generatedAt || $generatedAt->lt(now()->subMinutes(5))) {
            $this->regenerateCaptcha();
            return back()
                ->withErrors(['captcha_answer' => 'Le CAPTCHA a expiré.'])
                ->withInput($request->except('password', 'captcha_answer'));
        }

        // Vérifier la réponse
        if ($userAnswer !== $correctAnswer) {
            $this->regenerateCaptcha();
            return back()
                ->withErrors(['captcha_answer' => 'Réponse incorrecte.'])
                ->withInput($request->except('password', 'captcha_answer'));
        }

        // Authentification
        $credentials = $request->only('email', 'password');
        $remember = $request->has('remember');

        if (Auth::guard('customer')->attempt($credentials, $remember)) {
            $request->session()->regenerate();
            session()->forget(['captcha_question', 'captcha_answer', 'captcha_generated_at']);

            // Le panier constitué avant la connexion rejoint celui du compte
            app(CartService::class)->mergeGuestCartInto(Auth::guard('customer')->user());

            $name = Auth::guard('customer')->user()->first_name;

            return redirect()->intended(route('home'))->with('success', "Bonjour {$name}, vous êtes connecté(e).");
        }

        $this->regenerateCaptcha();
        return back()
            ->withErrors(['email' => 'Identifiants incorrects'])
            ->withInput($request->except('password', 'captcha_answer'));
    }

    private function regenerateCaptcha()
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
            'captcha_question' => "$num1 $operator $num2",
            'captcha_answer' => $correctAnswer,
            'captcha_generated_at' => now()
        ]);
    }

    public function logout(Request $request)
    {
        Auth::guard('customer')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
