<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dija Beauty')</title>

    @vite(['resources/js/app.js', 'resources/css/app.css'])
</head>

<body>

    {{-- BARRE DE NAVIGATION --}}
    <nav class="navbar navbar-expand-lg bg-white shadow-sm py-3">
        <div class="container">

            {{-- Logo Dija Beauty --}}
            <a class="navbar-brand" href="{{ route('home') }}">
                <img
                    src="{{ asset('images/logo_beauty.png') }}"
                    alt="Dija Beauty"
                    class="logo-dija">
            </a>

            {{-- Bouton menu mobile --}}
            <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarDija"
                aria-controls="navbarDija"
                aria-expanded="false"
                aria-label="Ouvrir le menu">

                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarDija">

                <div class="navbar-nav ms-auto align-items-lg-center gap-3">

                    {{-- ACCUEIL --}}
                    <a class="nav-link d-flex align-items-center gap-2"
                       href="{{ route('home') }}">
                        <i class="bi bi-house-door"></i>
                        Accueil
                    </a>

                    @auth

                        {{-- MENU ADMINISTRATRICE --}}
                        @if(auth()->user()->role === 'admin')

                            <a href="{{ route('admin.dashboard') }}"
                               class="nav-link d-flex align-items-center gap-2">
                                <i class="bi bi-speedometer2"></i>
                                Administration
                            </a>

                            <a href="{{ route('admin.products.index') }}"
                               class="nav-link d-flex align-items-center gap-2">
                                <i class="bi bi-box-seam"></i>
                                    Produits
                            </a>

                            <a href="{{ route('admin.customers.index') }}"
                               class="nav-link d-flex align-items-center gap-2">
                                <i class="bi bi-people"></i>
                                    Clientes
                            </a>

                        @else

                            {{-- MENU CLIENTE --}}
                            <a href="{{ route('dashboard') }}"
                               class="nav-link d-flex align-items-center gap-2">
                                <i class="bi bi-person-circle"></i>
                                    Compte
                            </a>

                        @endif

                        {{-- NOTIFICATIONS --}}
                        @php
                            $unreadNotificationsCount = auth()->user()
                                ->unreadNotifications()
                                ->count();
                        @endphp

                        <a href="{{ route('notifications.index') }}"
                           class="nav-link d-flex align-items-center gap-2 position-relative">

                            <span class="position-relative">
                                <i class="bi bi-bell"></i>

                                @if($unreadNotificationsCount > 0)
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger notification-counter">
                                        {{ $unreadNotificationsCount }}
                                    </span>
                                @endif
                            </span>

                            Notifications
                        </a>

                        {{-- DÉCONNEXION --}}
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <button type="submit"
                                    class="btn btn-outline-secondary rounded-pill px-3 d-flex align-items-center gap-2">

                                <i class="bi bi-box-arrow-right"></i>
                                Déconnexion

                            </button>
                        </form>

                    @else

                        {{-- UTILISATEUR NON CONNECTÉ --}}
                        <a class="nav-link d-flex align-items-center gap-2"
                           href="{{ route('login') }}">
                            <i class="bi bi-box-arrow-in-right"></i>
                            Connexion
                        </a>

                        <a class="btn btn-dija rounded-pill px-4 d-flex align-items-center gap-2"
                           href="{{ route('register') }}">
                            <i class="bi bi-person-plus"></i>
                            Inscription
                        </a>

                    @endauth

                    {{-- PANIER --}}
                    @php
                        $cartCount = array_sum(
                            array_column(session()->get('cart', []), 'quantity')
                        );
                    @endphp

                    <a class="nav-link d-flex align-items-center gap-2 position-relative"
                       href="{{ route('cart.index') }}">

                        <span class="position-relative">
                            <i class="bi bi-bag"></i>

                            @if($cartCount > 0)
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger notification-counter">
                                    {{ $cartCount }}
                                </span>
                            @endif
                        </span>
                            Panier
                    </a>

                </div>
            </div>
        </div>
    </nav>

    {{-- CONTENU DES PAGES --}}
    <main>
        @yield('content')
    </main>

    {{-- PIED DE PAGE --}}
    <footer class="text-center py-4 mt-5">
        <p class="mb-0">
            © {{ date('Y') }} Dija Beauty. Tous droits réservés.
        </p>
    </footer>

</body>
</html>
