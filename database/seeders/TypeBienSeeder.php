<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TypeBienSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('type_biens')->upsert(
            [
                [
                    'id' => (string) Str::uuid(),
                    'labelle' => 'Maison'
                ],
                [
                    'id' => (string) Str::uuid(),
                    'labelle' => 'Terrain'
                ],
                [
                    'id' => (string) Str::uuid(),
                    'labelle' => 'Boutique'
                ],
                [
                    'id' => (string) Str::uuid(),
                    'labelle' => 'Appartement'
                ],
                [
                    'id' => (string) Str::uuid(),
                    'labelle' => 'Bureau'
                ],
            ],
            'labelle',
        );
    }
}
