<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function is_signed()
    {
        if (Auth::check()) {
            return view("home.index");
        }
        return view("auth.login");
    }

    public function login(Request $request)
    {
        // Validation des champs
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // Vérifier les identifiants
        if (Auth::attempt($credentials)) {

            // Régénérer la session
            $request->session()->regenerate();

            return view("home.index");
        }

        // Identifiants incorrects
        return back()->withErrors([
            'mail' => 'Adresse e-mail ou mot de passe incorrect.',
        ])->onlyInput('mail');
    }





}
