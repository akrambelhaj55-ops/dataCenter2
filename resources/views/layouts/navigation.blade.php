<nav class="navbar">
    <div class="container navbar-container">
        <div class="navbar-left">
            <div class="shrink-0 flex items-center">
                <a href="{{ route('resources.index') }}">
                    <x-application-logo class="logo" />
                </a>
            </div>

            <div class="hidden sm:flex navbar-links">
                <x-nav-link :href="route('resources.index')" :active="request()->routeIs('resources.index')">
                    {{ __('Matériel') }}
                </x-nav-link>

                @if(Auth::user()->role === 'manager')
                    <x-nav-link :href="route('manager.requests')" :active="request()->routeIs('manager.requests')">
                        {{ __('Demandes à valider') }}
                    </x-nav-link>
                @endif

                @if(Auth::user()->role === 'admin')
                    <x-nav-link :href="route('admin.stats')" :active="request()->routeIs('admin.stats')">
                        {{ __('Statistiques') }}
                    </x-nav-link>
                @endif
            </div>
        </div>

        <div class="hidden sm:flex navbar-right">
            <x-dropdown align="right" width="48">
                <x-slot name="trigger">
                    <button class="dropdown-trigger">
                        <div>{{ Auth::user()->name }} ({{ Auth::user()->role }})</div>
                        <div class="ms-1">
                            <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                    clip-rule="evenodd" />
                            </svg>
                        </div>
                    </button>
                </x-slot>

                <x-slot name="content">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-dropdown-link :href="route('logout')"
                            onclick="event.preventDefault(); this.closest('form').submit();">
                            {{ __('Déconnexion') }}
                        </x-dropdown-link>
                    </form>
                </x-slot>
            </x-dropdown>
        </div>

        <!-- Hamburger -->
        <div class="-me-2 flex items-center sm:hidden">
            <button data-toggle="mobile-menu"
                class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                    <path class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 6h16M4 12h16M4 18h16" />
                    <path class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div data-role="mobile-menu" class="hidden sm:hidden mobile-menu">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('resources.index')" :active="request()->routeIs('resources.index')">
                {{ __('Resources') }}
            </x-responsive-nav-link>
            <!-- Add other responsive links here if needed -->
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')" onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>