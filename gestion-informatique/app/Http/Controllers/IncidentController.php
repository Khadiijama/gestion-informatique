<?php
namespace App\Http\Controllers;
use App\Models\{Incident, Utilisateur, Equipment};
use Illuminate\Http\Request;

class IncidentController extends Controller {
    public function index(Request $request) {
        $search = $request->input('search');
        $incidents = Incident::with(['equipment'])
            ->when($search, function($q) use ($search) {
                $q->where('titre', 'like', "%{$search}%")
                  ->orWhere('demandeur', 'like', "%{$search}%")
                  ->orWhere('statut', 'like', "%{$search}%")
                  ->orWhereHas('equipment', function($eq) use ($search) {
                      $eq->where('code_onee', 'like', "%{$search}%")
                         ->orWhere('designation', 'like', "%{$search}%");
                  });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();
        return view('incidents.index', compact('incidents', 'search'));
    }
    public function create() {
        $utilisateurs = Utilisateur::all();
        $equipments = Equipment::all();
        return view('incidents.create', compact('utilisateurs', 'equipments'));
    }
    public function store(Request $request) {
        $data = $request->validate([
            'titre'=>'required','description'=>'required','statut'=>'nullable',
            'priorite'=>'required','utilisateur_id'=>'required','equipement_id'=>'required'
        ]);
        
        $user = Utilisateur::find($data['utilisateur_id']);

        Incident::create([
            'titre' => $data['titre'],
            'description' => $data['description'],
            'statut' => $data['statut'] ?? 'ouvert',
            'priorite' => strtolower($data['priorite']),
            'demandeur' => $user->nom ?? $data['utilisateur_id'],
            'entite_demandeur' => $user->service ?? null,
            'equipment_id' => $data['equipement_id']
        ]);
        return redirect()->route('incidents.index')->with('success', 'Incident enregistré.');
    }
    public function edit($id) {
        $incident = Incident::findOrFail($id);
        $utilisateurs = Utilisateur::all();
        $equipments = Equipment::all();
        return view('incidents.edit', compact('incident', 'utilisateurs', 'equipments'));
    }
    public function update(Request $request, $id) {
        $incident = Incident::findOrFail($id);
        $data = $request->validate([
            'statut'=>'required',
            'note_technique'=>'nullable|string'
        ]);

        $description = $incident->description;
        if (!empty($data['note_technique'])) {
            $description .= "\n\nNote Technique: " . $data['note_technique'];
        }

        $incident->update([
            'statut' => $data['statut'],
            'description' => $description,
            'date_resolution' => $data['statut'] == 'resolu' ? now() : null
        ]);
        return redirect()->route('incidents.index')->with('success', 'Incident mis à jour.');
    }
    public function destroy($id) {
        Incident::findOrFail($id)->delete();
        return redirect()->route('incidents.index')->with('success', 'Incident supprimé.');
    }
}