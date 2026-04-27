@extends('layouts.app')
@section('title', 'Nouvelle Décharge')

@section('content')
<div class="container">
    <div class="card shadow-sm border-0 col-md-6 mx-auto">
        <div class="card-header bg-primary text-white py-3">
            <h5 class="mb-0"><i class="fa-solid fa-file-signature me-2"></i>Distribuer un article (Décharge)</h5>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('decharges.store') }}" method="POST">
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
                
                <!-- Display Error from Controller if Stock is insufficient -->
                @if (session('error'))
                    <div class="alert alert-danger mb-4">
                        {{ session('error') }}
                    </div>
                @endif

                <div class="mb-3">
                    <label class="form-label fw-bold">Article à distribuer</label>
                    <select name="article_id" class="form-select" required>
                        <option value="" selected disabled>Choisir un article en stock...</option>
                        @foreach($articles as $article)
                            <option value="{{ $article->id }}">{{ $article->designation }} (En stock: {{ $article->quantite_stock }})</option>
                        @endforeach
                    </select>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-bold">Quantité retirée du stock</label>
                    <input type="number" name="quantite" class="form-control" value="1" min="1" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-bold">Bénéficiaire (Utilisateur)</label>
                    <select name="utilisateur_id" class="form-select" required>
                        <option value="" selected disabled>Sélectionner un utilisateur...</option>
                        @foreach($utilisateurs as $user)
                            <option value="{{ $user->id }}">{{ $user->nom }} {{ $user->prenom }} - {{ $user->service }}</option>
                        @endforeach
                    </select>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-bold">Date de la décharge</label>
                    <input type="date" name="date_decharge" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>

                <div class="d-grid gap-2 mt-4">
                    <button type="submit" class="btn btn-primary">Valider la décharge</button>
                    <a href="{{ route('decharges.index') }}" class="btn btn-link text-muted">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
