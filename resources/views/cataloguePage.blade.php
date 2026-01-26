<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>DataCenter Manager</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Styles -->
    <link rel="stylesheet" href="{{ asset('css/variables.css') }}">
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
</head>
<body>

    <div class="home-container">
        <!-- Header -->
        <!-- Header -->
        <header class="main-header">
            <a href="{{ route('home') }}" class="logo">DataCenter</a>
            
            <nav class="nav-links">
                <a href="{{ route('home') }}" class="nav-link">Catalogue des Ressources</a>
                
                @auth
                    @if(in_array(Auth::user()->role, ['admin', 'manager']))
                         <a href="{{ route('dashboard') }}" class="nav-link">Dashboard</a>
                         <a href="{{ route('resources.index') }}" class="nav-link">Matériel</a>
                    @endif
                    <a href="{{ route('reservations.index') }}" class="nav-link">Mes Réservations</a>
                @endauth
            </nav>

            <div class="auth-buttons">
                @auth
                     <div style="display: flex; gap: 1rem; align-items: center;">
                        <a href="{{ in_array(Auth::user()->role, ['admin', 'manager']) ? route('dashboard') : route('reservations.index') }}" class="btn btn-primary" style="background-color: var(--color-bg-subtle); color: var(--color-text-main); border-color: var(--color-border); text-decoration: none;">
                            {{ Auth::user()->name }} ({{ ucfirst(Auth::user()->role) }})
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-primary" style="background-color: var(--color-danger); border-color: var(--color-danger);">Déconnexion</button>
                        </form>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline" style="text-decoration: none;">Connexion</a>
                    <a href="{{ route('register') }}" class="btn btn-primary" style="text-decoration: none;">Inscription</a>
                @endauth
            </div>
        </header>

        <!-- Hero Section -->
        @guest
        <section class="hero-section">
            <div class="hero-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M8 11h8"/><path d="M12 11v4"/></svg>
            </div>
            <h1 class="hero-title">Accès Restreint</h1>
            <p class="hero-subtitle">
                Veuillez vous connecter pour accéder aux métriques en temps réel du Data Center.
            </p>
        </section>
        @endguest

        <!-- Main Content -->
        <div class="content-wrapper">
            <!-- Sidebar Filters -->
            <aside class="filters-card">
                <form action="{{ route('home') }}" method="GET" id="filterForm">
                    <div class="filter-header">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/></svg>
                        Filtres
                    </div>

                    <div class="filter-group">
                        <label class="filter-label">Recherche</label>
                        <input type="text" name="search" class="search-input" placeholder="Nom, Série, IP..." value="{{ request('search') }}" onchange="this.form.submit()">
                    </div>

                    <div class="filter-group">
                        <label class="filter-label">Type de Ressource</label>
                        <select name="category" class="filter-select" onchange="this.form.submit()">
                            <option value="">Tous les types</option>
                            <option value="Serveur" {{ request('category') == 'Serveur' ? 'selected' : '' }}>Serveur</option>
                            <option value="Machine Virtuelle" {{ request('category') == 'Machine Virtuelle' ? 'selected' : '' }}>Machine Virtuelle</option>
                            <option value="Stockage" {{ request('category') == 'Stockage' ? 'selected' : '' }}>Stockage</option>
                        </select>
                    </div>

                    <div class="filter-group">
                        <label class="filter-label">État Actuel</label>
                        <div class="filter-options">
                            <!-- We use hidden radio inputs or simple JS processing for styling, but here strictly blade/html for reliability: -->
                            <!-- Or cleaner: a simple select for status since radio styling is intricate to keep 'div-like' without JS -->
                            <!-- Let's map the div-like options to a hidden input managed by JS to maintain the Look AND Feel -->
                            <input type="hidden" name="status" id="statusInput" value="{{ request('status') }}">
                            @php $currentStatus = request('status'); @endphp
                            
                            <div class="filter-option {{ $currentStatus == 'Disponible' ? 'active' : '' }}" onclick="selectStatus('Disponible')">Disponible</div>
                            <div class="filter-option {{ $currentStatus == 'Occupé' ? 'active' : '' }}" onclick="selectStatus('Occupé')">Occupé</div>
                            <div class="filter-option {{ $currentStatus == 'Maintenance' ? 'active' : '' }}" onclick="selectStatus('Maintenance')">Maintenance</div>
                            <div class="filter-option {{ $currentStatus == 'Hors Ligne' ? 'active' : '' }}" onclick="selectStatus('Hors Ligne')">Hors Ligne</div>
                            
                            <!-- Clear filter button if status is selected -->
                            @if($currentStatus)
                                <div style="margin-top:0.5rem; font-size: 0.8rem; color: var(--color-text-muted); cursor:pointer; text-decoration: underline;" onclick="selectStatus('')">Effacer le filtre statut</div>
                            @endif

                            <script>
                                function selectStatus(val) {
                                    document.getElementById('statusInput').value = val;
                                    document.getElementById('filterForm').submit();
                                }
                            </script>
                        </div>
                    </div>

                    
                </form>
            </aside>

            <!-- Resources Grid -->
            <main>
                <h2 class="section-title">Catalogue des Ressources</h2>
                <p class="section-desc">Parcourez et gérez l'infrastructure du Data Center. Réservez des serveurs physiques, des machines virtuelles ou du stockage haute performance.</p>

                <div class="resource-grid">
                    @forelse($resources as $resource)
                        <div class="resource-card">
                            <div class="card-image">
                               @php
                               // Mapping exact entre le nom du produit et son fichier image
                                $imageMap = [
                                    
                                 'Dell PowerEdge R750'           => asset('images/resources/dell poweredge.jpeg'),
                                 'HP ProLiant DL380 Gen10 Plus'  => asset('images/resources/Hp.webp'),
                                 'Instance AWS EC2 c6i.24xlarge' => asset('images/resources/lenovo.jpeg'),
                                 'Synology RS4021xs+'            => asset('images/resources/synology.webp'),
                                 'Cisco UCS C240 M6'             => asset('images/resources/cisco.avif'),
                                 'VM Azure Standard_D64s_v5'     => asset('images/resources/index.jpeg'),
                                 'NetApp AFF A400'               => asset('images/resources/netApp.jpeg'),
                                 'Lenovo ThinkSystem SR670 V2'   => asset('images/resources/lenovo.jpeg'),
                                 'Google Cloud N2D-Highmem-32'   => asset('images/resources/index.jpeg'),
                                 'Dell PowerVault ME5024'        => asset('images/resources/dell poweredge.jpeg'),
                                 ];

                          // Image utilisée si le nom ne correspond à aucun élément de la liste
                          $defaultImage = asset('images/resources/index.jpeg');

                           // On récupère l'image en fonction du nom exact affiché sur la carte
                          $imageUrl = $imageMap[$resource->name] ?? $defaultImage;
                                @endphp
                            
                                <img src="{{ $imageUrl }}" alt="{{ $resource->name }}">
                                
                                @php
                                    $statusClass = match($resource->status) {
                                        'available' => 'available',
                                        'occupied' => 'occupied',
                                        'maintenance' => 'maintenance',
                                        'offline' => 'offline',
                                        default => 'available'
                                    };
                                    $statusLabel = match($resource->status) {
                                        'available' => 'Disponible',
                                        'occupied' => 'Occupé',
                                        'maintenance' => 'Maintenance',
                                        'offline' => 'Hors Ligne',
                                        default => ucfirst($resource->status)
                                    };
                                @endphp
                                <div class="status-badge {{ $statusClass }}">
                                    <!-- Status Icon -->
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                        @if($resource->status == 'available') <path d="M20 6L9 17l-5-5"/> @endif
                                        @if($resource->status == 'occupied') <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/> @endif
                                        @if($resource->status == 'maintenance') <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/> @endif
                                    </svg>
                                    {{ $statusLabel }}
                                </div>
                            </div>
                            
                            <div class="card-content">
                                <div class="category-label">{{ $resource->category->name ?? 'Serveur' }}</div>
                                <h3 class="resource-name">{{ $resource->name }}</h3>
                                
                                <div class="specs-grid">
                                    <!-- Parsing specs from JSON or just displaying if available options are separate -->
                                    <!-- Assuming typical columns, adjusting to what likely exists or mocking for display -->
                                    @foreach(collect($resource->specifications ?? [])->take(4) as $key => $value)
                                        <div class="spec-item">
                                            <div class="spec-icon">
                                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="8" rx="2" ry="2"/><rect x="2" y="14" width="20" height="8" rx="2" ry="2"/><line x1="6" y1="6" x2="6.01" y2="6"/><line x1="6" y1="18" x2="6.01" y2="18"/></svg>
                                            </div>
                                            <div>
                                                <span class="spec-label">{{ ucfirst($key) }}</span>
                                                <span class="spec-value">{{ $value }}</span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <div class="card-footer">
                                    <div class="price">
                                        <span class="price-value">0.5€</span>
                                        <span class="price-unit">/h</span>
                                    </div>
                                    @if($resource->status === 'available')
                                    <a href="{{ route('reservations.create', ['resource_id' => $resource->id]) }}" class="btn btn-primary btn-sm" style="text-decoration: none;">Réserver</a>
                                    @else
                                        <button class="btn btn-outline btn-sm" disabled>Indisponible</button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div style="grid-column: 1/-1; text-align: center; padding: 4rem; color: var(--color-text-muted);">
                            Aucune ressource trouvée.
                        </div>
                    @endforelse
                </div>
            </main>
        </div>
    </div>

</body>
</html>
