@extends('layouts.app')
@section('title', 'Ajouter un équipement')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold text-dark mb-1">Nouveau Matériel</h4>
                <p class="text-muted mb-0" style="font-size: 0.85rem;">Enregistrez un équipement et son affectation éventuelle.</p>
            </div>
            <a href="{{ route('equipments.index') }}" class="btn btn-light rounded-pill px-4 shadow-sm border">
                <i class="fa-solid fa-arrow-left me-2"></i> Retour
            </a>
        </div>

        <form action="{{ route('equipments.store') }}" method="POST">
            @csrf
            
            <!-- INFORMATIONS MATERIEL -->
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
                            <input type="text" name="designation" class="form-control bg-light border-0" placeholder="Ex: Unité Centrale, Imprimante..." required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-secondary" style="font-size: 0.85rem;">Code ONEE (Code jaune)</label>
                            <input type="text" name="code_onee" class="form-control bg-light border-0" placeholder="Ex: UC132417">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-secondary" style="font-size: 0.85rem;">Marque</label>
                            <input type="text" name="marque" class="form-control bg-light border-0" placeholder="Ex: HP">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-secondary" style="font-size: 0.85rem;">Modèle</label>
                            <input type="text" name="modele" class="form-control bg-light border-0" placeholder="Ex: Prodesk 600">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-secondary" style="font-size: 0.85rem;">N° de Série / SN</label>
                            <input type="text" name="numero_serie" class="form-control bg-light border-0" placeholder="Ex: TRF329...">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-secondary" style="font-size: 0.85rem;">Statut <span class="text-danger">*</span></label>
                            <select name="statut" class="form-select bg-light border-0" required>
                                <option value="En service" selected>En service</option>
                                <option value="En stock">En stock</option>
                                <option value="En panne">En panne</option>
                            </select>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-semibold text-secondary" style="font-size: 0.85rem;">Remarques / Observations</label>
                            <input type="text" name="remarque" class="form-control bg-light border-0" placeholder="Remarque éventuelle...">
                        </div>
                    </div>
                </div>
            </div>

            <!-- AFFECTATION -->
            <div class="card border-0 shadow-sm mb-4 overflow-hidden">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4 d-flex justify-content-between align-items-center">
                    <h6 class="text-success fw-bold text-uppercase mb-0" style="letter-spacing: 0.5px; font-size: 0.8rem;">
                        <i class="fa-solid fa-user-tag me-2"></i> Affectation (Optionnel)
                    </h6>
                    <span class="badge bg-light text-muted fw-normal">Remplir si déjà assigné</span>
                </div>
                <div class="card-body p-4">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-secondary" style="font-size: 0.85rem;">Utilisateur</label>
                            <input type="text" name="nom_utilisateur" class="form-control bg-light border-0" placeholder="Nom de l'utilisateur">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-secondary" style="font-size: 0.85rem;">Date</label>
                            <input type="date" name="date_affectation" class="form-control bg-light border-0" value="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-secondary" style="font-size: 0.85rem;">UNITÉ</label>
                            <input type="text" name="entite" class="form-control bg-light border-0" placeholder="Ex: SP9/4">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-secondary" style="font-size: 0.85rem;">LOCAL / BÂTIMENT</label>
                            <input type="text" name="localite" class="form-control bg-light border-0" placeholder="Ex: SETTAT / Bureau 12">
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-3 mb-5">
                <a href="{{ route('equipments.index') }}" class="btn btn-light rounded-pill px-4 fw-medium border">Annuler</a>
                <button type="submit" class="btn btn-primary rounded-pill px-5 fw-medium shadow-sm">
                    <i class="fa-solid fa-save me-2"></i> Enregistrer
                </button>
            </div>
        </form>
    </div>
</div>
@endsection