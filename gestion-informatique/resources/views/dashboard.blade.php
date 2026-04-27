@extends('layouts.app')
@section('title', 'Tableau de Bord')

@section('content')
<!-- KPI Row -->
<div class="row g-4 mb-4">
    <!-- Incidents en cours -->
    <div class="col-md-3 col-sm-6">
        <div class="card h-100 border-0 shadow-sm" style="background: linear-gradient(135deg, #fff 0%, #fef2f2 100%);">
            <div class="card-body position-relative overflow-hidden p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="text-danger fw-bold mb-0 text-uppercase" style="letter-spacing: 0.5px; font-size: 0.75rem;">Incidents Ouverts</h6>
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: rgba(239, 68, 68, 0.1);">
                        <i class="fa-solid fa-fire text-danger fs-5"></i>
                    </div>
                </div>
                <h2 class="mb-0 fw-black text-dark" style="font-size: 2.5rem; font-weight: 800;">{{ $stats['incidents_en_cours'] }}</h2>
                <div class="mt-2 text-muted" style="font-size: 0.8rem;">
                    <span class="text-danger fw-medium"><i class="fa-solid fa-triangle-exclamation me-1"></i> À traiter</span>
                </div>
                @if($stats['incidents_en_cours'] > 0)
                <div class="mt-2" style="position: relative; z-index: 2;">
                    @foreach($stats['incidents_en_cours_list']->take(2) as $inc)
                        <span class="badge bg-danger bg-opacity-25 border border-danger text-dark text-truncate me-1 mb-1" style="max-width: 100%;">
                            {{ $inc->titre ?? 'Incident' }}
                        </span>
                    @endforeach
                    @if($stats['incidents_en_cours'] > 2)
                        <span class="badge bg-secondary bg-opacity-10 text-secondary border mb-1">+{{ $stats['incidents_en_cours'] - 2 }}</span>
                    @endif
                </div>
                @endif
                <!-- Decorative faded icon -->
                <i class="fa-solid fa-fire position-absolute text-danger" style="font-size: 8rem; opacity: 0.03; right: -20px; bottom: -20px; transform: rotate(-15deg);"></i>
            </div>
        </div>
    </div>
    
    <!-- Total PC -->
    <div class="col-md-3 col-sm-6">
        <div class="card h-100 border-0 shadow-sm" style="background: linear-gradient(135deg, #fff 0%, #eff6ff 100%);">
            <div class="card-body position-relative overflow-hidden p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="text-primary fw-bold mb-0 text-uppercase" style="letter-spacing: 0.5px; font-size: 0.75rem;">Total Équipements</h6>
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: rgba(59, 130, 246, 0.1);">
                        <i class="fa-solid fa-laptop text-primary fs-5"></i>
                    </div>
                </div>
                <h2 class="mb-0 fw-black text-dark" style="font-size: 2.5rem; font-weight: 800;">{{ $stats['total_pc'] }}</h2>
                <div class="mt-2 text-muted" style="font-size: 0.8rem;">
                    <span class="text-secondary fw-medium"><i class="fa-solid fa-microchip me-1"></i> Parc enregistré</span>
                </div>
                <!-- Decorative faded icon -->
                <i class="fa-solid fa-desktop position-absolute text-primary" style="font-size: 8rem; opacity: 0.03; right: -20px; bottom: -20px; transform: rotate(-15deg);"></i>
            </div>
        </div>
    </div>

    <!-- Interventions -->
    <div class="col-md-3 col-sm-6">
        <div class="card h-100 border-0 shadow-sm" style="background: linear-gradient(135deg, #fff 0%, #f3e8ff 100%);">
            <div class="card-body position-relative overflow-hidden p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="text-purple fw-bold mb-0 text-uppercase" style="letter-spacing: 0.5px; font-size: 0.75rem; color: #9333ea;">Interventions En Cours</h6>
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: rgba(147, 51, 234, 0.1);">
                        <i class="fa-solid fa-toolbox fs-5" style="color: #9333ea;"></i>
                    </div>
                </div>
                <h2 class="mb-0 fw-black text-dark" style="font-size: 2.5rem; font-weight: 800;">{{ $stats['interventions_en_cours'] }}</h2>
                <div class="mt-2 text-muted" style="font-size: 0.8rem;">
                    <span class="fw-medium" style="color: #9333ea;"><i class="fa-solid fa-clock-rotate-left me-1"></i> Maintenance active</span>
                </div>
                @if($stats['interventions_en_cours'] > 0)
                <div class="mt-2" style="position: relative; z-index: 2;">
                    @foreach($stats['interventions_en_cours_list']->take(2) as $int)
                        <span class="badge bg-purple bg-opacity-25 border text-dark text-truncate me-1 mb-1" style="max-width: 100%; border-color: #9333ea; background-color: rgba(147, 51, 234, 0.1);">
                            {{ $int->prestataire ?? $int->titre ?? 'Intervention' }}
                        </span>
                    @endforeach
                    @if($stats['interventions_en_cours'] > 2)
                        <span class="badge bg-secondary bg-opacity-10 text-secondary border mb-1">+{{ $stats['interventions_en_cours'] - 2 }}</span>
                    @endif
                </div>
                @endif
                <!-- Decorative faded icon -->
                <i class="fa-solid fa-screwdriver-wrench position-absolute" style="color: #9333ea; font-size: 8rem; opacity: 0.03; right: -20px; bottom: -20px; transform: rotate(-15deg);"></i>
            </div>
        </div>
    </div>

    <!-- Articles Épuisés -->
    <div class="col-md-3 col-sm-6">
        <div class="card h-100 border-0 shadow-sm" style="background: linear-gradient(135deg, #fff 0%, #fffbeb 100%);">
            <div class="card-body position-relative overflow-hidden p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="text-warning fw-bold mb-0 text-uppercase" style="letter-spacing: 0.5px; font-size: 0.75rem;">Stocks Faibles</h6>
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: rgba(245, 158, 11, 0.1);">
                        <i class="fa-solid fa-box-open text-warning fs-5"></i>
                    </div>
                </div>
                <h2 class="mb-0 fw-black text-dark" style="font-size: 2.5rem; font-weight: 800;">{{ $stats['articles_epuises'] }}</h2>
                <div class="mt-2 text-muted" style="font-size: 0.8rem;">
                    <span class="text-warning fw-medium"><i class="fa-solid fa-boxes-stacked me-1"></i> Sous le seuil ref.</span>
                </div>
                @if($stats['articles_epuises'] > 0)
                <div class="mt-2" style="position: relative; z-index: 2;">
                    @foreach($stats['articles_epuises_list']->take(2) as $article)
                        <span class="badge bg-warning bg-opacity-25 border border-warning text-dark text-truncate me-1 mb-1" style="max-width: 100%;">
                            {{ $article->designation }}
                        </span>
                    @endforeach
                    @if($stats['articles_epuises'] > 2)
                        <span class="badge bg-secondary bg-opacity-10 text-secondary border mb-1">+{{ $stats['articles_epuises'] - 2 }}</span>
                    @endif
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Main Content Area (Tabs) -->
<div class="card border-0 shadow-sm overflow-hidden mb-4">
    <div class="card-header bg-white p-3 border-bottom-0 pb-0">
        <ul class="nav nav-tabs border-bottom-0" id="dashboardTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active fw-bold border-0 text-dark" id="incidents-tab" data-bs-toggle="tab" data-bs-target="#incidents-pane" type="button" role="tab" style="background: transparent; border-bottom: 3px solid #ef4444 !important;"><i class="fa-solid fa-fire text-danger me-2"></i>Derniers Incidents</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-bold border-0 text-secondary" id="inter-tab" data-bs-toggle="tab" data-bs-target="#inter-pane" type="button" role="tab" style="background: transparent;" onclick="this.style.borderBottom='3px solid #9333ea'; this.style.color='#212529';"><i class="fa-solid fa-toolbox text-purple me-2"></i>Interventions</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-bold border-0 text-secondary" id="equip-tab" data-bs-toggle="tab" data-bs-target="#equip-pane" type="button" role="tab" style="background: transparent;" onclick="this.style.borderBottom='3px solid #3b82f6'; this.style.color='#212529';"><i class="fa-solid fa-laptop text-primary me-2"></i>Matériels Récents</button>
            </li>
        </ul>
    </div>
    
    <div class="card-body p-0">
        <div class="tab-content" id="myTabContent">
            
            <!-- ONGLET INCIDENTS -->
            <div class="tab-pane fade show active" id="incidents-pane" role="tabpanel" tabindex="0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead style="background: #fcfcfc;">
                            <tr>
                                <th class="ps-4">Date & Titre</th>
                                <th>Utilisateur affecté</th>
                                <th>Matériel concerné</th>
                                <th class="text-center pe-4">Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recent['incidents'] as $i)
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold text-dark">{{ $i->titre ?? 'Incident non titré' }}</div>
                                    <div class="text-muted" style="font-size: 0.8rem;">
                                        <i class="fa-regular fa-clock me-1"></i> {{ $i->created_at->format('d M Y à H:i') }}
                                    </div>
                                    <div class="mt-1 text-secondary fst-italic" style="font-size: 0.75rem;">{{ Str::limit($i->description ?? 'Pas de description', 40) }}</div>
                                </td>
                                <td>
                                    <span class="text-primary fw-medium"><i class="fa-solid fa-user me-1"></i>{{ $i->demandeur ?? 'Inconnu' }}</span>
                                </td>
                                <td>
                                    @if($i->equipment)
                                        <div class="text-dark">{{ $i->equipment->designation }}</div>
                                        <div class="text-muted font-monospace" style="font-size: 0.75rem;">{{ $i->equipment->code_onee ?? $i->equipment->numero_serie }}</div>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="text-center pe-4">
                                    <span class="badge {{ $i->statut == 'Résolu' ? 'bg-success bg-opacity-10 text-success' : 'bg-danger bg-opacity-10 text-danger' }} border rounded-pill px-3 py-2">
                                        {{ $i->statut ?? 'Ouvert' }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center py-5 text-muted"><i class="fa-solid fa-check-circle fs-1 text-success mb-3 opacity-50"></i><br>Aucun incident récent</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- ONGLET INTERVENTIONS -->
            <div class="tab-pane fade" id="inter-pane" role="tabpanel" tabindex="0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead style="background: #fcfcfc;">
                            <tr>
                                <th class="ps-4">Date Prévue</th>
                                <th>Type Intervention</th>
                                <th>Technicien</th>
                                <th class="text-center pe-4">Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recent['interventions'] as $int)
                            <tr>
                                <td class="ps-4 text-secondary" style="font-size: 0.85rem;">
                                    <i class="fa-regular fa-calendar-check me-1"></i> {{ \Carbon\Carbon::parse($int->date_intervention)->format('d M Y') }}
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $int->type_intervention ?? 'Intervention standard' }}</div>
                                    <div class="text-muted" style="font-size: 0.75rem;">{{ Str::limit($int->description ?? '...', 40) }}</div>
                                </td>
                                <td>
                                    <i class="fa-solid fa-user-gear text-purple me-1"></i> {{ $int->technicien ?? 'Non assigné' }}
                                </td>
                                <td class="text-center pe-4">
                                    <span class="badge {{ $int->statut == 'Terminé' ? 'bg-success' : 'bg-warning text-dark' }} rounded-pill px-3">
                                        {{ $int->statut ?? 'En cours' }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center py-5 text-muted"><i class="fa-solid fa-toolbox fs-1 text-secondary mb-3 opacity-50"></i><br>Aucune intervention récente</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- ONGLET MATERIEL -->
            <div class="tab-pane fade" id="equip-pane" role="tabpanel" tabindex="0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead style="background: #fcfcfc;">
                            <tr>
                                <th class="ps-4">Date Ajout</th>
                                <th>Designation / Modèle</th>
                                <th>Code ONEE</th>
                                <th class="text-center pe-4">Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recent['materiels'] as $m)
                            <tr>
                                <td class="ps-4 text-secondary" style="font-size: 0.85rem;"><i class="fa-regular fa-calendar-alt me-1"></i> {{ $m->created_at->format('d M Y') }}</td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $m->designation }}</div>
                                    <div class="text-muted" style="font-size: 0.8rem;">{{ $m->marque ?? '' }} {{ $m->modele ?? '' }}</div>
                                </td>
                                <td><span class="badge bg-light border text-secondary font-monospace"><i class="fa-solid fa-barcode me-1"></i> {{ $m->code_onee ?? 'N/A' }}</span></td>
                                <td class="text-center pe-4">
                                    <span class="badge {{ $m->statut == 'En service' ? 'bg-success bg-opacity-10 text-success' : ($m->statut == 'En panne' ? 'bg-danger bg-opacity-10 text-danger' : 'bg-info bg-opacity-10 text-info') }} border rounded-pill px-3">
                                        {{ $m->statut ?? 'N/A' }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center py-5 text-muted"><i class="fa-solid fa-laptop fs-1 mb-3 opacity-50"></i><br>Aucun matériel récent</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            
        </div>
    </div>
</div>

<script>
    // Just a quick script to handle the border-bottom un-selection of idle tabs
    document.querySelectorAll('.nav-link').forEach(link => {
        link.addEventListener('click', function() {
            document.querySelectorAll('.nav-link').forEach(other => {
                other.style.borderBottom = 'none';
                other.classList.remove('text-dark');
                other.classList.add('text-secondary');
            });
            this.classList.add('text-dark');
            this.classList.remove('text-secondary');
        });
    });
</script>
@endsection