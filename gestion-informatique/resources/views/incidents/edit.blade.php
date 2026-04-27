@extends('layouts.app')
@section('title', 'Gérer l\'incident')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-dark text-white py-3">
                    <h5 class="mb-0">Mise à jour de l'incident #{{ $incident->id }}</h5>
                </div>
                <div class="card-body p-4">
                    <div class="mb-4">
                        <label class="text-muted small uppercase fw-bold">Description du problème :</label>
                        <p class="border p-2 bg-light rounded">{{ $incident->description }}</p>
                    </div>

                    <form action="{{ route('incidents.update', $incident->id) }}" method="POST">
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
                            <label class="form-label fw-bold">Changer le statut</label>
                            <select name="statut" class="form-select form-select-lg">
                                <option value="ouvert" {{ $incident->statut == 'ouvert' ? 'selected' : '' }}>🔴 Ouvert (En attente)</option>
                                <option value="en_cours" {{ $incident->statut == 'en_cours' ? 'selected' : '' }}>🟡 En cours de réparation</option>
                                <option value="resolu" {{ $incident->statut == 'resolu' ? 'selected' : '' }}>🟢 Résolu / Fermé</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Note technique (Action menée)</label>
                            <textarea name="note_technique" class="form-control" rows="3" placeholder="Ex: Remplacement barrette RAM..."></textarea>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
                            <a href="{{ route('incidents.index') }}" class="btn btn-link text-muted">Annuler</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection