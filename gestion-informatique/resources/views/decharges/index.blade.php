@extends('layouts.app')
@section('content')
<div class="card shadow-sm border-0">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between mb-4">
            <h5 class="text-primary fw-bold"><i class="fa-solid fa-file-signature me-2"></i>Registre des Décharges</h5>
            <a href="{{ route('decharges.create') }}" class="btn btn-primary">+ Nouvelle Décharge</a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Date</th>
                        <th>Bénéficiaire (Utilisateur)</th>
                        <th>Article</th>
                        <th>Quantité</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($decharges as $d)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($d->date_decharge)->format('d/m/Y') }}</td>
                        <td>
                            <div class="fw-bold"><i class="fa-solid fa-user me-2 text-secondary"></i> {{ $d->beneficiaire }}</div>
                        </td>
                        <td>{{ $d->article->designation }}</td>
                        <td><span class="badge bg-dark">{{ $d->quantite }}</span></td>
                        <td class="text-end">
                            <form action="{{ route('decharges.destroy', $d->id) }}" method="POST" onsubmit="return confirm('Annuler cette décharge et rendre le stock ?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection