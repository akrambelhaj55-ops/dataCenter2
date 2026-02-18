<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'DataCenter Manager')</title>
    <link rel="stylesheet" href="{{ asset('css/variables.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
    <div class="dashboard-grid">
        <aside class="sidebar">
            <div style="margin-bottom: 2rem; font-weight: bold; font-size: 1.25rem;">
                DC Manager
            </div>
            <nav>
                <ul>
                    @if(in_array(Auth::user()->role, ['admin', 'manager']))
                        <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    @endif
                    {{-- <li><a href="{{ route('resources.index') }}">Resources</a></li> --}}
                    {{-- @can('manage-users') --}}
                    {{-- <li><a href="{{ route('users.index') }}">Users</a></li> --}}
                    {{-- @endcan --}}
                </ul>
            </nav>
        </aside>

        <main class="main-content">
            <header>
                <h1>@yield('header')</h1>
                <div class="user-profile">
                    @auth
                        {{ Auth::user()->name }}
                        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                            @csrf
                            <button type="submit"
                                style="background:none; border:none; color: var(--color-text-muted); cursor: pointer;">(Logout)</button>
                        </form>
                    @else
                        Guest
                    @endauth
                </div>
            </header>

            <div id="flash-messages"></div>

            @yield('content')
        </main>
    </div>

    <script src="{{ asset('js/utils.js') }}"></script>
    <script src="{{ asset('js/reservations.js') }}"></script>
    <script src="{{ asset('js/main.js') }}" defer></script>
    @stack('scripts')
</body>

</html>