<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FonctionTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('fonctions')->insert(['libelle' => 'Médecin']);
        DB::table('fonctions')->insert(['libelle' => 'Infirmier']);
        DB::table('fonctions')->insert(['libelle' => 'Agent Réception']);
        DB::table('fonctions')->insert(['libelle' => 'Analyseur de laboratoire']);
    }
}
