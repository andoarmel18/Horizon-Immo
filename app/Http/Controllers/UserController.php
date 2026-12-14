<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Notifications\ActivationCompte;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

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

        DB::beginTransaction();

        try {
            $user = User::create([
                'name' => $validated['name'],
                'first_name' => $validated['first_name'],
                'email' => $validated['mail'],
                'password' => $validated['password'],
                'telephone' => $validated['tel'],
                'role' => $validated['type_compte'],
            ]);

            $token = Str::random(64);

            $user->forceFill([
                'activation_token' => hash('sha256', $token),
                'activation_expires_at' => now()->addDay(),
            ])->save();

            // Si l'envoi échoue, l'utilisateur n'est pas enregistré
            $user->notify(new ActivationCompte($token));

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();

            Log::error("Échec de l'inscription", [
                'email' => $validated['mail'],
                'exception' => $e,
            ]);

            return back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->with('error', "L'inscription a échoué. Veuillez réessayer.");
        }

        return back()->with('success', 'Consultez vos emails pour activer votre compte.');
    }

    public function activer(string $token)
    {
        $user = User::where('activation_token', hash('sha256', $token))
            ->where('activation_expires_at', '>', now())
            ->firstOrFail();

        $user->forceFill([
            'activated_at' => now(),
            'activation_token' => null,
            'activation_expires_at' => null,
            'statut' => 'actif'
        ])->save();

        return redirect()->route('login')->with('success', 'Compte activé !');
    }
}
