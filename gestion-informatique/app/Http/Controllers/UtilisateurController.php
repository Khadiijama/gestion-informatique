<?php
namespace App\Http\Controllers;
use App\Models\Utilisateur;
use Illuminate\Http\Request;

class UtilisateurController extends Controller {
    public function index(Request $request) {
        $search = $request->input('search');
        $utilisateurs = Utilisateur::when($search, function($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                  ->orWhere('prenom', 'like', "%{$search}%")
                  ->orWhere('service', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('telephone', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();
        return view('utilisateurs.index', compact('utilisateurs', 'search'));
    }
    public function create() { return view('utilisateurs.create'); }
    public function store(Request $request) {
        $data = $request->validate([
            'nom' => 'required', 'prenom' => 'required', 'service' => 'required',
            'telephone' => 'required', 'email' => 'required|email|unique:utilisateurs'
        ]);
        Utilisateur::create($data);
        return redirect()->route('utilisateurs.index')->with('success', 'Utilisateur ajouté.');
    }
    public function edit($id) {
        $utilisateur = Utilisateur::findOrFail($id);
        return view('utilisateurs.edit', compact('utilisateur'));
    }
    public function update(Request $request, $id) {
        $utilisateur = Utilisateur::findOrFail($id);
        $data = $request->validate([
            'nom' => 'required', 'prenom' => 'required', 'service' => 'required',
            'telephone' => 'required', 'email' => 'required|email|unique:utilisateurs,email,'.$id
        ]);
        $utilisateur->update($data);
        return redirect()->route('utilisateurs.index')->with('success', 'Utilisateur mis à jour.');
    }
    public function destroy($id) {
        Utilisateur::findOrFail($id)->delete();
        return redirect()->route('utilisateurs.index')->with('success', 'Utilisateur supprimé.');
    }
}