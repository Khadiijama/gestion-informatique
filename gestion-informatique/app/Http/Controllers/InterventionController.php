<?php
namespace App\Http\Controllers;
use App\Models\{Intervention, Equipment};
use Illuminate\Http\Request;

class InterventionController extends Controller {
    public function index(Request $request) {
        $search = $request->input('search');
        $interventions = Intervention::with('equipment')
            ->when($search, function($q) use ($search) {
                $q->where('prestataire', 'like', "%{$search}%")
                  ->orWhere('description_intervention', 'like', "%{$search}%")
                  ->orWhere('statut', 'like', "%{$search}%")
                  ->orWhere('titre', 'like', "%{$search}%")
                  ->orWhereHas('equipment', function($eq) use ($search) {
                      $eq->where('code_onee', 'like', "%{$search}%")
                         ->orWhere('designation', 'like', "%{$search}%");
                  });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();
        return view('interventions.index', compact('interventions', 'search'));
    }
    public function create() {
        $equipments = Equipment::all();
        return view('interventions.create', compact('equipments'));
    }
    public function store(Request $request) {
        $data = $request->validate([
            'prestataire'=>'required',
            'equipment_id'=>'required',
            'date_intervention'=>'required|date',
            'description_intervention'=>'required|string'
        ]);
        
        Intervention::create([
            'titre' => 'Intervention - ' . $data['date_intervention'],
            'description_intervention' => $data['description_intervention'],
            'prestataire' => $data['prestataire'],
            'statut' => 'en_cours',
            'equipment_id' => $data['equipment_id'],
            'date_intervention' => $data['date_intervention'],
        ]);
        return redirect()->route('interventions.index')->with('success', 'Intervention enregistrée.');
    }
    public function edit($id) {
        $intervention = Intervention::findOrFail($id);
        $equipments = Equipment::all();
        return view('interventions.edit', compact('intervention', 'equipments'));
    }
    public function update(Request $request, $id) {
        $intervention = Intervention::findOrFail($id);
        $data = $request->validate([
            'statut' => 'required|in:en_cours,terminee'
        ]);
        $intervention->update(['statut' => $data['statut']]);
        return redirect()->route('interventions.index')->with('success', 'Intervention mise à jour.');
    }
    public function destroy($id) {
        Intervention::findOrFail($id)->delete();
        return redirect()->route('interventions.index')->with('success', 'Intervention supprimée.');
    }
}