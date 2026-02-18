<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion - DataCenter OS</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body class="login-body">

    <div class="login-container">
        <!-- Left Section -->
        <div class="login-image-section" style="background-image: url('{{ asset('images/resources/lenovo.jpeg') }}');">
            <div class="login-image-overlay"></div>
            <div class="login-image-content">
                <h2 class="login-image-title">Gestion centralisée</h2>
                <p class="login-image-desc">Accédez à vos ressources informatiques en toute sécurité. Surveillance en
                    temps
                    réel, gestion des VM et contrôle d'accès unifié.</p>
            </div>
        </div>

        <!-- Right Section -->
        <div class="login-form-section">
            <a href="/" class="back-link">&larr;</a>

            <div class="login-form-wrapper">
                <div class="brand-header">
                    <span class="brand-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                        </svg>
                    </span>
                    DataCenter OS
                </div>

                <h1 class="page-title">Bienvenue</h1>
                <p class="page-subtitle">Veuillez saisir vos identifiants pour accéder au portail.</p>

                <!-- Error Session Status -->
                @if(session('status'))
                    <div style="color: var(--success); margin-bottom: 1rem;">{{ session('status') }}</div>
                @endif
                @if($errors->any())
                    <div style="color: var(--danger); margin-bottom: 1rem;">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">Nom d'utilisateur</label>
                        <input type="email" name="email" class="form-input" placeholder="admin@example.com"
                            value="{{ old('email') }}" required autofocus>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Mot de passe</label>
                        <input type="password" name="password" class="form-input" placeholder="•••••" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-full">
                        Se connecter
                    </button>

                    <div style="text-align: center; margin-top: 1.5rem; font-size: 0.9rem;">
                        Pas encore de compte ? <a href="{{ route('register') }}"
                            style="color: var(--primary-color); font-weight: 500;">Créer un compte</a>
                    </div>
                </form>
            </div>

            <div class="copyright">
                &copy; 2026 DataCenter Resources Manager. Tous droits réservés.
            </div>
        </div>
    </div>

</body>

</html>