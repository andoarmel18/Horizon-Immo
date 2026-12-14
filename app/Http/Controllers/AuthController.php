<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{

    public function login(Request $request)
    {
        // Validation des champs
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $remember = $request->boolean('remember');



        // Vérifier les identifiants
        if (Auth::attempt($credentials, $remember)) {
            if (Auth::user()->statut !== 'actif') {
                Auth::logout();

                return back()->withErrors([
                    'email' => 'Votre compte est désactivé. Veuillez contacter l’administrateur.',
                ])->onlyInput('email');
            }
            // Régénérer la session
            $request->session()->regenerate();


            return redirect()->intended();
        }

        // Identifiants incorrects
        return back()->withErrors([
            'email' => 'Adresse e-mail ou mot de passe incorrect.',
        ])->onlyInput('email');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
