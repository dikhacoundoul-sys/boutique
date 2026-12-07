
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dija Beauty - Boutique beauté</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

<!-- NAVIGATION -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm py-3">
    <div class="container">

        <a class="navbar-brand text-dija fw-bold fs-3" href="{{ route('home') }}">
                <img
                    src="{{ asset('images/logo_beauty.png') }}"
                    alt="Dija Beauty"
                    class="logo-dija">
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarDija">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarDija">

             <ul class="navbar-nav mx-auto gap-lg-3">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}">
                        <i class="bi bi-house-door me-1"></i>
                        Accueil
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#produits">
                        <i class="bi bi-bag-heart me-1"></i>
                        Nos produits
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#categories">
                        <i class="bi bi-grid me-1"></i>
                        Catégories
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#apropos">
                        <i class="bi bi-info-circle me-1"></i>
                        À propos
                    </a>
                </li>
            </ul>
            <div class="d-flex gap-2 align-items-center mt-3 mt-lg-0">

                @guest
                    <a href="{{ route('login') }}"
                       class="btn btn-outline-secondary rounded-pill px-3">
                        Connexion
                    </a>

                    <a href="{{ route('register') }}" class="btn btn-dija">
                        Inscription
                    </a>
                @endguest

                @auth
                    <a href="{{ route('dashboard') }}"
                       class="btn btn-outline-secondary rounded-pill px-3">
                        Mon compte
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button type="submit" class="btn btn-dija">
                            Déconnexion
                        </button>
                    </form>
                @endauth

            </div>
        </div>
    </div>
</nav>

<!-- MESSAGE DE CONFIRMATION -->
@if(session('success'))
    <div class="container mt-3">
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}

            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    </div>
@endif

<!-- BANNIÈRE PRINCIPALE -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">

            <div class="col-lg-6">
                <span class="text-dija fw-semibold">
                    BIENVENUE CHEZ DIJA BEAUTY
                </span>

                <h1 class="display-4 fw-bold mt-3">
                    Révélez votre beauté naturelle
                </h1>

                <p class="lead mt-3">
                    Prenez soin de vous avec notre sélection de produits
                    de beauté et de soins adaptés à vos envies.
                </p>

                <a href="#produits" class="btn btn-dija mt-3">
                    Découvrir nos produits
                </a>
            </div>

            <div class="col-lg-6 mt-4 mt-lg-0">
                 <img
                    src="{{ asset('images/products/1.jpg') }}"
                    alt="Univers Dija Beauty"
                    class="img-fluid rounded-4">
            </div>

        </div>
    </div>
</section>

<!-- CATÉGORIES -->
<section class="py-5" id="categories">
    <div class="container">

        <div class="text-center mb-5">
            <span class="text-dija fw-semibold">NOS UNIVERS</span>
            <h2 class="mt-2">Explorez nos catégories</h2>
            <p class="text-muted">
                Trouvez les soins qui correspondent à vos besoins.
            </p>
        </div>
        <div class="row g-4">

            <div class="col-6 col-md-3">
                <div class="category-card text-center">
                    <div class="fs-1">
                        <i class="bi bi-handbag"></i>
                    </div>
                    <h5 class="mt-3">Mains</h5>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="category-card text-center">
                    <div class="fs-1">
                        <i class="bi bi-heart"></i>
                    </div>
                    <h5 class="mt-3">Lèvres</h5>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="category-card text-center">
                    <div class="fs-1">
                        <i class="bi bi-flower1"></i>
                    </div>
                    <h5 class="mt-3">Pieds</h5>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="category-card text-center">
                    <div class="fs-1">
                        <i class="bi bi-stars"></i>
                    </div>
                    <h5 class="mt-3">Soins</h5>
                </div>
                </div>
            </div> 
    </div>
</section>
<!-- PRODUITS -->
<section class="py-5 bg-white" id="produits">
    <div class="container">

        <div class="text-center mb-5">
            <span class="text-dija fw-semibold">NOTRE SÉLECTION</span>
            <h2 class="mt-2">Nos produits</h2>
            <p class="text-muted">
                Découvrez tous nos essentiels beauté.
            </p>
        </div>

        <div class="row g-4">

            @forelse($products as $product)

                <div class="col-6 col-md-4 col-lg-3">

                    <div class="product-card h-100">

                        @if($product->image)
                            <img
                                src="{{ asset($product->image) }}"
                                alt="{{ $product->name }}"
                                class="product-image">
                        @else
                            <div class="product-image d-flex align-items-center justify-content-center"
                                 style="background-color: #f9e9ee;">
                                <span style="font-size: 55px;"></span>
                            </div>
                        @endif

                        <div class="p-3">

                            <small class="text-muted">
                                {{ $product->category }}
                            </small>

                            <h5 class="mt-2">
                                {{ $product->name }}
                            </h5>

                            <p class="text-dija fw-bold mb-2">
                                {{ number_format((float) $product->price, 0, ',', ' ') }} FCFA
                            </p>

                            @if($product->stock > 0)
                                <small class="text-success">
                                    Disponible
                                </small>
                            @else
                                <small class="text-danger">
                                    Rupture de stock
                                </small>
                            @endif

                            <div class="mt-3">
                                <a href="{{ route('products.show', $product->slug) }}"
                                class="btn btn-dija w-100">
                                    Voir le produit
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <h5>Aucun produit disponible pour le moment.</h5>
                    <p class="text-muted">
                        Nos produits seront bientôt disponibles.
                    </p>
                </div>

            @endforelse

        </div>
    </div>
</section>
<!-- À PROPOS -->
<section class="about-section py-5" id="apropos">
    <div class="container">
        <div class="row align-items-center">

            <div class="col-lg-6 mb-4 mb-lg-0">
                <img
                    src="{{ asset('images/products/g.jpg') }}"
                    alt="Univers Dija Beauty"
                    class="img-fluid rounded-4">
            </div>

            <div class="col-lg-6">
                <span class="text-dija fw-semibold">NOTRE HISTOIRE</span>

                <h2 class="mt-3">
                    La beauté commence par prendre soin de soi.
                </h2>

                <p class="mt-3">
                    Dija Beauty vous accompagne dans votre routine beauté
                    avec une sélection de produits pour prendre soin de
                    vous au quotidien.
                </p>

                <a href="#produits" class="btn btn-dija mt-2">
                    Voir nos produits
                </a>
            </div>

        </div>
    </div>
</section>

<!-- PIED DE PAGE -->
<footer class="py-4 bg-white">
    <div class="container text-center">

        <h4 class="text-dija fw-bold">Dija Beauty</h4>

        <p class="text-muted mb-2">
            Votre beauté, notre passion.
        </p>

        <p class="small text-muted mb-0">
            © {{ date('Y') }} Dija Beauty. Tous droits réservés.
        </p>

    </div>
</footer>

</body>
</html>
