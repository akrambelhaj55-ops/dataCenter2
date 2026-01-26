<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestion Utilisateurs - DataCenter</title>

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
                <a href="{{ route('reservations.index') }}" class="nav-link">Mes Réservations</a>
                <a href="{{ route('dashboard') }}" class="nav-link">Dashboard</a>
            </nav>

            <div class="auth-buttons">
                <span class="btn btn-primary"
                    style="background-color: var(--color-bg-subtle); color: var(--color-text-main); border-color: var(--color-border);">
                    Admin
                </span>
            </div>
        </header>

        <!-- Main Content -->
        <main>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                <div>
                    <h1 class="section-title">Gestion des Utilisateurs</h1>
                    <p class="section-desc">Liste de tous les utilisateurs enregistrés et leur statut.</p>
                </div>
            </div>

            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Email</th>
                            <th>Rôle</th>
                            <th>Statut</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                            <tr>
                                <td style="font-weight: 600;">{{ $user->name }}</td>
                                <td style="color: var(--color-text-muted);">{{ $user->email }}</td>
                                <td>
                                    <span
                                        style="font-size: 0.8rem; padding: 2px 8px; background: var(--color-bg-subtle); border-radius: 4px; border: 1px solid var(--color-border);">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </td>
                                <td>
                                    @if($user->is_active)
                                        <span class="status-badge available"
                                            style="position: static; display: inline-flex;">Actif</span>
                                    @else
                                        <span class="status-badge offline"
                                            style="position: static; display: inline-flex;">Inactif</span>
                                    @endif
                                </td>
                                <td>
                                    <form action="{{ route('admin.users.toggle', $user) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-outline btn-sm"
                                            style="color: {{ $user->is_active ? 'var(--color-danger)' : 'var(--color-success)' }}; border-color: currentColor;">
                                            {{ $user->is_active ? 'Désactiver' : 'Activer' }}
                                        </button>
                                    </form>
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