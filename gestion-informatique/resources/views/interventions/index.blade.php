@extends('layouts.app')
@section('title', 'Historique des Interventions')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-body p-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4 gap-3">
            <div>
                <h5 class="fw-bold text-dark mb-1"><i class="fa-solid fa-wrench me-2"></i>Interventions Techniques</h5>
                <p class="text-muted mb-0" style="font-size: 0.85rem;">Historique des interventions de maintenance.</p>
            </div>
            <a href="{{ route('interventions.create') }}" class="btn btn-success rounded-pill px-4 shadow-sm">
                <i class="fa-solid fa-plus me-2"></i>Nouvelle Intervention
            </a>
        </div>

        <!-- Barre de recherche -->
        <form method="GET" action="{{ route('interventions.index') }}" class="mb-4">
            <div class="input-group shadow-sm">
                <span class="input-group-text bg-white border-end-0">
                    <i class="fa-solid fa-search text-muted"></i>
                </span>
                <input type="text" name="search" class="form-control border-start-0 border-end-0 ps-0"
                       placeholder="Rechercher par matériel, prestataire, description, statut..."
                       value="{{ $search ?? '' }}">
                @if(!empty($search))
                    <a href="{{ route('interventions.index') }}" class="btn btn-outline-secondary border-start-0" title="Effacer">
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
        
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="interventionsTable">
                <thead style="background: #f8fafc;">
                    <tr>
                        <th>Date</th>
                        <th>Matériel</th>
                        <th>Prestataire</th>
                        <th>Description des travaux</th>
                        <th class="text-center">Statut</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($interventions as $int)
                    <tr>
                        <td class="fw-bold">{{ \Carbon\Carbon::parse($int->date_intervention)->format('d/m/Y') }}</td>
                        <td>
                            <span class="d-block fw-bold">{{ $int->equipment->designation }}</span>
                            <small class="text-primary">{{ $int->equipment->code_onee }}</small>
                        </td>
                        <td><i class="fa-solid fa-user-gear me-1"></i> {{ $int->prestataire }}</td>
                        <td>{{ Str::limit($int->description_intervention, 50) }}</td>
                        <td class="text-center">
                            @if($int->statut == 'en_cours')
                                <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 rounded-pill px-3 py-2"><i class="fa-solid fa-spinner fa-spin me-1"></i> En cours</span>
                            @else
                                <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-3 py-2"><i class="fa-solid fa-check-double me-1"></i> Terminée</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('interventions.edit', $int->id) }}" class="btn btn-sm btn-light text-primary border rounded-pill px-3">
                                <i class="fa-solid fa-pen me-1"></i> Gérer
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <div class="fs-1 text-light mb-3"><i class="fa-solid fa-screwdriver-wrench"></i></div>
                            Aucune intervention enregistrée.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($interventions->hasPages())
        <div class="mt-3">
            {{ $interventions->links() }}
        </div>
        @endif
    </div>
</div>

@endsection
