<?php

namespace App\Http\Controllers;

use App\Models\Incident;
use App\Models\Intervention;
use App\Models\Equipment;
use App\Models\Article;

class DashboardController extends Controller
{
    public function index()
    {
        $articles_epuises_list = Article::whereColumn('quantite_stock', '<=', 'seuil_minimum')->get();
        $interventions_en_cours_list = Intervention::where('statut', '!=', 'Terminé')->get();
        $incidents_en_cours_list = Incident::where('statut', '!=', 'Résolu')->get();

        $stats = [
            'incidents_en_cours'     => $incidents_en_cours_list->count(),
            'incidents_en_cours_list' => $incidents_en_cours_list,
            'interventions_en_cours' => $interventions_en_cours_list->count(),
            'interventions_en_cours_list' => $interventions_en_cours_list,
            'total_pc'               => Equipment::count(), 
            
            // On compare la quantité de stock au seuil minimum défini dans ta migration
            'articles_epuises'       => $articles_epuises_list->count(),
            'articles_epuises_list'  => $articles_epuises_list,
        ];

        $recent = [
            'incidents'     => Incident::latest()->take(5)->get(),
            'interventions' => Intervention::latest()->take(5)->get(),
            'articles'      => Article::latest()->take(5)->get(),
            'materiels'     => Equipment::latest()->take(5)->get(),
        ];

        return view('dashboard', compact('stats', 'recent'));
    }
}