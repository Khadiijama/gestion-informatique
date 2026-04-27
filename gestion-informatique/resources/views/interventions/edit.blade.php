@extends('layouts.app')
@section('title', 'Modifier le statut de l\'intervention')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-dark text-white py-3">
                    <h5 class="mb-0">Mise à jour de l'intervention #{{ $intervention->id }}</h5>
                </div>
                <div class="card-body p-4">
                    <div class="mb-4">
                        <label class="text-muted small text-uppercase fw-bold">Travaux effectués :</label>
                        <p class="border p-3 bg-light rounded">{{ $intervention->description_intervention }}</p>
                    </div>

                    <form action="{{ route('interventions.update', $intervention->id) }}" method="POST">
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

                        <div class="mb-4">
                            <label class="form-label fw-bold">Changer le statut</label>
                            <select name="statut" class="form-select form-select-lg">
                                <option value="en_cours" {{ $intervention->statut == 'en_cours' ? 'selected' : '' }}>🟡 En cours</option>
                                <option value="terminee" {{ $intervention->statut == 'terminee' ? 'selected' : '' }}>🟢 Terminée</option>
                            </select>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">Enregistrer le statut</button>
                            <a href="{{ route('interventions.index') }}" class="btn btn-link text-muted">Annuler</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
