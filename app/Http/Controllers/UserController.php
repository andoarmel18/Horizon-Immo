<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function register(Request $request)
    {


        $validated = $request->validate(
            [
                "name" => ['required', 'string', 'min:3', 'max:100'],
                "first_name" => ['required', 'string', 'min:3', 'max:100'],
                "mail" => ["required", "string", "email", 'unique:users,email'],
                "password" => ["required", "string", "min:8", "confirmed"],
                "tel" => [
                    'required',
                    'regex:/^(?:\+261|0)(?:34|33|36|38|32)[0-9]{7}$/',
                ],
                'type_compte' => [
                    'required',
                    'in:Client,Vendeur,Intermediaire',
                ],
            ],
            [
                'name.required' => 'Le nom est obligatoire.',
                'first_name.required' => 'Le prénom est obligatoire.',
                'mail.required' => 'L’adresse courriel est obligatoire.',
                'mail.email' => 'L’adresse courriel est invalide.',
                'mail.unique' => 'Cette adresse courriel est déjà utilisée.',
                'tel.required' => 'Le numéro de téléphone est obligatoire.',
                'tel.regex' => 'Numero de telephone invalide',
                'type_compte.required' => 'Veuillez sélectionner un type de compte.',
                'type_compte.in' => 'Le type de compte sélectionné est invalide.',
                'password.required' => 'Le mot de passe est obligatoire.',
                'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
                'password.confirmed' => 'Les mots de passe ne correspondent pas.',
            ]
        );

        User::create([
            'name'=> $validated['name'],
            'first_name' => $validated['first_name'],
            'email' => $validated['mail'],
            'password'=> $validated['password'],
            'telephone' => $validated['tel'],
            'role' => $validated['type_compte']
        ]);

        return back()->with('success','Utilisateur creer avec succes');
    }
}
