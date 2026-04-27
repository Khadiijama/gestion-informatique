@extends('layouts.app')
@section('content')
<div class="container">
    <div class="card shadow-sm border-0 col-md-8 mx-auto">
        <div class="card-header bg-danger text-white py-3">
            <h5 class="mb-0">Déclarer un Incident</h5>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('incidents.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-bold">Titre du problème</label>
                    <input type="text" name="titre" class="form-control" placeholder="Ex: Problème d'impression" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Utilisateur concerné</label>
                        <select name="utilisateur_id" class="form-select" required>
                            @foreach($utilisateurs as $user)
                                <option value="{{ $user->id }}">{{ $user->nom }} {{ $user->prenom }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Matériel impacté</label>
                        <select name="equipement_id" class="form-select" required>
                            @foreach($equipments as $e)
                                <option value="{{ $e->id }}">{{ $e->designation }} ({{ $e->numero_serie }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Priorité</label>
                        <select name="priorite" class="form-select">
                            <option value="Basse">Basse</option>
                            <option value="Moyenne" selected>Moyenne</option>
                            <option value="Haute">Haute</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Date du signalement</label>
                        <input type="date" name="date_declaration" value="{{ date('Y-m-d') }}" class="form-control" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Description des symptômes</label>
                    <textarea name="description" class="form-control" rows="3"></textarea>
                </div>

                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label class="form-label fw-bold">Statut de l'incident</label>
                        <select name="statut" class="form-select">
                            <option value="ouvert" selected>🔴 Ouvert (Nouveau)</option>
                            <option value="en_cours">🟡 En cours</option>
                            <option value="resolu">🟢 Résolu</option>
                        </select>
                    </div>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-danger">Enregistrer l'incident</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection