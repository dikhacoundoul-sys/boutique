 
@extends('layouts.app')

@section('content')
<div class="container py-5">

    {{-- En-tête --}}
    <div class="mb-5">
        <span class="text-muted">
            <i class="bi bi-house-door"></i> Dija Beauty / Administration
        </span>

        <h1 class="fw-bold mt-2">
            <i class="bi bi-speedometer2 me-2"></i>
            Bonjour Aminata !
        </h1>

        <p class="text-muted">
            Bienvenue dans ton espace de gestion Dija Beauty.
        </p>
    </div>

    {{-- Statistiques --}}
    <div class="row g-4 mb-5">

        <div class="col-md-3 col-sm-6">
            <a href="{{ route('admin.orders.index') }}" class="text-decoration-none">
                <div class="admin-stat-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <span>Commandes</span>
                        <i class="bi bi-cart-check fs-3"></i>
                    </div>
                    <h2>{{ $totalOrders }}</h2>
                    <small>Voir les commandes <i class="bi bi-arrow-right"></i></small>
                </div>
            </a>
        </div>

        <div class="col-md-3 col-sm-6">
            <a href="{{ route('admin.orders.index') }}" class="text-decoration-none">
                <div class="admin-stat-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <span>En attente</span>
                        <i class="bi bi-clock-history fs-3"></i>
                    </div>
                    <h2>{{ $pendingOrders }}</h2>
                    <small>Commandes à traiter <i class="bi bi-arrow-right"></i></small>
                </div>
            </a>
        </div>

        <div class="col-md-3 col-sm-6">
            <a href="{{ route('admin.products.index') }}" class="text-decoration-none">
                <div class="admin-stat-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <span>Produits</span>
                        <i class="bi bi-box-seam fs-3"></i>
                    </div>
                    <h2>{{ $totalProducts }}</h2>
                    <small>Gérer le catalogue <i class="bi bi-arrow-right"></i></small>
                </div>
            </a>
        </div>

        <div class="col-md-3 col-sm-6">
            <a href="{{ route('admin.customers.index') }}" class="text-decoration-none">
                <div class="admin-stat-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <span>Clientes</span>
                        <i class="bi bi-people fs-3"></i>
                    </div>
                    <h2>{{ $totalCustomers }}</h2>
                    <small>Voir les clientes <i class="bi bi-arrow-right"></i></small>
                </div>
            </a>
        </div>

    </div>

    {{-- Accès rapides --}}
    <h4 class="fw-bold mb-3">
        <i class="bi bi-grid me-2"></i>Accès rapides
    </h4>

    <div class="row g-3 mb-5">

        <div class="col-md-4">
            <a href="{{ route('admin.orders.index') }}" class="admin-quick-link">
                <span><i class="bi bi-cart-check"></i></span>
                <div>
                    <strong>Commandes</strong>
                    <small>Suivre et traiter les commandes</small>
                </div>
                <i class="bi bi-arrow-right ms-auto"></i>
            </a>
        </div>

        <div class="col-md-4">
            <a href="{{ route('admin.products.index') }}" class="admin-quick-link">
                <span><i class="bi bi-bag-heart"></i></span>
                <div>
                    <strong>Produits</strong>
                    <small>Ajouter et modifier les articles</small>
                </div>
                <i class="bi bi-arrow-right ms-auto"></i>
            </a>
        </div>

        <div class="col-md-4">
            <a href="{{ route('admin.customers.index') }}" class="admin-quick-link">
                <span><i class="bi bi-people"></i></span>
                <div>
                    <strong>Clientes</strong>
                    <small>Consulter les comptes clients</small>
                </div>
                <i class="bi bi-arrow-right ms-auto"></i>
            </a>
        </div>

    </div>

    {{-- Dernières commandes --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold mb-0">
                    <i class="bi bi-receipt me-2"></i>Dernières commandes
                </h4>

                <a href="{{ route('admin.orders.index') }}" class="text-decoration-none">
                    Tout voir <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            @forelse($latestOrders as $order)
                <div class="admin-list-item">

                    <div>
                        <strong>
                            <i class="bi bi-bag me-1"></i>
                            {{ $order->order_number }}
                        </strong>

                        <p class="text-muted small mb-0">
                            {{ $order->customer_name }}
                            · {{ $order->created_at->format('d/m/Y') }}
                        </p>
                    </div>

                    <div class="text-end">
                        <strong>
                            {{ number_format((float) $order->total, 0, ',', ' ') }} FCFA
                        </strong>

                        <p class="small text-muted mb-0">
                            {{ str_replace('_', ' ', $order->status) }}
                        </p>
                    </div>

                </div>
            @empty
                <p class="text-muted text-center py-3">
                    <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                    Aucune commande enregistrée.
                </p>
            @endforelse

        </div>
    </div>

    {{-- Derniers produits --}}
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold mb-0">
                    <i class="bi bi-box-seam me-2"></i>Derniers produits ajoutés
                </h4>

                <a href="{{ route('admin.products.index') }}" class="text-decoration-none">
                    Tout voir <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            @forelse($recentProducts as $product)
                <div class="admin-list-item">

                    <div class="d-flex align-items-center gap-3">

                        @if($product->image)
                            <img src="{{ asset($product->image) }}"
                                 class="admin-product-image"
                                 alt="{{ $product->name }}">
                        @else
                            <div class="admin-product-placeholder">
                                <i class="bi bi-flower1"></i>
                            </div>
                        @endif

                        <div>
                            <strong>{{ $product->name }}</strong>
                            <p class="text-muted small mb-0">
                                <i class="bi bi-box me-1"></i>
                                Stock : {{ $product->stock }}
                            </p>
                        </div>

                    </div>

                    <strong>
                        {{ number_format((float) $product->price, 0, ',', ' ') }} FCFA
                    </strong>

                </div>
            @empty
                <p class="text-muted text-center py-3">
                    <i class="bi bi-box-seam fs-3 d-block mb-2"></i>
                    Aucun produit enregistré.
                </p>
            @endforelse

        </div>
    </div>

</div>
@endsection