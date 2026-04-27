@extends('layouts.app')
@section('title', 'Modifier un équipement')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold text-dark mb-1">Modifier le Matériel</h4>
                <p class="text-muted mb-0" style="font-size: 0.85rem;">Mettez à jour les informations et l'affectation.</p>
            </div>
            <a href="{{ route('equipments.index') }}" class="btn btn-light rounded-pill px-4 shadow-sm border">
                <i class="fa-solid fa-arrow-left me-2"></i> Retour
            </a>
        </div>

        <form action="{{ route('equipments.update', $equipment->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <!-- INFORMATIONS MATERIEL -->
            @if ($errors->any())
                <div class="alert alert-danger mb-4">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div class="card border-0 shadow-sm mb-4 overflow-hidden">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
                    <h6 class="text-primary fw-bold text-uppercase" style="letter-spacing: 0.5px; font-size: 0.8rem;">
                        <i class="fa-solid fa-laptop me-2"></i> Informations du matériel
                    </h6>
                </div>
                <div class="card-body p-4">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-secondary" style="font-size: 0.85rem;">Type de Matériel <span class="text-danger">*</span></label>
                            <input type="text" name="designation" class="form-control bg-light border-0" value="{{ $equipment->designation }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-secondary" style="font-size: 0.85rem;">Code ONEE (Code jaune)</label>
                            <input type="text" name="code_onee" class="form-control bg-light border-0" value="{{ $equipment->code_onee }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-secondary" style="font-size: 0.85rem;">Marque</label>
                            <input type="text" name="marque" class="form-control bg-light border-0" value="{{ $equipment->marque }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-secondary" style="font-size: 0.85rem;">Modèle</label>
                            <input type="text" name="modele" class="form-control bg-light border-0" value="{{ $equipment->modele }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-secondary" style="font-size: 0.85rem;">N° de Série / SN</label>
                            <input type="text" name="numero_serie" class="form-control bg-light border-0" value="{{ $equipment->numero_serie }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-secondary" style="font-size: 0.85rem;">Statut <span class="text-danger">*</span></label>
                            <select name="statut" class="form-select bg-light border-0" required>
                                <option value="En service" {{ $equipment->statut == 'En service' ? 'selected' : '' }}>En service</option>
                                <option value="En stock" {{ $equipment->statut == 'En stock' ? 'selected' : '' }}>En stock</option>
                                <option value="En panne" {{ $equipment->statut == 'En panne' ? 'selected' : '' }}>En panne</option>
                            </select>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-semibold text-secondary" style="font-size: 0.85rem;">Remarques / Observations</label>
                            <input type="text" name="remarque" class="form-control bg-light border-0" value="{{ $equipment->remarque }}">
                        </div>
                    </div>
                </div>
            </div>

            <!-- AFFECTATION -->
            <div class="card border-0 shadow-sm mb-4 overflow-hidden">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4 d-flex justify-content-between align-items-center">
                    <h6 class="text-success fw-bold text-uppercase mb-0" style="letter-spacing: 0.5px; font-size: 0.8rem;">
                        <i class="fa-solid fa-user-tag me-2"></i> Affectation Actuelle
                    </h6>
                </div>
                <div class="card-body p-4">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-secondary" style="font-size: 0.85rem;">Utilisateur</label>
                            <input type="text" name="nom_utilisateur" class="form-control bg-light border-0" value="{{ $currentAffectation->nom_utilisateur ?? '' }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-secondary" style="font-size: 0.85rem;">Date</label>
                            <input type="date" name="date_affectation" class="form-control bg-light border-0" value="{{ $currentAffectation ? \Carbon\Carbon::parse($currentAffectation->date_affectation)->format('Y-m-d') : date('Y-m-d') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-secondary" style="font-size: 0.85rem;">UNITÉ</label>
                            <input type="text" name="entite" class="form-control bg-light border-0" value="{{ $currentAffectation->entite ?? '' }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-secondary" style="font-size: 0.85rem;">LOCAL / BÂTIMENT</label>
                            <input type="text" name="localite" class="form-control bg-light border-0" value="{{ $currentAffectation->localite ?? '' }}">
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-3 mb-5">
                <a href="{{ route('equipments.index') }}" class="btn btn-light rounded-pill px-4 fw-medium border">Annuler</a>
                <button type="submit" class="btn btn-primary rounded-pill px-5 fw-medium shadow-sm">
                    <i class="fa-solid fa-save me-2"></i> Mettre à jour
                </button>
            </div>
        </form>
    </div>
</div>
@endsection