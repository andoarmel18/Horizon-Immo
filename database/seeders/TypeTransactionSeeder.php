<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TypeTransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('type_transactions')->upsert(
            [
                [

                    'id' => (string) Str::uuid(),
                    'libelle' => 'Vente'
                ],
                [
                    'id' => (string) Str::uuid(),
                    'libelle' => 'Location'
                ]
            ],
            'libelle'
        );
    }
}
