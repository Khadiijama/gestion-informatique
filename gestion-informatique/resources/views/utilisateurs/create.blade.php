@extends('layouts.app')

@section('title', 'Nouvel Utilisateur')

@section('content')
<div class="container">
    <div class="card shadow-sm border-0 col-md-8 mx-auto">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold text-primary">Ajouter un Nouvel Agent</h5>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('utilisateurs.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Nom</label>
                        <input type="text" name="nom" class="form-control" placeholder="Nom de l'agent" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Prénom</label>
                        <input type="text" name="prenom" class="form-control" placeholder="Prénom" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Service / Direction</label>
                    <select name="service" class="form-select" required>
                        <option value="">-- Choisir un service --</option>
                        <option value="Informatique">Informatique</option>
                        <option value="Ressources Humaines">Ressources Humaines</option>
                        <option value="Exploitation">Exploitation</option>
                        <option value="Commercial">Commercial</option>
                        <option value="Finance">Finance</option>
                    </select>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="agent@onee.ma" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Téléphone (Interne/GMS)</label>
                        <input type="text" name="telephone" class="form-control" placeholder="Ex: 06..." required>
                    </div>
                </div>

                <div class="d-grid gap-2 mt-4">
                    <button type="submit" class="btn btn-primary">Enregistrer l'utilisateur</button>
                    <a href="{{ route('utilisateurs.index') }}" class="btn btn-light border">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection