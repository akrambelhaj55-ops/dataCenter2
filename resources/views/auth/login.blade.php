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

    <style>
        :root {
            --color-primary: #2563eb;
            --color-primary-dark: #1d4ed8;
            --font-sans: 'Instrument Sans', sans-serif;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: var(--font-sans);
            height: 100vh;
            display: flex;
            overflow: hidden;
            background: white;
        }

        .login-container {
            display: flex;
            width: 100%;
            height: 100%;
        }

        /* Left Side - Image */
        .image-section {
            width: 50%;
            background: #000;
            position: relative;
            display: flex;
            align-items: flex-end;
            padding: 3rem;
            color: white;
            background-image: url("{{ asset('images/resources/lenovo.jpeg') }}");
            /* Fallback/Placeholder if uploaded not available, ideally use asset() if stored locally */
            background-size: cover;
            background-position: center;
        }

        .image-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(to bottom, rgba(0, 0, 0, 0.2) 0%, rgba(0, 0, 0, 0.8) 100%);
        }

        .image-content {
            position: relative;
            z-index: 2;
        }

        .image-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .image-desc {
            font-size: 1rem;
            opacity: 0.8;
            line-height: 1.5;
            max-width: 400px;
        }

        /* Right Side - Form */
        .form-section {
            width: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 2rem;
            position: relative;
        }

        .back-link {
            position: absolute;
            top: 2rem;
            left: 2rem;
            text-decoration: none;
            color: #666;
            font-size: 1.5rem;
        }

        .form-wrapper {
            width: 100%;
            max-width: 400px;
        }

        .brand-header {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 2rem;
            color: var(--color-primary);
            font-weight: 600;
            font-size: 1.1rem;
        }

        .brand-icon {
            background: var(--color-primary);
            color: white;
            padding: 4px;
            border-radius: 6px;
        }

        .page-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            color: #111;
        }

        .page-subtitle {
            color: #666;
            margin-bottom: 2.5rem;
        }

        .input-group {
            margin-bottom: 1.5rem;
        }

        .input-label {
            display: block;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
            color: #333;
            font-weight: 500;
        }

        .text-input {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1rem;
            background: #f9fafb;
            transition: all 0.2s;
        }

        .text-input:focus {
            outline: none;
            border-color: var(--color-primary);
            background: white;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .btn-primary {
            width: 100%;
            padding: 0.875rem;
            background: var(--color-primary);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn-primary:hover {
            background: var(--color-primary-dark);
        }

        .footer-link {
            text-align: center;
            margin-top: 1.5rem;
            font-size: 0.9rem;
            color: #666;
        }

        .footer-link a {
            color: var(--color-primary);
            text-decoration: none;
            font-weight: 500;
        }

        .footer-link a:hover {
            text-decoration: underline;
        }

        .copyright {
            position: absolute;
            bottom: 2rem;
            width: 100%;
            text-align: center;
            font-size: 0.75rem;
            color: #9ca3af;
        }
    </style>
</head>

<body>

    <div class="login-container">
        <!-- Left Section -->
        <div class="image-section">
            <div class="image-content">
                <h2 class="image-title">Gestion centralisée</h2>
                <p class="image-desc">Accédez à vos ressources informatiques en toute sécurité. Surveillance en temps
                    réel, gestion des VM et contrôle d'accès unifié.</p>
            </div>
        </div>

        <!-- Right Section -->
        <div class="form-section">
            <a href="/" class="back-link">&larr;</a>

            <div class="form-wrapper">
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
                    <div style="color: green; margin-bottom: 1rem;">{{ session('status') }}</div>
                @endif
                @if($errors->any())
                    <div style="color: red; margin-bottom: 1rem;">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="input-group">
                        <label class="input-label">Nom d'utilisateur</label>
                        <input type="email" name="email" class="text-input" placeholder="admin@example.com"
                            value="{{ old('email') }}" required autofocus>
                    </div>

                    <div class="input-group">
                        <label class="input-label">Mot de passe</label>
                        <input type="password" name="password" class="text-input" placeholder="•••••" required>
                    </div>

                    <button type="submit" class="btn-primary">
                        Se connecter
                    </button>

                    <div class="footer-link">
                        Pas encore de compte ? <a href="{{ route('register') }}">Créer un compte</a>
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