@extends('layouts.app')
@section('title', 'Nouvelle Intervention')

@section('content')
<div class="container">
    <div class="card shadow-sm border-0 col-md-8 mx-auto">
        <div class="card-header bg-success text-white py-3">
            <h5 class="mb-0"><i class="fa-solid fa-screwdriver-wrench me-2"></i>Rapport d'intervention</h5>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('interventions.store') }}" method="POST">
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
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Prestataire / Technicien</label>
                        <input type="text" name="prestataire" class="form-control" placeholder="Ex: Service Maintenance ou Société X" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Date de l'intervention</label>
                        <input type="date" name="date_intervention" value="{{ date('Y-m-d') }}" class="form-control" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold">Matériel réparé</label>
                        <select name="equipment_id" class="form-select" required>
                            <option value="" selected disabled>-- Veuillez choisir un matériel --</option>
                            @foreach($equipments as $e)
                                <option value="{{ $e->id }}">{{ $e->designation }} - {{ $e->code_onee ?? 'N/A' }} ({{ $e->statut }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold">Travaux effectués</label>
                        <textarea name="description_intervention" class="form-control" rows="3" placeholder="Qu'est-ce qui a été fait ?"></textarea>
                    </div>
                </div>
                <div class="mt-4 d-flex justify-content-between">
                    <a href="{{ route('interventions.index') }}" class="btn btn-light border">Retour</a>
                    <button type="submit" class="btn btn-success px-5">Valider l'intervention</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection