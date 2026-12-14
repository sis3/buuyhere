<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CustomerResetPasswordController extends Controller
{
    public function showResetForm(Request $request, $token = null)
    {
        return view('client.auth.passwords.reset')->with(
            ['token' => $token, 'email' => $request->email]
        );
    }

    public function reset(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|confirmed|min:8',
        ]);

        $response = Password::broker('customers')->reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password)
                ])->setRememberToken(Str::random(60));

                $user->save();

                event(new PasswordReset($user));
            }
        );

        return $response == Password::PASSWORD_RESET
            ? redirect()->route('customer.login')->with('status', __($response))
            : back()->withErrors(['email' => __($response)]);
    }
}
