<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - DataCenter</title>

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
                <a href="{{ route('home') }}" class="nav-link">Catalogue des Ressources</a>
                <a href="{{ route('reservations.index') }}" class="nav-link">Mes Réservations</a>
            </nav>

            <div class="auth-buttons">
                <span class="btn btn-primary"
                    style="background-color: var(--color-bg-subtle); color: var(--color-text-main); border-color: var(--color-border);">
                    {{ Auth::user()->name }} ({{ ucfirst(Auth::user()->role) }})
                </span>

                <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn btn-outline" style="border: none; color: var(--color-text-muted);">
                        Déconnexion
                    </button>
                </form>
            </div>
        </header>

        <!-- Main Content -->
        <main>
            <div style="margin-bottom: 2rem;">
                <h1 class="section-title">Tableau de Bord</h1>
                <p class="section-desc">Vue d'ensemble de l'activité du Data Center.</p>
            </div>

            <!-- Global Stats -->
            <div class="stats-grid">
                <div class="stat-card">
                    <span class="stat-label">Utilisateurs Totaux</span>
                    <span class="stat-value">{{ $stats['users_count'] }}</span>
                    <span class="stat-change positive">
                        Inscrits
                    </span>
                </div>
                <div class="stat-card">
                    <span class="stat-label">Ressources Totales</span>
                    <span class="stat-value">{{ $stats['resources_count'] }}</span>
                    <span class="stat-change">Actifs</span>
                </div>
                <div class="stat-card">
                    <span class="stat-label">Réservations Totales</span>
                    <span class="stat-value">{{ $stats['reservations_count'] }}</span>
                    <span class="stat-change positive">Historique complet</span>
                </div>
            </div>

            <!-- Graphs Section -->
            <div class="charts-grid">
                <!-- Resource Status Chart -->
                <div class="chart-card">
                    <h3 class="chart-title">État des Ressources</h3>
                    <div class="bar-chart">
                        <div class="chart-row">
                            <span class="chart-label">Disponible</span>
                            <div class="chart-bar-bg">
                                <div class="chart-bar-fill"
                                    style="width: {{ $stats['resources_count'] > 0 ? ($stats['resources_available'] / $stats['resources_count']) * 100 : 0 }}%; background-color: var(--color-success);">
                                </div>
                            </div>
                            <span class="chart-value">{{ $stats['resources_available'] }}</span>
                        </div>
                        <div class="chart-row">
                            <span class="chart-label">Occupé</span>
                            <div class="chart-bar-bg">
                                <div class="chart-bar-fill"
                                    style="width: {{ $stats['resources_count'] > 0 ? ($stats['resources_busy'] / $stats['resources_count']) * 100 : 0 }}%; background-color: var(--color-primary);">
                                </div>
                            </div>
                            <span class="chart-value">{{ $stats['resources_busy'] }}</span>
                        </div>
                        <div class="chart-row">
                            <span class="chart-label">Maintenance</span>
                            <div class="chart-bar-bg">
                                <div class="chart-bar-fill"
                                    style="width: {{ $stats['resources_count'] > 0 ? ($stats['resources_maintenance'] / $stats['resources_count']) * 100 : 0 }}%; background-color: var(--color-warning);">
                                </div>
                            </div>
                            <span class="chart-value">{{ $stats['resources_maintenance'] }}</span>
                        </div>
                    </div>
                </div>

                <!-- User Roles Chart -->
                <div class="chart-card">
                    <h3 class="chart-title">Répartition des Utilisateurs</h3>
                    <div class="bar-chart">
                        <div class="chart-row">
                            <span class="chart-label">Utilisateurs</span>
                            <div class="chart-bar-bg">
                                <div class="chart-bar-fill"
                                    style="width: {{ $stats['users_count'] > 0 ? ($stats['users_normal'] / $stats['users_count']) * 100 : 0 }}%; background-color: var(--color-primary-dark);">
                                </div>
                            </div>
                            <span class="chart-value">{{ $stats['users_normal'] }}</span>
                        </div>
                        <div class="chart-row">
                            <span class="chart-label">Managers</span>
                            <div class="chart-bar-bg">
                                <div class="chart-bar-fill"
                                    style="width: {{ $stats['users_count'] > 0 ? ($stats['users_managers'] / $stats['users_count']) * 100 : 0 }}%; background-color: var(--color-primary);">
                                </div>
                            </div>
                            <span class="chart-value">{{ $stats['users_managers'] }}</span>
                        </div>
                        <div class="chart-row">
                            <span class="chart-label">Admins</span>
                            <div class="chart-bar-bg">
                                <div class="chart-bar-fill"
                                    style="width: {{ $stats['users_count'] > 0 ? ($stats['users_admins'] / $stats['users_count']) * 100 : 0 }}%; background-color: var(--color-text-main);">
                                </div>
                            </div>
                            <span class="chart-value">{{ $stats['users_admins'] }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Admin Links -->
            @if(Auth::user()->role === 'admin' || Auth::user()->role === 'manager')
                <h2 class="section-title">Administration</h2>
                <div style="margin-top: 1.5rem; display: flex; gap: 1rem; flex-wrap: wrap;">
                    <a href="{{ route('manager.requests') }}" class="btn btn-primary">Gérer les Demandes
                        ({{ \App\Models\Reservation::where('status', 'pending')->count() }})</a>
                    @if(Auth::user()->role === 'admin')
                        <a href="{{ route('admin.users') }}" class="btn btn-outline">Gérer les Utilisateurs</a>
                        <a href="{{ route('admin.stats') }}" class="btn btn-outline">Statistiques Détaillées</a>
                    @endif
                </div>
            @endif
        </main>
    </div>

</body>

</html>