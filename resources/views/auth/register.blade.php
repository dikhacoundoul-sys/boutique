
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - Dija Beauty</title>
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
                <h1>Créer un compte</h1>
                <p class="text-muted">Rejoignez l'univers Dija Beauty</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register.store') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Nom</label>
                    <input type="text" name="name"
                        value="{{ old('name') }}"
                        class="form-control auth-input"
                        placeholder="Votre nom" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Prénom</label>
                    <input type="text" name="first_name"
                        value="{{ old('first_name') }}"
                        class="form-control auth-input"
                        placeholder="Votre prénom" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Téléphone</label>
                    <input type="tel" name="phone"
                        value="{{ old('phone') }}"
                        class="form-control auth-input"
                        placeholder="Votre numéro de téléphone">
                </div>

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
                        placeholder="Minimum 8 caractères" required>
                </div>

                <div class="mb-4">
                    <label class="form-label">Confirmer le mot de passe</label>
                    <input type="password" name="password_confirmation"
                        class="form-control auth-input"
                        placeholder="Confirmez votre mot de passe" required>
                </div>

                <button type="submit" class="btn btn-dija w-100">
                    Créer mon compte
                </button>
            </form>

            <div class="text-center mt-4">
                <p class="mb-2">Vous avez déjà un compte ?</p>
                <a href="{{ route('login') }}" class="auth-link">
                    Se connecter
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
