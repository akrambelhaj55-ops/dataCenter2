<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nouvelle Réservation - DataCenter</title>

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
                @auth
                    <div style="display: flex; gap: 1rem; align-items: center;">
                        <span class="btn btn-outline">{{ Auth::user()->name }}</span>
                    </div>
                @endauth
            </div>
        </header>

        <!-- Main Content -->
        <main style="max-width: 600px; margin: 0 auto;">
            <div style="margin-bottom: 2rem;">
                <h1 class="section-title">Nouvelle Réservation</h1>
                <p class="section-desc">Vous êtes sur le point de réserver : <strong>{{ $resource->name }}</strong></p>
            </div>

            @if ($errors->any())
                <div class="alert alert-error"
                    style="background: #fff5f5; color: var(--color-danger); padding: 1rem; border-radius: var(--radius-lg); margin-bottom: 1.5rem; border: 1px solid #fed7d7;">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card" style="padding: 2rem;">
                <form action="{{ route('reservations.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="resource_id" value="{{ $resource->id }}">

                    <div style="margin-bottom: 1.5rem;">
                        <label for="start_date" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Date de
                            début</label>
                        <input type="datetime-local" id="start_date" name="start_date" required
                            style="width: 100%; padding: 0.75rem; border: 1px solid var(--color-border); border-radius: var(--radius-md); background: var(--color-bg-main); color: var(--color-text-main);">
                    </div>

                    <div style="margin-bottom: 1.5rem;">
                        <label for="end_date" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Date de
                            fin</label>
                        <input type="datetime-local" id="end_date" name="end_date" required
                            style="width: 100%; padding: 0.75rem; border: 1px solid var(--color-border); border-radius: var(--radius-md); background: var(--color-bg-main); color: var(--color-text-main);">
                    </div>

                    <div style="margin-bottom: 2rem;">
                        <label for="justification"
                            style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Justification de la
                            demande</label>
                        <textarea id="justification" name="justification" rows="4" required
                            placeholder="Veuillez expliquer pourquoi vous avez besoin de cette ressource..."
                            style="width: 100%; padding: 0.75rem; border: 1px solid var(--color-border); border-radius: var(--radius-md); background: var(--color-bg-main); color: var(--color-text-main); font-family: inherit;"></textarea>
                    </div>

                    <div style="display: flex; gap: 1rem; justify-content: flex-end;">
                        <a href="{{ route('resources.index') }}" class="btn btn-outline">Annuler</a>
                        <button type="submit" class="btn btn-primary">Confirmer la demande</button>
                    </div>
                </form>
            </div>
        </main>
    </div>

</body>

</html>