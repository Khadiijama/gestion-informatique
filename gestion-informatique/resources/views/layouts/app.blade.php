<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - ONEE DRC</title>
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary: #4f46e5;
            --primary-hover: #4338ca;
            --secondary: #64748b;
            --dark: #0f172a;
            --sidebar-bg: #1e1b4b; /* Deep rich indigo */
            --sidebar-hover: rgba(255, 255, 255, 0.1);
            --bg-color: #f8fafc;
            --card-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -2px rgba(0, 0, 0, 0.05);
            --card-shadow-hover: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -4px rgba(0, 0, 0, 0.1);
            --accent: #f59e0b;
            --glass-bg: rgba(255, 255, 255, 0.85);
        }

        body { 
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-color); 
            color: #334155;
            -webkit-font-smoothing: antialiased;
        }

        /* Sidebar Styling */
        .sidebar { 
            min-width: 280px; 
            max-width: 280px; 
            background: var(--sidebar-bg); 
            background-image: linear-gradient(180deg, #1e1b4b 0%, #312e81 100%);
            color: white; 
            min-height: 100vh; 
            transition: all 0.3s ease;
            box-shadow: 4px 0 15px rgba(0,0,0,0.05);
            z-index: 1000;
        }

        .sidebar-brand {
            padding: 24px 20px;
            background: rgba(0,0,0,0.15);
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }

        .sidebar a { 
            color: rgba(255,255,255,0.7); 
            text-decoration: none; 
            padding: 12px 20px; 
            display: flex; 
            align-items: center;
            font-size: 0.95rem; 
            font-weight: 500;
            border-radius: 8px;
            margin: 4px 16px;
            transition: all 0.2s ease;
        }

        .sidebar a:hover { 
            background: var(--sidebar-hover); 
            color: white; 
            transform: translateX(4px);
        }

        .sidebar a.active { 
            background: var(--primary); 
            color: white; 
            box-shadow: 0 4px 6px -1px rgba(79, 70, 229, 0.4);
        }

        /* Submenu Styling */
        .submenu { 
            background: transparent; 
            margin-bottom: 8px;
        }
        .submenu a { 
            padding-left: 48px; 
            font-size: 0.88rem; 
            margin: 2px 16px;
            font-weight: 400;
        }
        .submenu a::before {
            content: '';
            width: 4px;
            height: 4px;
            border-radius: 50%;
            background: rgba(255,255,255,0.3);
            position: absolute;
            left: 32px;
            transition: all 0.2s;
        }
        .submenu a:hover::before, .submenu a.text-white::before {
            background: var(--accent);
            box-shadow: 0 0 8px var(--accent);
        }

        /* Layout & Header */
        .main-content { 
            flex-grow: 1; 
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            overflow-x: hidden;
        }

        .navbar {
            background: var(--glass-bg) !important;
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(226, 232, 240, 0.8);
            position: sticky;
            top: 0;
            z-index: 900;
            padding: 16px 24px;
        }

        /* Typography */
        .nav-header { 
            padding: 20px 20px 8px 32px; 
            font-size: 0.75rem; 
            text-transform: uppercase; 
            letter-spacing: 1.5px; 
            color: rgba(255,255,255,0.4); 
            font-weight: 600; 
        }

        /* Generic UI Elements */
        .card { 
            border: 1px solid rgba(226, 232, 240, 0.8); 
            border-radius: 12px;
            box-shadow: var(--card-shadow); 
            transition: all 0.3s ease;
            background: #ffffff;
        }
        
        .card:hover {
            box-shadow: var(--card-shadow-hover);
        }

        .btn {
            border-radius: 8px;
            font-weight: 500;
            padding: 8px 16px;
            transition: all 0.2s;
        }
        
        .btn-primary {
            background-color: var(--primary);
            border-color: var(--primary);
        }
        
        .btn-primary:hover {
            background-color: var(--primary-hover);
            border-color: var(--primary-hover);
            transform: translateY(-1px);
            box-shadow: 0 4px 6px -1px rgba(79, 70, 229, 0.3);
        }

        .dropdown-toggle::after { transition: transform 0.3s ease; }
        .dropdown-toggle[aria-expanded="true"]::after { transform: rotate(180deg); }

        /* Tables */
        .table {
            --bs-table-bg: transparent;
        }
        .table th {
            font-weight: 600;
            color: var(--secondary);
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.5px;
            border-bottom-width: 2px;
            border-color: #e2e8f0;
            padding: 12px 16px;
        }
        .table td {
            padding: 16px;
            vertical-align: middle;
            color: #475569;
            border-color: #f1f5f9;
        }
        .table-hover tbody tr {
            transition: all 0.2s;
        }
        .table-hover tbody tr:hover td {
            background-color: #f8fafc;
        }

        /* Badges */
        .badge {
            padding: 6px 12px;
            border-radius: 6px;
            font-weight: 500;
            font-size: 0.75rem;
            letter-spacing: 0.3px;
        }
        .bg-success { background-color: #10b981 !important; color: white !important;}
        .bg-danger { background-color: #ef4444 !important; color: white !important;}
        .bg-info { background-color: #3b82f6 !important; color: white !important;}
        .bg-warning { background-color: #f59e0b !important; color: white !important;}
        
        /* Alerts */
        .alert {
            border-radius: 12px;
            border: none;
        }

        .alert-success {
            background-color: #ecfdf5;
            color: #065f46;
            border-left: 4px solid #10b981;
        }
    </style>
</head>
<body>

<div class="d-flex">
    <div class="sidebar d-none d-md-block">
        <div class="sidebar-brand text-center" style="padding: 25px 15px 20px; border-bottom: 1px solid rgba(255,255,255,0.05);">
            <div class="mb-3 d-flex justify-content-center">
                <!-- LOGO SANS CADRE BLANC -->
                <img src="{{ asset('images/logo.png') }}" alt="ONEE" style="height: 65px; width: 100%; object-fit: contain;" onerror="this.onerror=null; this.src='https://upload.wikimedia.org/wikipedia/fr/1/1a/20120803154109%21Office_national_de_l%27%C3%A9lectricit%C3%A9_et_de_l%27eau_potable_%28logo%29.png';">
            </div>
            <div class="text-uppercase fw-bold" style="font-size: 0.70rem; letter-spacing: 1px; color: rgba(255,255,255,0.8);">
                Direction Régionale - SI
            </div>
        </div>
        
        <nav class="mt-4 pb-4">
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-gauge me-3 w-20 text-center"></i> Tableau de bord
            </a>

            <div class="nav-header">Parc & Matériel</div>
            <a class="dropdown-toggle" data-bs-toggle="collapse" href="#parcSubmenu" role="button" aria-expanded="{{ request()->is('equipments*') || request()->is('utilisateurs*') ? 'true' : 'false' }}">
                <div class="d-flex align-items-center"><i class="fa-solid fa-laptop me-3 w-20 text-center"></i> Parc Info</div>
            </a>
            <div class="collapse {{ request()->is('equipments*') || request()->is('utilisateurs*') ? 'show' : '' }} submenu" id="parcSubmenu">
                <a href="{{ route('equipments.index') }}" class="{{ request()->routeIs('equipments.index') ? 'text-white fw-bold' : '' }}">
                    Liste Matériels
                </a>
                <a href="{{ route('equipments.create') }}" class="{{ request()->routeIs('equipments.create') ? 'text-white fw-bold' : '' }}">
                    Ajouter Matériel
                </a>
                <a href="{{ route('utilisateurs.index') }}" class="{{ request()->routeIs('utilisateurs.*') ? 'text-white fw-bold' : '' }}">
                    Utilisateurs
                </a>
            </div>

            <div class="nav-header">Maintenance</div>
            <a class="dropdown-toggle" data-bs-toggle="collapse" href="#incidentSubmenu" role="button" aria-expanded="{{ request()->is('incidents*') ? 'true' : 'false' }}">
                <div class="d-flex align-items-center"><i class="fa-solid fa-circle-exclamation me-3 w-20 text-center"></i> Incidents</div>
            </a>
            <div class="collapse {{ request()->is('incidents*') ? 'show' : '' }} submenu" id="incidentSubmenu">
                <a href="{{ route('incidents.index') }}" class="{{ request()->routeIs('incidents.index') ? 'text-white fw-bold' : '' }}">
                    Liste Incidents
                </a>
                <a href="{{ route('incidents.create') }}" class="{{ request()->routeIs('incidents.create') ? 'text-white fw-bold' : '' }}">
                    Nouveau Incident
                </a>
            </div>

            <a class="dropdown-toggle" data-bs-toggle="collapse" href="#intervSubmenu" role="button" aria-expanded="{{ request()->is('interventions*') ? 'true' : 'false' }}">
                <div class="d-flex align-items-center"><i class="fa-solid fa-tools me-3 w-20 text-center"></i> Interventions</div>
            </a>
            <div class="collapse {{ request()->is('interventions*') ? 'show' : '' }} submenu" id="intervSubmenu">
                <a href="{{ route('interventions.index') }}" class="{{ request()->routeIs('interventions.index') ? 'text-white fw-bold' : '' }}">
                    Liste Interventions
                </a>
                <a href="{{ route('interventions.create') }}" class="{{ request()->routeIs('interventions.create') ? 'text-white fw-bold' : '' }}">
                    Nouvelle Intervention
                </a>
            </div>

            <div class="nav-header">Logistique</div>
            <a class="dropdown-toggle" data-bs-toggle="collapse" href="#stockSubmenu" role="button" aria-expanded="{{ request()->is('articles*') || request()->is('decharges*') ? 'true' : 'false' }}">
                <div class="d-flex align-items-center"><i class="fa-solid fa-box me-3 w-20 text-center"></i> Stock</div>
            </a>
            <div class="collapse {{ request()->is('articles*') || request()->is('decharges*') ? 'show' : '' }} submenu" id="stockSubmenu">
                <a href="{{ route('articles.index') }}" class="{{ request()->routeIs('articles.index') ? 'text-white fw-bold' : '' }}">
                    Liste Articles
                </a>
                <a href="{{ route('articles.create') }}" class="{{ request()->routeIs('articles.create') ? 'text-white fw-bold' : '' }}">
                    Nouveau Article
                </a>
                <a href="{{ route('decharges.index') }}" class="{{ request()->routeIs('decharges.*') ? 'text-white fw-bold' : '' }}">
                    Sorties (Décharges)
                </a>
            </div>
        </nav>
    </div>

    <div class="main-content">
        <nav class="navbar navbar-expand bg-white border-bottom shadow-sm">
            <div class="container-fluid px-4 d-flex align-items-center justify-content-between">
                <span class="navbar-brand mb-0 h1 fw-bold text-dark d-none d-xl-block me-3" style="min-width: max-content;">@yield('title')</span>
                


                <div class="d-flex align-items-center ms-3 justify-content-end" style="min-width: max-content;">
                    <div class="d-none d-md-flex align-items-center px-3 py-2 rounded-pill bg-light border me-3">
                        <i class="fa-regular fa-calendar text-primary me-2"></i> 
                        <span class="text-secondary fw-medium" style="font-size: 0.85rem;">{{ date('d M Y') }}</span>
                    </div>
                    
                    <div class="dropdown">
                        <button class="btn btn-light rounded-circle p-2 shadow-sm" type="button" id="userMenu" data-bs-toggle="dropdown" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; background: white; border: 1px solid #e2e8f0;">
                            <i class="fa-solid fa-user text-primary"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2" aria-labelledby="userMenu" style="border-radius: 12px;">
                            <li><a class="dropdown-item py-2" href="#"><i class="fa-solid fa-gear me-2 text-secondary"></i> Paramètres</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item py-2 text-danger" href="#"><i class="fa-solid fa-arrow-right-from-bracket me-2"></i> Déconnexion</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>

        <div class="container-fluid p-4">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                    <div class="d-flex align-items-center">
                        <i class="fa-solid fa-check-circle fs-4 me-3"></i> 
                        <div>
                            <strong>Succès!</strong><br>
                            {{ session('success') }}
                        </div>
                    </div>
                    <button type="button" class="btn-close mt-2 me-2" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0" style="background-color: #fef2f2; color: #991b1b; border-left: 4px solid #ef4444 !important;" role="alert">
                    <div class="d-flex align-items-center">
                        <i class="fa-solid fa-triangle-exclamation fs-4 me-3 text-danger"></i> 
                        <div>
                            <strong>Erreur!</strong><br>
                            {{ session('error') }}
                        </div>
                    </div>
                    <button type="button" class="btn-close mt-2 me-2" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="content-wrapper fade-in" style="animation: fadeIn 0.5s ease-out;">
                @yield('content')
            </div>
        </div>
    </div>
</div>

<style>
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>