<!-- resources/views/layouts/app.blade.php -->
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>@yield('title', 'Data Center Manager')</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
  <header class="topbar" role="banner" aria-label="Barre supérieure">
    <div class="brand">DC Manager</div>
    <x-navbar />
  </header>

  <div class="layout">
    <aside class="sidebar" role="navigation" aria-label="Navigation latérale">
      <ul>
        <li><a href="{{ route('guest.home') }}">Accueil</a></li>
        <li><a href="{{ route('resources.index') }}">Ressources</a></li>
        @auth
          <li><a href="{{ route('reservations.index') }}">Mes demandes</a></li>
          @can('responsable')
            <li><a href="{{ route('responsable.index') }}">Responsable</a></li>
            <li><a href="{{ route('responsable.requests') }}">Demandes reçues</a></li>
          @endcan
          @can('admin')
            <li><a href="{{ route('admin.index') }}">Administration</a></li>
            <li><a href="{{ route('admin.stats') }}">Statistiques</a></li>
            <li><a href="{{ route('admin.maintenance') }}">Maintenance</a></li>
          @endcan
        @endauth
      </ul>
    </aside>

    <main class="content" role="main">
      @if(session('success'))
        <x-alert type="success" :message="session('success')" />
      @endif
      @if(session('error'))
        <x-alert type="error" :message="session('error')" />
      @endif

      @yield('content')
    </main>
  </div>

  <footer class="footer" role="contentinfo">
    <small>&copy; {{ date('Y') }} Data Center Manager</small>
  </footer>

  <script src="{{ asset('js/app.js') }}" defer></script>
  @stack('scripts')
</body>
</html>