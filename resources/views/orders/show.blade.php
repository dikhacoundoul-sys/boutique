@extends('layouts.app')

@section('title', 'Détails de ma commande - Dija Beauty')

@section('content')

<div class="container py-5">

    <div class="mb-4">
        <a href="{{ route('dashboard') }}"
           class="text-dija text-decoration-none">
            ← Retour à mon compte
        </a>
    </div>

    <div class="text-center mb-5">
        <span class="text-dija fw-semibold">DIJA BEAUTY</span>
        <h1 class="mt-2">Détails de ma commande</h1>
        <p class="text-muted">
            Retrouvez toutes les informations de votre achat.
        </p>
    </div>

    {{-- INFORMATIONS GÉNÉRALES --}}
    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

            <div>
                <small class="text-muted">Numéro de commande</small>
                <h4 class="mb-1">{{ $order->order_number }}</h4>

                <small class="text-muted">
                    Passée le {{ $order->created_at->format('d/m/Y à H:i') }}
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

            <span class="badge text-bg-{{ $statusColors[$order->status] ?? 'secondary' }} rounded-pill p-3">
                {{ $statusLabels[$order->status] ?? ucfirst(str_replace('_', ' ', $order->status)) }}
            </span>

        </div>

    </div>

    {{-- SUIVI DE LIVRAISON --}}
    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">
            <div>
                <span class="text-dija fw-semibold">DIJA BEAUTY</span>
                <h4 class="fw-bold mt-2 mb-1">Suivi de ma livraison</h4>
                <p class="text-muted mb-0">
                    Consultez l'évolution de votre livraison.
                </p>
            </div>

            @php
                $deliveryLabels = [
                    'non_assignee' => 'En attente d’un livreur',
                    'assignee' => 'Livreur assigné',
                    'en_cours' => 'Livraison en cours',
                    'livree' => 'Livraison effectuée',
                    'echec' => 'Échec de la livraison',
                ];

                $deliveryColors = [
                    'non_assignee' => 'secondary',
                    'assignee' => 'info',
                    'en_cours' => 'primary',
                    'livree' => 'success',
                    'echec' => 'danger',
                ];

                $deliveryStatus = $order->delivery_status ?? 'non_assignee';
            @endphp

            <span class="badge text-bg-{{ $deliveryColors[$deliveryStatus] ?? 'secondary' }} rounded-pill p-3">
                {{ $deliveryLabels[$deliveryStatus] ?? 'Non renseigné' }}
            </span>
        </div>

        <hr>

        {{-- Informations du livreur --}}
        @if($order->delivery_person || $order->delivery_phone)

            <h6 class="fw-bold mb-3">Informations du livreur</h6>

            @if($order->delivery_person)
                <div class="mb-3">
                    <small class="text-muted">Nom du livreur</small>
                    <p class="fw-semibold mb-0">
                        {{ $order->delivery_person }}
                    </p>
                </div>
            @endif

            @if($order->delivery_phone)
                <div class="mb-3">
                    <small class="text-muted">Téléphone du livreur</small>
                    <p class="fw-semibold mb-0">
                        <a href="tel:{{ $order->delivery_phone }}"
                           class="text-dija text-decoration-none">
                            {{ $order->delivery_phone }}
                        </a>
                    </p>
                </div>
            @endif

        @else

            <div class="text-center py-3">
                <p class="text-muted mb-0">
                    Aucun livreur n'a encore été attribué à votre commande.
                </p>
                <small class="text-muted">
                    Les informations seront affichées dès qu'un livreur sera désigné.
                </small>
            </div>

        @endif

        {{-- Date de livraison --}}
        @if($order->delivered_at)

            <hr>

            <div class="alert alert-success mb-0">
                <strong>✓ Votre commande a été livrée !</strong>
                <p class="mb-0 mt-1">
                    Date de livraison :
                    {{ $order->delivered_at->format('d/m/Y à H:i') }}
                </p>
            </div>

        @elseif($deliveryStatus === 'en_cours')

            <div class="alert alert-info mt-3 mb-0">
                Votre commande est actuellement en cours de livraison.
            </div>

        @elseif($deliveryStatus === 'echec')

            <div class="alert alert-danger mt-3 mb-0">
                La livraison n'a pas abouti. Veuillez contacter notre service client.
            </div>

        @endif

    </div>

    <div class="row g-4">

        {{-- PRODUITS COMMANDÉS --}}
        <div class="col-lg-7">

            <div class="card border-0 shadow-sm rounded-4 p-4 h-100">

                <h4 class="mb-4">Produits commandés</h4>

                @foreach($order->items as $item)

                    <div class="d-flex justify-content-between align-items-center gap-3 mb-4">

                        <div>
                            <h6 class="mb-1">
                                {{ $item->product_name }}
                            </h6>

                            <small class="text-muted">
                                {{ number_format((float) $item->unit_price, 0, ',', ' ') }} FCFA ×
                                {{ $item->quantity }}
                            </small>
                        </div>

                        <strong class="text-nowrap">
                            {{ number_format((float) $item->subtotal, 0, ',', ' ') }} FCFA
                        </strong>

                    </div>

                @endforeach

                <hr>

                <div class="d-flex justify-content-between mb-2">
                    <span>Sous-total</span>
                    <strong>
                        {{ number_format((float) $order->subtotal, 0, ',', ' ') }} FCFA
                    </strong>
                </div>

                <div class="d-flex justify-content-between mb-2">
                    <span>Frais de livraison</span>
                    <strong>
                        {{ number_format((float) $order->delivery_fee, 0, ',', ' ') }} FCFA
                    </strong>
                </div>

                <hr>

                <div class="d-flex justify-content-between align-items-center">
                    <h5>Total</h5>

                    <h4 class="text-dija">
                        {{ number_format((float) $order->total, 0, ',', ' ') }} FCFA
                    </h4>
                </div>

            </div>

        </div>

        {{-- LIVRAISON ET PAIEMENT --}}
        <div class="col-lg-5">

            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">

                <h4 class="mb-4">Adresse de livraison</h4>

                <div class="mb-3">
                    <small class="text-muted">Nom complet</small>
                    <p class="fw-semibold mb-0">
                        {{ $order->customer_name }}
                    </p>
                </div>

                <div class="mb-3">
                    <small class="text-muted">Téléphone</small>
                    <p class="fw-semibold mb-0">
                        {{ $order->phone }}
                    </p>
                </div>

                <div class="mb-3">
                    <small class="text-muted">Adresse</small>
                    <p class="fw-semibold mb-0">
                        {{ $order->address }}
                    </p>
                </div>

                <div class="mb-3">
                    <small class="text-muted">Ville</small>
                    <p class="fw-semibold mb-0">
                        {{ $order->city }}
                    </p>
                </div>

                <div>
                    <small class="text-muted">Instructions complémentaires</small>
                    <p class="mb-0">
                        {{ $order->notes ?: 'Aucune instruction' }}
                    </p>
                </div>

            </div>

            {{-- PAIEMENT --}}
            <div class="card border-0 shadow-sm rounded-4 p-4">

                <h4 class="mb-3">Paiement</h4>

                <p class="mb-2">
                    <strong>État :</strong>
                    {{ ucfirst(str_replace('_', ' ', $order->payment_status)) }}
                </p>

                <p class="mb-0">
                    <strong>Moyen :</strong>
                    {{ $order->payment_method ?: 'Non défini' }}
                </p>

                <small class="text-muted d-block mt-3">
                    Le paiement sera organisé séparément.
                </small>

            </div>

        </div>

    </div>

</div>

@endsection