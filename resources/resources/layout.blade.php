<nav>
    <a href="{{ route('resources.index') }}">Inventaire</a>
    <a href="{{ route('reservations.index') }}">Mes Réservations</a>

    @if(Auth::user()->role == 'manager' || Auth::user()->role == 'admin')
        <a href="{{ route('manager.validate') }}">Valider les demandes</a>
    @endif

    @if(Auth::user()->role == 'admin')
        <div class="admin-menu">
            <hr>
            <span>ZONE ADMIN</span>
            <a href="{{ route('admin.users') }}">Gérer Utilisateurs</a>
            <a href="{{ route('admin.stats') }}">Statistiques Globales</a>
        </div>
    @endif
</nav>