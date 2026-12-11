<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TypePrixSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('type_prixs')->upsert(
            [
                [
                    'id' => (string) Str::uuid(),
                    'code' => 'total',
                    'libelle' => 'Prix total',
                    'suffixe' => 'mga',
                    'base_calcul' => 'AUCUNE',

                ],
                [
                    'id' => (string) Str::uuid(),
                    'code' => 'par_m2',
                    'libelle' => 'Prix par m2',
                    'suffixe' => '/mga/m²',
                    'base_calcul' => 'SURFACE',

                ],
                [
                    'id' => (string) Str::uuid(),
                    'code' => 'par_chambre',
                    'libelle' => 'Prix par chambre',
                    'suffixe' => 'mga/chambre',
                    'base_calcul' => 'NB_CHAMBRES',

                ],
                [
                    'id' => (string) Str::uuid(),
                    'code' => 'par_unite',
                    'libelle' => 'Prix par unite',
                    'suffixe' => '/mga/unité',
                    'base_calcul' => 'QUANTITE',

                ],
                [
                    'id' => (string) Str::uuid(),
                    'code' => 'par_morceau',
                    'libelle' => 'Prix par morceau',
                    'suffixe' => '/mga/morceau',
                    'base_calcul' => 'QUANTITE',
                ],
            ],
            ['code'],
            ['id','libelle', 'suffixe', 'base_calcul']
        );
    }
}
