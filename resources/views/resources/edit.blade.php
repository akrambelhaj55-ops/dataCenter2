<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Modifier Matériel - DataCenter</title>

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
                    {{ Auth::user()->name }}
                </span>
            </div>
        </header>

        <!-- Main Content -->
        <main style="max-width: 600px; margin: 0 auto;">
            <div style="margin-bottom: 2rem;">
                <h1 class="section-title">Modifier : {{ $resource->name }}</h1>
                <p class="section-desc">Mettez à jour les informations de cet équipement.</p>
            </div>

            @if($errors->any())
                <div class="alert"
                    style="background: #fff5f5; color: var(--color-danger); padding: 1rem; border-radius: var(--radius-lg); margin-bottom: 1.5rem; border: 1px solid #fed7d7;">
                    <ul style="list-style: disc; padding-left: 1.5rem;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('resources.update', $resource) }}" method="POST" class="filters-card"
                style="padding: 2rem;">
                @csrf
                @method('PUT')

                <div class="filter-group" style="margin-bottom: 1.5rem;">
                    <label class="filter-label" style="font-weight: 500;">Nom de la Ressource</label>
                    <input type="text" name="name" class="search-input"
                        style="width: 100%; border: 1px solid var(--color-border);"
                        value="{{ old('name', $resource->name) }}" required>
                </div>

                <div class="filter-group" style="margin-bottom: 1.5rem;">
                    <label class="filter-label" style="font-weight: 500;">Catégorie</label>
                    <select name="category_id" class="filter-select" style="width: 100%;" required>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $resource->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-group" style="margin-bottom: 1.5rem;">
                    <label class="filter-label" style="font-weight: 500;">Emplacement</label>
                    <input type="text" name="location" class="search-input"
                        style="width: 100%; border: 1px solid var(--color-border);"
                        value="{{ old('location', $resource->location) }}" required>
                </div>

                <div class="filter-group" style="margin-bottom: 1.5rem;">
                    <label class="filter-label" style="font-weight: 500;">Spécifications (Texte ou JSON)</label>
                    <textarea name="specifications" class="search-input"
                        style="width: 100%; border: 1px solid var(--color-border); min-height: 100px;">{{ old('specifications', $resource->specifications) }}</textarea>
                </div>

                <div class="filter-group" style="margin-bottom: 2rem;">
                    <label class="filter-label" style="font-weight: 500;">Statut</label>
                    <select name="status" class="filter-select" style="width: 100%;" required>
                        <option value="available" {{ old('status', $resource->status) == 'available' ? 'selected' : '' }}>
                            Disponible</option>
                        <option value="occupied" {{ old('status', $resource->status) == 'occupied' ? 'selected' : '' }}>
                            Occupé</option>
                        <option value="maintenance" {{ old('status', $resource->status) == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                        <option value="offline" {{ old('status', $resource->status) == 'offline' ? 'selected' : '' }}>Hors
                            Ligne</option>
                    </select>
                </div>

                <div style="display: flex; gap: 1rem; justify-content: flex-end;">
                    <a href="{{ route('resources.index') }}" class="btn btn-outline">Annuler</a>
                    <button type="submit" class="btn btn-primary">Mettre à jour</button>
                </div>
            </form>
        </main>
    </div>

</body>

</html>