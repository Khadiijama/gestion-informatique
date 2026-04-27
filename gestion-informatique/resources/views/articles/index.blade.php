@extends('layouts.app')
@section('title', 'Gestion du Stock')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-body p-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4 gap-3">
            <div>
                <h5 class="fw-bold text-dark mb-1">Gestion du Stock</h5>
                <p class="text-muted mb-0" style="font-size: 0.85rem;">Gérez les fournitures et consommables informatiques.</p>
            </div>
            <a href="{{ route('articles.create') }}" class="btn btn-dark rounded-pill px-4 shadow-sm">
                <i class="fa-solid fa-plus me-2"></i>Ajouter un article
            </a>
        </div>

        <!-- Barre de recherche -->
        <form method="GET" action="{{ route('articles.index') }}" class="mb-4">
            <div class="input-group shadow-sm">
                <span class="input-group-text bg-white border-end-0">
                    <i class="fa-solid fa-search text-muted"></i>
                </span>
                <input type="text" name="search" class="form-control border-start-0 border-end-0 ps-0"
                       placeholder="Rechercher par désignation, catégorie, fournisseur, référence..."
                       value="{{ $search ?? '' }}">
                @if(!empty($search))
                    <a href="{{ route('articles.index') }}" class="btn btn-outline-secondary border-start-0" title="Effacer">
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
            <table class="table table-hover align-middle mb-0" id="stockTable">
                <thead style="background: #f8fafc;">
                    <tr>
                        <th class="ps-4">Désignation</th>
                        <th>Catégorie</th>
                        <th>Fournisseur</th>
                        <th>Prix Unit.</th>
                        <th>Quantité en Stock</th>
                        <th class="text-center">Statut</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($articles as $a)
                    <tr>
                        <td class="ps-4">
                            <span class="fw-bold text-primary">{{ $a->designation }}</span><br>
                            <small class="text-muted">Réf: {{ $a->reference ?? '—' }}</small>
                        </td>
                        <td>{{ $a->categorie ?? '—' }}</td>
                        <td>{{ $a->fournisseur ?? '—' }}</td>
                        <td>{{ number_format($a->prix_unitaire, 2) }} DH</td>
                        <td><span class="badge bg-secondary px-3">{{ $a->quantite_stock }}</span></td>
                        <td class="text-center">
                            @if($a->quantite_stock <= 0)
                                <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 rounded-pill px-3 py-2">
                                    <i class="fa-solid fa-xmark me-1"></i>Rupture
                                </span>
                            @elseif($a->quantite_stock <= $a->seuil_minimum)
                                <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 rounded-pill px-3 py-2">
                                    <i class="fa-solid fa-exclamation me-1"></i>Faible
                                </span>
                            @else
                                <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-3 py-2">
                                    <i class="fa-solid fa-check me-1"></i>Disponible
                                </span>
                            @endif
                        </td>
                        <td class="text-end pe-4">
                            <a href="{{ route('articles.edit', $a->id) }}" class="btn btn-sm btn-light text-primary border rounded-pill px-3 fw-medium shadow-sm">
                                <i class="fa-solid fa-pen me-1"></i> Modifier
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <div class="fs-1 text-light mb-3"><i class="fa-solid fa-box-open"></i></div>
                            Aucun article en stock pour le moment.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($articles->hasPages())
        <div class="mt-3">
            {{ $articles->links() }}
        </div>
        @endif
    </div>
</div>

@endsection
