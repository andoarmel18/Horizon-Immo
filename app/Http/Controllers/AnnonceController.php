<?php

namespace App\Http\Controllers;

use App\Models\Annonce;
use App\Models\Type_bien;
use App\Models\Type_prix;
use App\Models\Type_transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Nette\Utils\Type;

class AnnonceController extends Controller
{
    public function annonceCreateView()
    {

        $type_prixs = Type_prix::all('id', 'libelle');

        $type_transactions = Type_transaction::all('id', 'libelle');

        $type_biens = Type_bien::all('id', 'labelle');

        return view('offre.creation', compact('type_prixs', 'type_transactions', 'type_biens'));
    }

    public function offerRegister(Request $request)
    {

        $request->validate([
            // Informations principales
            'Titre' => ['required', 'string', 'max:255'],
            'Description' => ['required', 'string'],

            // Prix
            'prix' => ['required', 'numeric', 'min:0'],
            'id_type_prix' => ['required', 'uuid', 'exists:type_prixs,id'],

            // Types
            'id_type_transaction' => ['required', 'uuid', 'exists:type_transactions,id'],
            'id_type_bien' => ['required', 'uuid', 'exists:type_biens,id'],

            // Caractéristiques du bien
            'surface' => ['nullable', 'numeric', 'min:0'],
            'nb_piece' => ['nullable', 'integer', 'min:0'],
            'nb_chamre' => ['nullable', 'integer', 'min:0'],

            // Location
            'periodicite_loyer' => ['nullable', 'string', 'max:100'],
            'caution' => ['nullable', 'numeric', 'min:0'],

            // Localisation
            'adresse' => ['nullable', 'string', 'max:255'],
            'ville' => ['required', 'string', 'max:150'],
            'quartier' => ['nullable', 'string', 'max:150'],
            'latitude' => ['nullable', 'numeric', 'between:-0,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],

            // Images et vidéos
            'images' => ['nullable', 'array'],
            'images.*' => [
                'file',
                'mimes:jpg,jpeg,png,gif,webp,mp4,mov,webm,avi,mkv',
                'max:102400',
            ],
        ]);

        // Création de l'annonce
        $annonce = Annonce::create(
            array_merge(
                $request->except('images'),
                ['id_users' => Auth::id()]
            )
        );

        return redirect()
            ->route('creation-offre')
            ->with('success', 'Offre créée avec succès.');
    }
}
