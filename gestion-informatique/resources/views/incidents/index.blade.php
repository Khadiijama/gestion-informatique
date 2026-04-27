@extends('layouts.app')
@section('title', 'Suivi des Incidents')

@section('content')
<!-- Header & Controls -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h4 class="fw-bold text-dark mb-1">Liste des Incidents</h4>
        <p class="text-muted mb-0" style="font-size: 0.85rem;">Suivez et gérez les pannes et dysfonctionnements du parc.</p>
    </div>
    
    <div class="d-flex gap-2">
        <a href="{{ route('incidents.create') }}" class="btn btn-danger rounded-pill px-4 shadow-sm d-flex align-items-center" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);">
            <i class="fa-solid fa-triangle-exclamation me-2"></i> Déclarer un incident
        </a>
    </div>
</div>

<!-- Barre de recherche -->
<form method="GET" action="{{ route('incidents.index') }}" class="mb-4">
    <div class="input-group shadow-sm">
        <span class="input-group-text bg-white border-end-0">
            <i class="fa-solid fa-search text-muted"></i>
        </span>
        <input type="text" name="search" class="form-control border-start-0 border-end-0 ps-0"
               placeholder="Rechercher par titre, demandeur, équipement, statut..."
               value="{{ $search ?? '' }}">
        @if(!empty($search))
            <a href="{{ route('incidents.index') }}" class="btn btn-outline-secondary border-start-0" title="Effacer">
                <i class="fa-solid fa-xmark"></i>
            </a>
        @endif
        <button type="submit" class="btn btn-primary px-4">
            <i class="fa-solid fa-magnifying-glass me-1"></i> Rechercher
        </button>
    </div>
</form>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fa-solid fa-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card border-0 shadow-sm overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" id="incidentsTable">
            <thead style="background: #f8fafc;">
                <tr>
                    <th class="ps-4">Description de l'incident</th>
                    <th>Demandeur</th>
                    <th>Équipement</th>
                    <th class="text-center">Statut</th>
                    <th class="text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($incidents as $i)
                <tr>
                    <td class="ps-4">
                        <div class="d-flex align-items-center">
                            <div class="rounded-circle d-flex align-items-center justify-content-center bg-danger bg-opacity-10 me-3" style="width: 44px; height: 44px;">
                                <i class="fa-solid fa-bug text-danger"></i>
                            </div>
                            <div>
                                <div class="fw-bold text-dark">{{ $i->titre }}</div>
                                <div class="text-muted" style="font-size: 0.8rem;">Date: {{ $i->created_at->format('d/m/Y') }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex align-items-center text-dark fw-medium">
                            <i class="fa-solid fa-user-tie text-secondary me-2"></i> {{ $i->demandeur }}
                        </div>
                    </td>
                    <td>
                        @if($i->equipment)
                            <span class="badge border bg-white text-secondary font-monospace px-2 py-1"><i class="fa-solid fa-laptop text-muted me-1"></i>{{ $i->equipment->code_onee ?? 'N/A' }}</span>
                        @else
                            <span class="text-muted fst-italic">Non précisé</span>
                        @endif
                    </td>
                    <td class="text-center">
                        @if($i->statut == 'ouvert')
                            <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 rounded-pill px-3 py-2"><i class="fa-solid fa-fire me-1"></i> Ouvert</span>
                        @elseif($i->statut == 'en_cours')
                            <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 rounded-pill px-3 py-2"><i class="fa-solid fa-spinner fa-spin me-1"></i> En cours</span>
                        @else
                            <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-3 py-2"><i class="fa-solid fa-check-double me-1"></i> Résolu</span>
                        @endif
                    </td>
                    <td class="text-end pe-4">
                        <a href="{{ route('incidents.edit', $i->id) }}" class="btn btn-sm btn-light text-primary rounded-pill px-3 fw-medium border shadow-sm">
                            <i class="fa-solid fa-wrench me-1"></i> Gérer
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-5 text-muted">
                        <div class="fs-1 text-light mb-3"><i class="fa-regular fa-face-smile"></i></div>
                        Aucun incident actif. Le parc se porte bien !
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($incidents->hasPages())
<div class="mt-3">
    {{ $incidents->links() }}
</div>
@endif

@endsection
