
@extends('layouts.app')

@section('title', 'Mon compte - Dija Beauty')

@section('content')

<div class="container py-5">

    {{-- MESSAGE DE SUCCÈS --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-4">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- EN-TÊTE DU COMPTE --}}
    <div class="dashboard-welcome mb-5">
        <span class="text-dija fw-semibold">MON ESPACE PERSONNEL</span>

        <h1 class="mt-2">
            Bonjour {{ $user->first_name ?: $user->name }} ! 
        </h1>

        <p class="mb-0">
            Bienvenue dans votre espace client Dija Beauty.
            Retrouvez ici vos informations et vos commandes.
        </p>
    </div>

    <div class="row g-4">

        {{-- MENU CLIENT --}}
        <div class="col-lg-4">

            <div class="card border-0 shadow-sm rounded-4 p-4 h-100">

                <div class="text-center mb-4">

                    <div class="dashboard-avatar mx-auto mb-3">
                        {{ strtoupper(substr($user->first_name ?: $user->name, 0, 1)) }}
                    </div>

                    <h4>
                        {{ $user->first_name ?: $user->name }}
                    </h4>

                    <p class="text-muted mb-0">
                        Cliente Dija Beauty
                    </p>

                </div>

                <hr>

                <h5 class="mb-3">Mes informations</h5>

                <div class="mb-3">
                    <small class="text-muted">Nom</small>
                    <p class="fw-semibold mb-0">
                        {{ $user->name }}
                    </p>
                </div>

                <div class="mb-3">
                    <small class="text-muted">Prénom</small>
                    <p class="fw-semibold mb-0">
                        {{ $user->first_name ?: 'Non renseigné' }}
                    </p>
                </div>

                <div class="mb-3">
                    <small class="text-muted">Adresse e-mail</small>
                    <p class="fw-semibold mb-0">
                        {{ $user->email }}
                    </p>
                </div>

                <div class="mb-3">
                    <small class="text-muted">Téléphone</small>
                    <p class="fw-semibold mb-0">
                        {{ $user->phone ?: 'Non renseigné' }}
                    </p>
                </div>

                <hr>

                <a href="{{ route('home') }}"
                   class="btn btn-outline-secondary rounded-pill w-100 mb-3">
                    Continuer mes achats
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit" class="btn btn-dija w-100">
                        Se déconnecter
                    </button>
                </form>

            </div>

        </div>

        {{-- CONTENU PRINCIPAL --}}
        <div class="col-lg-8">

            {{-- STATISTIQUES --}}
            <div class="row g-3 mb-4">

                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                        <span class="text-muted">Nombre de commandes</span>

                        <h2 class="text-dija mt-2 mb-0">
                            {{ $orders->count() }}
                        </h2>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                        <span class="text-muted">Commandes en attente</span>

                        <h2 class="text-dija mt-2 mb-0">
                            {{ $orders->where('status', 'en_attente')->count() }}
                        </h2>
                    </div>
                </div>

            </div>

            {{-- HISTORIQUE DES COMMANDES --}}
            <div class="card border-0 shadow-sm rounded-4 p-4">

                <div class="mb-4">
                    <h3>Mes commandes</h3>

                    <p class="text-muted mb-0">
                        Retrouvez toutes vos commandes Dija Beauty.
                    </p>
                </div>

                @forelse($orders as $order)

                    <div class="order-card rounded-4 p-3 mb-4">

                        {{-- INFORMATIONS DE LA COMMANDE --}}
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                            <div>
                                <h5 class="mb-1">
                                    {{ $order->order_number }}
                                </h5>

                                <small class="text-muted">
                                    {{ $order->created_at->format('d/m/Y à H:i') }}
                                </small>
                            </div>

                            @php
                                $statusLabels = [
                                    'en_attente' => 'En attente',
                                    'confirmee' => 'Confirmée',
                                    'en_preparation' => 'En préparation',
                                    'expediee' => 'Expédiée',
                                    'livree' => 'Livrée',
                                    'annulee' => 'Annulée',
                                ];

                                $statusColors = [
                                    'en_attente' => 'warning',
                                    'confirmee' => 'info',
                                    'en_preparation' => 'primary',
                                    'expediee' => 'info',
                                    'livree' => 'success',
                                    'annulee' => 'danger',
                                ];
                            @endphp

                            <span class="badge text-bg-{{ $statusColors[$order->status] ?? 'secondary' }} rounded-pill p-2">
                                {{ $statusLabels[$order->status] ?? ucfirst(str_replace('_', ' ', $order->status)) }}
                            </span>

                        </div>

                        <hr>

                        {{-- PRODUITS COMMANDÉS --}}
                        @foreach($order->items as $item)

                            <div class="d-flex justify-content-between align-items-center gap-3 mb-3">

                                <div>
                                    <strong>{{ $item->product_name }}</strong>

                                    <br>

                                    <small class="text-muted">
                                        Quantité : {{ $item->quantity }}
                                    </small>
                                </div>

                                <strong class="text-nowrap">
                                    {{ number_format((float) $item->subtotal, 0, ',', ' ') }} FCFA
                                </strong>

                            </div>

                        @endforeach

                        <hr>

                        {{-- TOTAL --}}
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-semibold">
                                Total de la commande
                            </span>

                            <h5 class="text-dija mb-0">
                                {{ number_format((float) $order->total, 0, ',', ' ') }} FCFA
                            </h5>
                        </div>

                        <div class="mt-3">
                            <small class="text-muted">
                                Paiement :
                                {{ ucfirst(str_replace('_', ' ', $order->payment_status)) }}
                            </small>
                        </div>
                            <div class="mt-3">
                                <a href="{{ route('orders.show', $order->id) }}"
                                class="btn btn-outline-secondary btn-sm rounded-pill">
                                    Voir les détails
                                </a>
                            </div>
                    </div>

                @empty

                    <div class="text-center py-5">

                        <div style="font-size: 55px;"></div>

                        <h4 class="mt-3">
                            Aucune commande pour le moment
                        </h4>

                        <p class="text-muted">
                            Vous n'avez pas encore passé de commande.
                            Découvrez nos produits de beauté !
                        </p>

                        <a href="{{ route('home') }}" class="btn btn-dija mt-2">
                            Découvrir les produits
                        </a>

                    </div>

                @endforelse

            </div>

        </div>

    </div>

</div>

@endsection
