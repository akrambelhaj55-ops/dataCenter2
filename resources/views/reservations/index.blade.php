<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mes Réservations - DataCenter</title>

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
                    <a href="{{ route('reservations.index') }}" class="nav-link" style="color: var(--color-primary)">Mes
                        Réservations</a>
                @endauth
            </nav>

            <div class="auth-buttons">
                @auth
                    <div style="display: flex; gap: 1rem; align-items: center;">
                        <a href="{{ in_array(Auth::user()->role, ['admin', 'manager']) ? route('dashboard') : route('reservations.index') }}"
                            class="btn btn-primary"
                            style="background-color: var(--color-bg-subtle); color: var(--color-text-main); border-color: var(--color-border); text-decoration: none;">
                            {{ Auth::user()->name }} ({{ ucfirst(Auth::user()->role) }})
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-primary"
                                style="background-color: var(--color-danger); border-color: var(--color-danger);">Déconnexion</button>
                        </form>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline" style="text-decoration: none;">Connexion</a>
                    <a href="{{ route('register') }}" class="btn btn-primary" style="text-decoration: none;">Inscription</a>
                @endauth
            </div>
        </header>

        <!-- Main Content -->
        <main>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                <div>
                    <h1 class="section-title">Mes Réservations</h1>
                    <p class="section-desc">Historique de vos demandes et accès aux ressources.</p>
                </div>
            </div>

            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Ressource</th>
                            <th>Date de début</th>
                            <th>Date de fin</th>
                            <th>Statut</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reservations as $reservation)
                            <tr>
                                <td>
                                    <div style="font-weight: 600;">
                                        {{ $reservation->resource->name ?? 'Ressource Inconnue' }}
                                    </div>
                                    <div style="font-size: 0.8rem; color: var(--color-text-muted);">
                                        {{ $reservation->resource->category->name ?? '-' }}
                                    </div>
                                </td>
                                <td>{{ \Carbon\Carbon::parse($reservation->start_date)->format('d/m/Y H:i') }}</td>
                                <td>{{ \Carbon\Carbon::parse($reservation->end_date)->format('d/m/Y H:i') }}</td>
                                <td>
                                    @php
                                        $statusClass = match ($reservation->status) {
                                            'approved' => 'available',
                                            'pending' => 'occupied',
                                            'rejected' => 'offline',
                                            default => 'occupied'
                                        };
                                        $statusLabel = match ($reservation->status) {
                                            'approved' => 'Approuvée',
                                            'pending' => 'En attente',
                                            'rejected' => 'Refusée',
                                            default => ucfirst($reservation->status)
                                        };
                                    @endphp
                                    <span class="status-badge {{ $statusClass }}"
                                        style="position: static; display: inline-flex;">
                                        {{ $statusLabel }}
                                    </span>
                                </td>
                                <td>
                                    @if($reservation->status === 'approved')
                                        <button class="btn btn-outline btn-sm">Accéder</button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align: center; padding: 3rem; color: var(--color-text-muted);">
                                    Vous n'avez aucune réservation pour le moment.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </main>
    </div>

</body>

</html>