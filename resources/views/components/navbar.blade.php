<!-- resources/views/components/navbar.blade.php -->
<nav class="topnav">
  @auth
    <a href="{{ route('dashboard') }}">Tableau de bord</a>
    <a href="{{ route('reservations.index') }}">Réservations</a>
    @can('admin')
      <a href="{{ route('admin.index') }}">Admin</a>
    @endcan
    <form method="POST" action="{{ route('logout') }}" class="inline-form" aria-label="Déconnexion">
      @csrf
      <button type="submit" class="btn btn-secondary">Déconnexion</button>
    </form>
  @else
    <a href="{{ route('login') }}">Connexion</a>
    <a href="{{ route('register') }}">Créer un compte</a>
  @endauth
</nav>