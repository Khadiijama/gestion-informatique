@extends('layouts.app')
@section('content')
<div class="container">
    <div class="card shadow-sm border-0 col-md-6 mx-auto">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Affectation du matériel : {{ $equipment->marque }} {{ $equipment->modele }}</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('equipments.storeAssign', $equipment->id) }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-bold">Sélectionner l'Utilisateur *</label>
                    <select name="utilisateur_id" class="form-select" required>
                        <option value="">-- Choisir un agent --</option>
                        @foreach($utilisateurs as $user)
                            <option value="{{ $user->id }}">{{ $user->nom }} {{ $user->prenom }} ({{ $user->service }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Date d'affectation *</label>
                    <input type="date" name="date_affectation" value="{{ date('Y-m-d') }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Remarque / Note</label>
                    <textarea name="remarque" class="form-control" rows="3" placeholder="Ex: Bureau 202, avec chargeur..."></textarea>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-success">Valider l'affectation</button>
                    <a href="{{ route('equipments.index') }}" class="btn btn-light border">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection