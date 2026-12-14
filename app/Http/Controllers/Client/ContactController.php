<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactFormSubmitted;
use App\Support\ShopMail;

class ContactController extends Controller
{
    /**
     * Afficher la page de contact
     */
    public function index()
    {
        return view('client.contact.index');
    }

    /**
     * Traiter la soumission du formulaire de contact :
     * le message est envoyé à la boutique, une copie de confirmation au visiteur.
     */
    public function submit(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|min:10|max:5000',
            'newsletter' => 'nullable',
        ]);

        if ($validator->fails()) {
            return redirect()->route('contact')->withErrors($validator)->withInput();
        }

        $data = $validator->validated();
        $shopEmail = ShopMail::recipient();

        try {
            if ($shopEmail) {
                Mail::to($shopEmail)->send(new ContactFormSubmitted($data));
            }

            Mail::to($data['email'])->send(new ContactFormSubmitted($data, true));
        } catch (\Throwable $e) {
            Log::error('Envoi du message de contact impossible : ' . $e->getMessage());

            return redirect()->route('contact')
                ->with('error', "Votre message n'a pas pu être envoyé pour le moment. Contactez-nous par WhatsApp ou réessayez plus tard.")
                ->withInput();
        }

        return redirect()->route('contact')
            ->with('success', 'Votre message a été envoyé avec succès ! Nous vous répondrons bientôt.');
    }
}
