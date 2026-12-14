<?php

namespace App\Http\Controllers\Client;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CustomerController extends Controller
{
    public function dashboard()
    {
        return view('client.customer.dashboard');
    }

    public function profile()
    {
        return view('client.customer.profile');
    }

    public function updateProfile(Request $request)
    {
        // Minimal stub: validate and redirect back
        $request->validate([
            'name' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
        ]);

        return redirect()->back()->with('success', 'Profil mis à jour (stub).');
    }
}
