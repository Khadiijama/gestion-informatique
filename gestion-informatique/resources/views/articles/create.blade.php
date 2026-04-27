@extends('layouts.app')
@section('title', 'Nouvel Article Stock')

@section('content')
<div class="container">
    <div class="card shadow-sm border-0 col-md-8 mx-auto">
        <div class="card-header bg-dark text-white py-3">
            <h5 class="mb-0"><i class="fa-solid fa-cart-plus me-2"></i>Ajouter une fourniture</h5>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('articles.store') }}" method="POST">
                @csrf
                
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
                    <input type="text" name="designation" class="form-control" placeholder="Ex: Souris USB, Toner HP 80A..." value="{{ old('designation') }}" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Catégorie</label>
                        <input type="text" name="categorie" class="form-control" placeholder="Ex: Périphérique, Consommable..." value="{{ old('categorie') }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Référence</label>
                        <input type="text" name="reference" class="form-control" placeholder="Référence article" value="{{ old('reference') }}">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Fournisseur</label>
                        <input type="text" name="fournisseur" class="form-control" placeholder="Nom du fournisseur" value="{{ old('fournisseur') }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold"><i class="fa-solid fa-coins me-1 text-warning"></i>Prix Unitaire (DH)</label>
                        <input type="number" name="prix_unitaire" class="form-control" step="0.01" min="0" placeholder="0.00" value="{{ old('prix_unitaire', 0) }}" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Quantité initiale</label>
                        <input type="number" name="quantite_stock" class="form-control" value="{{ old('quantite_stock', 0) }}" min="0" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Seuil d'alerte</label>
                        <input type="number" name="seuil_minimum" class="form-control" value="{{ old('seuil_minimum', 5) }}" min="0" required>
                    </div>
                </div>

                <div class="d-grid gap-2 mt-4">
                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk me-2"></i>Enregistrer dans le stock</button>
                    <a href="{{ route('articles.index') }}" class="btn btn-link text-muted">Retour</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection