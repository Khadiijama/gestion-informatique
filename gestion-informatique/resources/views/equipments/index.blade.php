@extends('layouts.app')
@section('title', 'Gestion du Parc Matériel')

@section('content')
<!-- Header & Controls -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h4 class="fw-bold text-dark mb-1">Liste des Équipements</h4>
        <p class="text-muted mb-0" style="font-size: 0.85rem;">Gérez et visualisez l'ensemble du parc informatique.</p>
    </div>
    
    <div class="d-flex gap-2">

        
        <a href="{{ route('equipments.create') }}" class="btn btn-primary rounded-pill px-4 shadow-sm d-flex align-items-center">
            <i class="fa-solid fa-plus me-2"></i> Nouveau
        </a>
        
        <!-- <button type="button" class="btn btn-outline-success rounded-pill px-4 shadow-sm d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#importModal">
            <i class="fa-solid fa-file-csv me-2"></i> Importer CSV
        </button> -->
    </div>
</div>

<!-- Modal Import CSV -->
<!-- <div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow" style="border-radius: 12px;">
      <div class="modal-header bg-light border-bottom-0">
        <h5 class="modal-title fw-bold text-dark" id="importModalLabel"><i class="fa-solid fa-file-import text-success me-2"></i>Importer depuis Excel/CSV</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="{{ route('equipments.import') }}" method="POST" enctype="multipart/form-data">
          @csrf
          <div class="modal-body p-4 text-center">
              <i class="fa-solid fa-cloud-arrow-up text-muted mb-3" style="font-size: 3rem;"></i>
              <p class="text-muted mb-4" style="font-size: 0.9rem;">Sélectionnez votre fichier .csv exporté depuis Excel. Il doit contenir une ligne d'entêtes. L'ordre classique est attendu : Type, Marque, Modèle, Code, N° Série, Utilisateur, Unité, Local, Date, Remarque.</p>
              <input class="form-control mb-3" type="file" id="csv_file" name="csv_file" accept=".csv" required>
          </div>
          <div class="modal-footer border-top-0 d-flex justify-content-center pb-4">
            <button type="button" class="btn btn-light rounded-pill px-4 border" data-bs-dismiss="modal">Annuler</button>
            <button type="submit" class="btn btn-success rounded-pill px-5 shadow-sm">Lancer l'importation</button>
          </div>
      </form>
    </div>
  </div>
</div> -->

<!-- Main Card for List -->
<form method="GET" action="{{ route('equipments.index') }}" class="mb-4">
    <div class="input-group shadow-sm">
        <span class="input-group-text bg-white border-end-0">
            <i class="fa-solid fa-search text-muted"></i>
        </span>
        <input type="text" name="search" class="form-control border-start-0 border-end-0 ps-0"
               placeholder="Rechercher par code ONEE, désignation, marque, utilisateur, statut..."
               value="{{ $search ?? '' }}">
        @if(!empty($search))
            <a href="{{ route('equipments.index') }}" class="btn btn-outline-secondary border-start-0" title="Effacer">
                <i class="fa-solid fa-xmark"></i>
            </a>
        @endif
        <button type="submit" class="btn btn-primary px-4">
            <i class="fa-solid fa-magnifying-glass me-1"></i> Rechercher
        </button>
    </div>
</form>

<div class="card border-0 shadow-sm overflow-hidden">
    <div class="table-responsive">
        <style>
            .table th { font-size: 0.70rem; white-space: nowrap; }
            .table td { font-size: 0.85rem; vertical-align: middle; }
        </style>
        <table class="table table-hover align-middle mb-0">
            <thead style="background: #f8fafc;">
                <tr>
                    <th class="ps-3">CODE ONEE</th>
                    <th>TYPE DE MATÉRIEL</th>
                    <th>MARQUE/MODÈLE</th>
                    <th>N° SÉRIE</th>
                    <th>UNITÉ / LOCAL</th>
                    <th>UTILISATEUR</th>
                    <th class="text-center">STATUT</th>
                    <th class="text-end pe-3">ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                @forelse($equipments as $e)
                @php 
                  $affect = $e->affectations->sortByDesc('date_affectation')->first(); 
                @endphp
                <tr>
                    <td class="ps-3">
                        @if($e->code_onee)
                            <span class="badge border bg-white text-secondary font-monospace px-2 py-1"><i class="fa-solid fa-barcode text-muted me-1"></i>{{ $e->code_onee }}</span>
                        @else
                            <span class="badge bg-light text-muted">N/A</span>
                        @endif
                    </td>
                    <td>
                        <span class="fw-bold text-dark">{{ $e->designation ?? 'N/A' }}</span>
                    </td>
                    <td>
                        <div class="text-dark fw-medium">{{ $e->marque }}</div>
                        <div class="text-muted" style="font-size: 0.75rem;">{{ $e->modele }}</div>
                    </td>
                    <td class="font-monospace text-muted">{{ $e->numero_serie ?? '-' }}</td>
                    <td>
                        @if($affect)
                            <div class="text-dark fw-medium">{{ $affect->entite ?? '-' }}</div>
                            <div class="text-muted" style="font-size: 0.75rem;"><i class="fa-solid fa-location-dot me-1"></i>{{ $affect->localite ?? '-' }}</div>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>
                        @if($affect && $affect->nom_utilisateur)
                            <div class="d-flex align-items-center">
                                <span class="text-primary fw-medium"><i class="fa-solid fa-user me-1"></i> {{ $affect->nom_utilisateur }}</span>
                            </div>
                        @else
                            <span class="text-muted fst-italic" style="font-size: 0.75rem;">En stock</span>
                        @endif
                    </td>
                    <td class="text-center">
                        @if($e->statut == 'En service')
                            <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-2 py-1">En service</span>
                        @elseif($e->statut == 'En panne')
                            <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 rounded-pill px-2 py-1">En panne</span>
                        @else
                            <span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25 rounded-pill px-2 py-1">{{ $e->statut ?? 'N/A' }}</span>
                        @endif
                    </td>
                    <td class="text-end pe-3">
                        <div class="dropdown">
                            <button class="btn btn-sm btn-light rounded-circle" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="width: 32px; height: 32px;">
                                <i class="fa-solid fa-ellipsis-vertical"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0" style="border-radius: 12px; font-size: 0.9rem;">
                                <li>
                                    <a class="dropdown-item py-2 d-flex align-items-center" href="{{ route('equipments.edit', $e->id) }}">
                                        <div class="bg-warning bg-opacity-10 text-warning rounded d-flex align-items-center justify-content-center me-2" style="width: 24px; height: 24px;">
                                            <i class="fa-solid fa-pen" style="font-size: 0.7rem;"></i>
                                        </div>
                                        Modifier
                                    </a>
                                </li>
                                <li>
                                    <form action="{{ route('equipments.destroy', $e->id) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet équipement ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="dropdown-item py-2 d-flex align-items-center text-danger">
                                            <div class="bg-danger bg-opacity-10 text-danger rounded d-flex align-items-center justify-content-center me-2" style="width: 24px; height: 24px;">
                                                <i class="fa-solid fa-trash" style="font-size: 0.7rem;"></i>
                                            </div>
                                            Supprimer
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-5 text-muted">
                        <div class="fs-1 text-light mb-3"><i class="fa-solid fa-box-open"></i></div>
                        Aucun équipement trouvé.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($equipments->hasPages())
    <div class="card-footer bg-white border-0 pt-3 pb-4 px-4 d-flex justify-content-center">
        {{ $equipments->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection