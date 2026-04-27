<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Equipment;
use App\Models\Affectation;

class EquipmentSeeder extends Seeder
{
    public function run()
    {
        // Création d'un PC
        $pc = Equipment::create([
            'designation' => 'Pc de Bureau',
            'marque' => 'HP',
            'modele' => 'ELITE 8300',
            'code_onee' => 'UC132417',
            'numero_serie' => 'TRF32903QM',
            'statut' => 'En service',
        ]);

        // On lui crée une affectation directe
        Affectation::create([
            'equipment_id' => $pc->id,
            'nom_utilisateur' => 'ABDELAZIZ NOUGAL',
            'matricule' => '11435',
            'entite' => 'SP9/4',
            'localite' => 'SETTAT',
            'date_affectation' => now(),
        ]);

        // Création d'une imprimante en panne
        Equipment::create([
            'designation' => 'IMPRIMANTE',
            'marque' => 'SAMSUNG',
            'modele' => 'SL-M4020ND',
            'code_onee' => 'IL140155',
            'statut' => 'En panne',
        ]);
        
        // Ajoute quelques articles en stock
        \App\Models\Article::create([
            'designation' => 'Souris Optique',
            'quantite_stock' => 2,
            'seuil_minimum' => 5
        ]);
    }
}