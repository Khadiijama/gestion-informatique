@extends('layouts.app')

@section('title', 'Liste des Utilisateurs')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold text-primary mb-0"><i class="fa-solid fa-users me-2"></i>Liste des Agents / Utilisateurs</h5>
            <a href="{{ route('utilisateurs.create') }}" class="btn btn-primary">
                <i class="fa-solid fa-user-plus me-2"></i>Ajouter un utilisateur
            </a>
        </div>

        <!-- Barre de recherche -->
        <form method="GET" action="{{ route('utilisateurs.index') }}" class="mb-4">
            <div class="input-group shadow-sm">
                <span class="input-group-text bg-white border-end-0">
                    <i class="fa-solid fa-search text-muted"></i>
                </span>
                <input type="text" name="search" class="form-control border-start-0 border-end-0 ps-0"
                       placeholder="Rechercher par nom, prénom, service, email, téléphone..."
                       value="{{ $search ?? '' }}">
                @if(!empty($search))
                    <a href="{{ route('utilisateurs.index') }}" class="btn btn-outline-secondary border-start-0" title="Effacer">
                        <i class="fa-solid fa-xmark"></i>
                    </a>
                @endif
                <button type="submit" class="btn btn-primary px-4">
                    <i class="fa-solid fa-magnifying-glass me-1"></i> Rechercher
                </button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Nom & Prénom</th>
                        <th>Service / Département</th>
                        <th>Contact</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($utilisateurs as $user)
                    <tr>
                        <td>
                            <div class="fw-bold">{{ $user->nom }} {{ $user->prenom }}</div>
                        </td>
                        <td><span class="badge bg-info text-dark">{{ $user->service }}</span></td>
                        <td>
                            <div><i class="fa-solid fa-envelope fa-xs me-1"></i> {{ $user->email }}</div>
                            <small class="text-muted"><i class="fa-solid fa-phone fa-xs me-1"></i> {{ $user->telephone }}</small>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('utilisateurs.edit', $user->id) }}" class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-pen"></i></a>
                            <form action="{{ route('utilisateurs.destroy', $user->id) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Supprimer cet utilisateur ?')"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-4 text-muted">Aucun utilisateur enregistré.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white border-0 pt-3 pb-4 px-4 d-flex justify-content-center">
            {{ $utilisateurs->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection