<?php
namespace App\Http\Controllers;
use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller {
    public function index(Request $request) {
        $search = $request->input('search');
        $articles = Article::when($search, function($q) use ($search) {
                $q->where('designation', 'like', "%{$search}%")
                  ->orWhere('categorie', 'like', "%{$search}%")
                  ->orWhere('fournisseur', 'like', "%{$search}%")
                  ->orWhere('reference', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();
        return view('articles.index', compact('articles', 'search'));
    }
    public function create() { return view('articles.create'); }
    public function store(Request $request) {
        $data = $request->validate([
            'designation'=>'required',
            'quantite_stock'=>'required|integer',
            'seuil_minimum'=>'required|integer',
            'prix_unitaire'=>'required|numeric|min:0',
            'reference'=>'nullable',
            'categorie'=>'nullable',
            'fournisseur'=>'nullable'
        ]);
        Article::create($data);
        return redirect()->route('articles.index')->with('success', 'Article créé.');
    }
    public function edit($id) {
        $article = Article::findOrFail($id);
        return view('articles.edit', compact('article'));
    }
    public function update(Request $request, $id) {
        $article = Article::findOrFail($id);
        $data = $request->validate([
            'designation'=>'required',
            'quantite_stock'=>'required|integer',
            'seuil_minimum'=>'required|integer',
            'prix_unitaire'=>'required|numeric|min:0',
            'reference'=>'nullable',
            'categorie'=>'nullable',
            'fournisseur'=>'nullable'
        ]);
        $article->update($data);
        return redirect()->route('articles.index')->with('success', 'Article mis à jour.');
    }
    public function destroy($id) {
        Article::findOrFail($id)->delete();
        return redirect()->route('articles.index')->with('success', 'Article supprimé.');
    }
}