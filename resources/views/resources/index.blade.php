<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inventaire du Matériel - DataCenter</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- Styles -->
    <link rel="stylesheet" href="{{ asset('css/variables.css') }}">
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
</head>

<body>

    <div class="home-container">
        <!-- Header -->
        <header class="main-header">
            <a href="{{ route('home') }}" class="logo">DataCenter</a>

            <nav class="nav-links">
                <a href="{{ route('home') }}" class="nav-link">Catalogue</a>
                @auth
                    <a href="{{ route('reservations.index') }}" class="nav-link">Mes Réservations</a>
                    @if(in_array(Auth::user()->role, ['admin', 'manager']))
                        <a href="{{ route('dashboard') }}" class="nav-link">Dashboard</a>
                        <a href="{{ route('resources.index') }}" class="nav-link">Matériel</a>
                    @endif
                @endauth
            </nav>

            <div class="auth-buttons">
                @auth
                    <div style="display: flex; gap: 1rem; align-items: center;">
                        <a href="{{ in_array(Auth::user()->role, ['admin', 'manager']) ? route('dashboard') : route('reservations.index') }}"
                            class="btn btn-outline">{{ Auth::user()->name }}</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-primary"
                                style="background-color: var(--color-danger); border-color: var(--color-danger);">Déconnexion</button>
                        </form>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline">Connexion</a>
                @endauth
            </div>
        </header>

        <!-- Main Content -->
        <main>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                <div>
                    <h1 class="section-title">Inventaire du Matériel</h1>
                    <p class="section-desc">Liste complète de tous les équipements du Data Center.</p>
                </div>
                @if(in_array(Auth::user()->role, ['admin', 'manager']))
                    <a href="{{ route('resources.create') }}" class="btn btn-primary">Ajouter un matériel</a>
                @endif
            </div>

            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Nom du matériel</th>
                            <th>Catégorie</th>
                            <th>Emplacement</th>
                            <th>Spécifications</th>
                            <th>Statut</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($resources as $resource)
                            <tr>
                                <td style="font-weight: 600;">{{ $resource->name }}</td>
                                <td>{{ $resource->category->name ?? '-' }}</td>
                                <td style="color: var(--color-text-muted);">{{ $resource->location ?? 'Non spécifié' }}</td>
                                <td style="font-size: 0.85rem;">{{ $resource->specifications ?? '-' }}</td>
                                <td>
                                    @php
                                        $statusClass = match ($resource->status) {
                                            'available' => 'available',
                                            'busy' => 'occupied',
                                            'maintenance' => 'maintenance',
                                            'offline' => 'offline',
                                            default => 'available'
                                        };
                                        $statusLabel = match ($resource->status) {
                                            'available' => 'Disponible',
                                            'busy' => 'Occupé',
                                            'maintenance' => 'Maintenance',
                                            'offline' => 'Hors Ligne',
                                            default => ucfirst($resource->status)
                                        };
                                    @endphp
                                    <span class="status-badge {{ $statusClass }}"
                                        style="position: static; display: inline-flex;">
                                        {{ $statusLabel }}
                                    </span>
                                </td>
                                <td>
                                    @if(in_array(Auth::user()->role, ['admin', 'manager']))
                                        <div style="display: flex; gap: 0.5rem;">
                                            <a href="{{ route('resources.edit', $resource) }}"
                                                class="btn btn-outline btn-sm">Modifier</a>
                                            <form action="{{ route('resources.destroy', $resource) }}" method="POST"
                                                onsubmit="return confirm('Êtes-vous sûr ?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline btn-sm"
                                                    style="color: var(--color-danger); border-color: var(--color-danger);">Supprimer</button>
                                            </form>
                                        </div>
                                    @else
                                        @if(in_array($resource->id, $pendingResourceIds ?? []))
                                            <button class="btn btn-outline btn-sm" disabled
                                                style="color: var(--color-warning); border-color: var(--color-warning);">En
                                                attente</button>
                                        @elseif($resource->status === 'available')
                                            <a href="{{ route('reservations.create', ['resource_id' => $resource->id]) }}"
                                                class="btn btn-primary btn-sm">Réserver</a>
                                        @else
                                            <button class="btn btn-outline btn-sm" disabled>Indisponible</button>
                                        @endif
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </main>
    </div>

</body>

</html>