<?php
namespace App\Http\Controllers;
use App\Models\{Decharge, Article, Utilisateur};
use Illuminate\Http\Request;

class DechargeController extends Controller {
    public function index() {
        $decharges = Decharge::with(['article', 'utilisateur'])->latest()->paginate(10);
        return view('decharges.index', compact('decharges'));
    }
    public function create() {
        $articles = Article::where('quantite_stock', '>', 0)->get();
        $utilisateurs = Utilisateur::all();
        return view('decharges.create', compact('articles', 'utilisateurs'));
    }
    public function store(Request $request) {
        $request->validate(['article_id'=>'required','utilisateur_id'=>'required','quantite'=>'required|integer','date_decharge'=>'required|date']);
        $article = Article::findOrFail($request->article_id);
        if($article->quantite_stock < $request->quantite) return back()->with('error', 'Stock insuffisant');
        
        $user = Utilisateur::findOrFail($request->utilisateur_id);
        
        Decharge::create([
            'article_id' => $request->article_id,
            'quantite'   => $request->quantite,
            'beneficiaire'=> $user->nom . ' ' . $user->prenom . ' (' . $user->service . ')',
            'date_decharge'=> $request->date_decharge
        ]);
        
        $article->decrement('quantite_stock', $request->quantite);
        return redirect()->route('decharges.index')->with('success', 'Décharge effectuée.');
    }
    public function destroy($id) {
        $decharge = Decharge::findOrFail($id);
        // On rend la quantité au stock avant de supprimer la décharge
        Article::where('id', $decharge->article_id)->increment('quantite_stock', $decharge->quantite);
        $decharge->delete();
        return redirect()->route('decharges.index')->with('success', 'Décharge annulée.');
    }
}