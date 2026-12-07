
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Dija Beauty</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

<div class="auth-page">
    <div class="auth-container">

        <div class="auth-brand">
            <a href="{{ route('home') }}">🌸 Dija Beauty</a>
            <p>Votre beauté, notre passion.</p>
        </div>

        <div class="auth-card">

            <div class="text-center mb-4">
                <span class="auth-icon">♡</span>
                <h1>Bienvenue !</h1>
                <p class="text-muted">Connectez-vous à votre compte</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger">
                    @foreach ($errors->all() as $error)
                        <p class="mb-0">{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Adresse e-mail</label>
                    <input type="email" name="email"
                        value="{{ old('email') }}"
                        class="form-control auth-input"
                        placeholder="exemple@email.com" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Mot de passe</label>
                    <input type="password" name="password"
                        class="form-control auth-input"
                        placeholder="Votre mot de passe" required>
                </div>

                <div class="form-check mb-4">
                    <input type="checkbox" name="remember"
                        value="1" class="form-check-input" id="remember">
                    <label class="form-check-label" for="remember">
                        Se souvenir de moi
                    </label>
                </div>

                <button type="submit" class="btn btn-dija w-100">
                    Se connecter
                </button>
            </form>

            <div class="text-center mt-4">
                <p class="mb-2">Vous n'avez pas encore de compte ?</p>
                <a href="{{ route('register') }}" class="auth-link">
                    Créer un compte
                </a>
            </div>

            <div class="text-center mt-3">
                <a href="{{ route('home') }}" class="back-link">
                    ← Retour à la boutique
                </a>
            </div>

        </div>
    </div>
</div>

</body>
</html>
