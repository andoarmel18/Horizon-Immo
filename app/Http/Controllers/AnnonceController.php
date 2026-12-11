<?php

namespace App\Http\Controllers;

use App\Models\Annonce;
use App\Models\Piece_joint;
use App\Models\Type_bien;
use App\Models\Type_prix;
use App\Models\Type_transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Alignment;
use Intervention\Image\Format;
use Intervention\Image\Laravel\Facades\Image;
use Intervention\Image\Typography\FontFactory;

class AnnonceController extends Controller
{
    public function annonceCreateView()
    {
        $type_prixs = Type_prix::all(['id', 'libelle']);
        $type_transactions = Type_transaction::all(['id', 'libelle']);
        $type_biens = Type_bien::all(['id', 'labelle']);

        return view('offre.creation', compact('type_prixs', 'type_transactions', 'type_biens'));
    }

    public function offerRegister(Request $request)
    {
        $validated = $request->validate([
            'Titre' => ['required', 'string', 'max:255'],
            'Description' => ['required', 'string'],

            'prix' => ['required', 'numeric', 'min:0'],
            'id_type_prix' => ['required', 'uuid', 'exists:type_prixs,id'],

            'id_type_transaction' => ['required', 'uuid', 'exists:type_transactions,id'],
            'id_type_bien' => ['required', 'uuid', 'exists:type_biens,id'],

            'surface' => ['nullable', 'numeric', 'min:0'],
            'nb_piece' => ['nullable', 'integer', 'min:0'],
            'nb_chambre' => ['nullable', 'integer', 'min:0'],

            'periodicite_loyer' => ['nullable', 'string', 'max:100'],
            'caution' => ['nullable', 'numeric', 'min:0'],

            'adresse' => ['nullable', 'string', 'max:255'],
            'ville' => ['required', 'string', 'max:150'],
            'quartier' => ['nullable', 'string', 'max:150'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],

            'images' => ['nullable', 'array'],
            'images.*' => [
                'file',
                'mimes:jpg,jpeg,png,gif,webp,mp4,mov,webm,avi,mkv',
                'max:102400', // 100 Mo
            ],
        ]);

        $storedPaths = [];

        DB::beginTransaction();

        try {
            $annonce = Annonce::create(
                array_merge(
                    Arr::except($validated, ['images']),
                    ['id_users' => Auth::id()]
                )
            );

            foreach ($request->file('images', []) as $index => $file) {
                $mimeType = $file->getMimeType();

                if (str_starts_with($mimeType, 'image/')) {
                    // Image : redimensionnée + filigrane, une seule fois ici
                    $binary = $this->watermarkImage($file->getRealPath());
                    $mimeType = 'image/jpeg';
                } else {
                    // Vidéo : enregistrée telle quelle
                    $binary = file_get_contents($file->getRealPath());
                }

                $path = 'offres/' . Str::uuid() . '.enc';

                Storage::disk('local')->put($path, Crypt::encryptString($binary));
                $storedPaths[] = $path;

                $annonce->piece_joints()->create([
                    'type_media' => $mimeType,
                    'url' => $path,
                    'est_principal' => $index === 0,
                    'ordre' => $index,
                ]);
            }

            DB::commit();

            return redirect()
                ->route('creation-offre')
                ->with('success', 'Offre créée avec succès.');
        } catch (\Throwable $th) {
            DB::rollBack();

            if (!empty($storedPaths)) {
                Storage::disk('local')->delete($storedPaths);
            }

            throw $th;
        }
    }

    /**
     * Redimensionne l'image et ajoute le filigrane. Retourne le JPEG en binaire.
     */
    private function watermarkImage(string $path): string
    {
        $image = Image::decodePath($path)->scaleDown(width: 1280);

        $image->text(
            'Immo Horizon',
            (int) ($image->width() / 2),
            (int) ($image->height() / 2),
            function (FontFactory $font) {
                $font->filepath(public_path('fonts/DejaVuSans-Bold.ttf'));
                $font->size(60);
                $font->color('#808080');
                $font->stroke('000000', 2);
                $font->align(Alignment::CENTER, Alignment::CENTER);
                $font->angle(30);
            }
        );

        return (string) $image->encodeUsingFormat(Format::JPEG, quality: 75);
    }

    public function showImage(string $id)
    {
        $media = Piece_joint::findOrFail($id);


        abort_unless(Storage::disk('local')->exists($media->url), 404);

        $content = Crypt::decryptString(Storage::disk('local')->get($media->url));



        // Anciens fichiers chiffrés avec Crypt::encrypt() (valeur sérialisée)
        if (preg_match('/^s:\d+:"/', $content)) {
            $content = unserialize($content, ['allowed_classes' => false]);
        }

        return response($content)
            ->header('Content-Type', $media->type_media)
            ->header('Content-Disposition', 'inline')
            ->header('Cache-Control', 'private, max-age=86400');
    }

    public function showOffer()
    {
        $annonces = Annonce::with(['piece_joints', 'user'])->get();

        return view('home.index', compact('annonces'));
    }
}
