<?php
namespace App\Http\Controllers;
use App\Models\{Equipment, Affectation, Utilisateur};
use Illuminate\Http\Request;

class EquipmentController extends Controller {
    public function index(Request $request) {
        $q = $request->input('search');
        $equipments = Equipment::with('affectations')->when($q, function($query) use ($q){
            $query->where('numero_serie', 'like', "%$q%")
                  ->orWhere('modele', 'like', "%$q%")
                  ->orWhere('designation', 'like', "%$q%")
                  ->orWhere('code_onee', 'like', "%$q%");
        })->latest()->paginate(15);
        return view('equipments.index', compact('equipments'));
    }

    public function create() {
        return view('equipments.create');
    }

    public function store(Request $request) {
        $data = $request->validate([
            'designation'=>'required',
            'marque'=>'nullable',
            'modele'=>'nullable',
            'code_onee'=>'nullable',
            'numero_serie'=>'nullable',
            'statut'=>'required',
            'remarque'=>'nullable',
            // Affectation fields:
            'nom_utilisateur'=>'nullable',
            'entite'=>'nullable',
            'localite'=>'nullable',
            'date_affectation'=>'nullable|date'
        ]);

        $equipment = Equipment::create([
            'designation' => $data['designation'],
            'marque' => $data['marque'],
            'modele' => $data['modele'],
            'code_onee' => $data['code_onee'],
            'numero_serie' => $data['numero_serie'],
            'statut' => $data['statut'],
            'remarque' => $data['remarque'],
        ]);

        if(!empty($data['nom_utilisateur']) || !empty($data['entite']) || !empty($data['localite'])) {
            Affectation::create([
                'equipment_id' => $equipment->id,
                'nom_utilisateur' => $data['nom_utilisateur'],
                'entite' => $data['entite'],
                'localite' => $data['localite'],
                'date_affectation' => $data['date_affectation'] ?? now(),
            ]);
        }

        return redirect()->route('equipments.index')->with('success', 'Matériel ajouté avec succès.');
    }

    public function edit($id) {
        $equipment = Equipment::with('affectations')->findOrFail($id);
        $currentAffectation = $equipment->affectations()->latest('date_affectation')->first();
        return view('equipments.edit', compact('equipment', 'currentAffectation'));
    }

    public function update(Request $request, $id) {
        $equipment = Equipment::findOrFail($id);
        $data = $request->validate([
            'designation'=>'required',
            'marque'=>'nullable',
            'modele'=>'nullable',
            'code_onee'=>'nullable',
            'numero_serie'=>'nullable',
            'statut'=>'required',
            'remarque'=>'nullable',
            // Affectation fields:
            'nom_utilisateur'=>'nullable',
            'entite'=>'nullable',
            'localite'=>'nullable',
            'date_affectation'=>'nullable|date'
        ]);

        $equipment->update([
            'designation' => $data['designation'],
            'marque' => $data['marque'],
            'modele' => $data['modele'],
            'code_onee' => $data['code_onee'],
            'numero_serie' => $data['numero_serie'],
            'statut' => $data['statut'],
            'remarque' => $data['remarque'],
        ]);

        if(!empty($data['nom_utilisateur']) || !empty($data['entite']) || !empty($data['localite'])) {
            $currentAffectation = $equipment->affectations()->latest('date_affectation')->first();
            if($currentAffectation) {
                $currentAffectation->update([
                    'nom_utilisateur' => $data['nom_utilisateur'],
                    'entite' => $data['entite'],
                    'localite' => $data['localite'],
                    'date_affectation' => $data['date_affectation'] ?? $currentAffectation->date_affectation,
                ]);
            } else {
                Affectation::create([
                    'equipment_id' => $equipment->id,
                    'nom_utilisateur' => $data['nom_utilisateur'],
                    'entite' => $data['entite'],
                    'localite' => $data['localite'],
                    'date_affectation' => $data['date_affectation'] ?? now(),
                ]);
            }
        }

        return redirect()->route('equipments.index')->with('success', 'Matériel mis à jour avec succès.');
    }

    public function destroy($id) {
        Equipment::findOrFail($id)->delete();
        return redirect()->route('equipments.index')->with('success', 'Matériel supprimé.');
    }

    public function importCsv(Request $request) {
        $request->validate([
            'csv_file' => 'required|mimes:csv,txt|max:2048'
        ]);

        $path = $request->file('csv_file')->getRealPath();
        
        // Read file contents
        $fileContent = file_get_contents($path);
        // Convert to UTF-8 assuming it could be from basic Excel (Windows-1252 or ISO-8859-1)
        if (!mb_check_encoding($fileContent, 'UTF-8')) {
            $fileContent = mb_convert_encoding($fileContent, 'UTF-8', 'ISO-8859-1');
        }

        // Split by lines
        $lines = preg_split('/\r\n|\r|\n/', trim($fileContent));
        
        // Detect separator
        $separator = ',';
        if (isset($lines[0]) && strpos($lines[0], ';') !== false) {
            $separator = ';';
        }

        $data = [];
        foreach ($lines as $line) {
            $data[] = str_getcsv($line, $separator);
        }
        
        if (count($data) < 2) {
            return back()->with('error', 'Le fichier CSV est vide ou mal formaté.');
        }

        $header = array_shift($data);
        // Clean bom if exists
        $header[0] = preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $header[0]);
        // Default standard mapping based on user assumption
        // 0: Type, 1: Marque, 2: Modele, 3: Code, 4: SN, 5: Utilisateur, 6: Unite, 7: Local, 8: Date, 9: Remarque
        
        $imported = 0;
        foreach ($data as $row) {
            if (empty($row[0]) && empty($row[3])) continue; // skip empty rows

            $equipment = Equipment::create([
                'designation' => $row[0] ?? null,
                'marque' => $row[1] ?? null,
                'modele' => $row[2] ?? null,
                'code_onee' => $row[3] ?? null,
                'numero_serie' => $row[4] ?? null,
                'statut' => 'En service',
                'remarque' => $row[9] ?? null,
            ]);

            // Mapping based on actual database insertion error received:
            // 0: Type, 1: Marque, 2: Modele, 3: Code, 4: SN, 5: Matricule, 6: Unite, 7: Local, 8: Utilisateur, 9: Remarque
            $matricule = $row[5] ?? null;
            $entite = $row[6] ?? null;
            $localite = $row[7] ?? null;
            $nom_utilisateur = $row[8] ?? null;
            $date = now(); // No explicit date in CSV

            if (!empty($nom_utilisateur) || !empty($entite) || !empty($localite)) {
                
                $user_id = null;
                if (!empty($nom_utilisateur)) {
                    $user = Utilisateur::firstOrCreate(
                        ['nom' => $nom_utilisateur],
                        ['prenom' => '', 'service' => $entite ?? '', 'telephone' => '', 'email' => '']
                    );
                    $user_id = $user->id;
                }

                Affectation::create([
                    'equipment_id' => $equipment->id,
                    'utilisateur_id' => $user_id,
                    'nom_utilisateur' => $nom_utilisateur,
                    'matricule' => $matricule,
                    'entite' => $entite,
                    'localite' => $localite,
                    'date_affectation' => $date,
                ]);
            }
            $imported++;
        }

        return redirect()->route('equipments.index')->with('success', "$imported équipements ont été importés avec succès depuis le fichier CSV !");
    }

    public function assign($id) {
        $equipment = Equipment::findOrFail($id);
        $utilisateurs = Utilisateur::all();
        return view('equipments.assign', compact('equipment', 'utilisateurs'));
    }

    public function storeAssign(Request $request, $id) {
        $request->validate(['utilisateur_id' => 'nullable', 'nom_utilisateur' => 'nullable', 'date_affectation' => 'required|date']);
        
        // Find user name if id is given
        $nomUtilisateur = $request->nom_utilisateur;
        if($request->utilisateur_id) {
            $user = Utilisateur::find($request->utilisateur_id);
            if($user) $nomUtilisateur = $user->nom . ' ' . $user->prenom;
        }

        Affectation::create([
            'equipment_id' => $id,
            'utilisateur_id' => $request->utilisateur_id,
            'nom_utilisateur' => $nomUtilisateur,
            'entite' => $request->entite,
            'localite' => $request->localite,
            'date_affectation' => $request->date_affectation,
            'remarque' => $request->remarque
        ]);
        return redirect()->route('equipments.index')->with('success', 'Matériel réaffecté avec succès.');
    }
}