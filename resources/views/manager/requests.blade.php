<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gérer les Demandes - DataCenter</title>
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
        <header class="main-header">
            <a href="{{ route('home') }}" class="logo">DataCenter</a>
            <nav class="nav-links">
                <a href="{{ route('home') }}" class="nav-link">Catalogue</a>
                <a href="{{ route('reservations.index') }}" class="nav-link">Mes Réservations</a>
                @if(Auth::user()->role === 'admin' || Auth::user()->role === 'manager')
                    <a href="{{ route('dashboard') }}" class="nav-link">Dashboard</a>
                @endif
            </nav>
            <div class="auth-buttons">
                 <span class="btn btn-primary" style="background-color: var(--color-bg-subtle); color: var(--color-text-main); border-color: var(--color-border);">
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
                <h1 class="section-title">Demandes en Attente</h1>
                <p class="section-desc">Gérez les demandes de réservation des utilisateurs.</p>
            </div>

            @if(session('success'))
                <div style="background-color: rgba(34, 197, 94, 0.1); color: var(--color-success); padding: 1rem; border-radius: var(--radius-md); margin-bottom: 1.5rem; border: 1px solid var(--color-success);">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                 <div style="background-color: rgba(239, 68, 68, 0.1); color: var(--color-error); padding: 1rem; border-radius: var(--radius-md); margin-bottom: 1.5rem; border: 1px solid var(--color-error);">
                    {{ session('error') }}
                </div>
            @endif

            <div class="card" style="overflow-x: auto;">
                @if($pendingReservations->isEmpty())
                    <div style="text-align: center; padding: 2rem; color: var(--color-text-muted);">
                        <p>Aucune demande en attente actuellement.</p>
                    </div>
                @else
                    <table style="width: 100%; border-collapse: collapse; text-align: left;">
                        <thead>
                            <tr style="border-bottom: 1px solid var(--color-border);">
                                <th style="padding: 1rem; font-weight: 600; color: var(--color-text-muted);">Ressource</th>
                                <th style="padding: 1rem; font-weight: 600; color: var(--color-text-muted);">Demandeur</th>
                                <th style="padding: 1rem; font-weight: 600; color: var(--color-text-muted);">Période</th>
                                <th style="padding: 1rem; font-weight: 600; color: var(--color-text-muted);">Justification</th>
                                <th style="padding: 1rem; font-weight: 600; color: var(--color-text-muted);">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pendingReservations as $reservation)
                                <tr style="border-bottom: 1px solid var(--color-border);">
                                    <td style="padding: 1rem;">
                                        <div style="display: flex; align-items: center; gap: 0.75rem;">
                                            @if($reservation->resource->image_path)
                                                <img src="{{ asset($reservation->resource->image_path) }}" alt="" style="width: 40px; height: 40px; object-fit: cover; border-radius: var(--radius-sm);">
                                            @else
                                                <div style="width: 40px; height: 40px; background: var(--color-bg-subtle); border-radius: var(--radius-sm);"></div>
                                            @endif
                                            <div>
                                                <div style="font-weight: 500;">{{ $reservation->resource->name }}</div>
                                                <div style="font-size: 0.875rem; color: var(--color-text-muted);">{{ $reservation->resource->category->name }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td style="padding: 1rem;">
                                        <div style="font-weight: 500;">{{ $reservation->user->name }}</div>
                                        <div style="font-size: 0.875rem; color: var(--color-text-muted);">{{ $reservation->user->email }}</div>
                                    </td>
                                    <td style="padding: 1rem;">
                                        <div>Du {{ $reservation->start_date->format('d/m/Y H:i') }}</div>
                                        <div>Au {{ $reservation->end_date->format('d/m/Y H:i') }}</div>
                                    </td>
                                    <td style="padding: 1rem; max-width: 300px;">
                                        <p style="margin: 0; font-size: 0.95rem; line-height: 1.4;">{{ $reservation->justification }}</p>
                                    </td>
                                    <td style="padding: 1rem;">
                                        <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                                            
                                            <form action="{{ route('reservations.approve', $reservation) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <input type="text" name="admin_note" placeholder="Note admin (optionnel)" style="width: 100%; padding: 0.5rem; margin-bottom: 0.5rem; border: 1px solid var(--color-border); border-radius: var(--radius-sm); background: var(--color-bg-main); color: var(--color-text-main); font-size: 0.8rem;">
                                                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.5rem; font-size: 0.875rem;">Approuver</button>
                                            </form>

                                            <form action="{{ route('reservations.reject', $reservation) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <!-- We can reuse the same note input, but forms act independently. 
                                                     Ideally we would use JS to handle this better, but for now specific reject note 
                                                     needs its own input or we just reject without note if input is in other form.
                                                     Let's add a separate tiny input or just a button. 
                                                -->
                                                <button type="submit" class="btn btn-outline" style="width: 100%; padding: 0.5rem; font-size: 0.875rem; border-color: var(--color-error); color: var(--color-error);">Refuser</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </main>
    </div>
</body>
</html>