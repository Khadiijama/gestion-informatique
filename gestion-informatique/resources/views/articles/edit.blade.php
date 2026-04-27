@extends('layouts.app')
@section('title', 'Modifier Article')

@section('content')
<div class="container">
    <div class="card shadow-sm border-0 col-md-8 mx-auto">
        <div class="card-header bg-primary text-white py-3">
            <h5 class="mb-0"><i class="fa-solid fa-pen-to-square me-2"></i>Modifier : {{ $article->designation }}</h5>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('articles.update', $article->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                @if ($errors->any())
                    <div class="alert alert-danger mb-4">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="mb-3">
                    <label class="form-label fw-bold">Désignation de l'article</label>
                    <input type="text" name="designation" class="form-control" value="{{ old('designation', $article->designation) }}" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Catégorie</label>
                        <input type="text" name="categorie" class="form-control" value="{{ old('categorie', $article->categorie) }}" placeholder="Ex: Périphérique, Consommable...">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Référence</label>
                        <input type="text" name="reference" class="form-control" value="{{ old('reference', $article->reference) }}" placeholder="Référence article">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Fournisseur</label>
                        <input type="text" name="fournisseur" class="form-control" value="{{ old('fournisseur', $article->fournisseur) }}" placeholder="Nom du fournisseur">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold"><i class="fa-solid fa-coins me-1 text-warning"></i>Prix Unitaire (DH)</label>
                        <input type="number" name="prix_unitaire" class="form-control" step="0.01" min="0" value="{{ old('prix_unitaire', $article->prix_unitaire) }}" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Quantité actuelle en stock</label>
                        <input type="number" name="quantite_stock" class="form-control form-control-lg text-center fw-bold" value="{{ old('quantite_stock', $article->quantite_stock) }}" min="0" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Seuil d'alerte minimum</label>
                        <input type="number" name="seuil_minimum" class="form-control" value="{{ old('seuil_minimum', $article->seuil_minimum) }}" min="0" required>
                        <div class="form-text">Une alerte s'affichera si le stock descend sous ce chiffre.</div>
                    </div>
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('articles.index') }}" class="btn btn-outline-secondary"><i class="fa-solid fa-arrow-left me-2"></i>Retour</a>
                    <button type="submit" class="btn btn-success px-4"><i class="fa-solid fa-floppy-disk me-2"></i>Mettre à jour</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection