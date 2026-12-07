
@extends('layouts.app')

@section('title', 'Paiement Wave - Dija Beauty')

@section('content')

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-6">

            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">

                <div class="text-center p-4" style="background: #1dc8a0; color: white;">

                    <div class="payment-wave-icon mx-auto mb-3"
                         style="background: white; color: #1dc8a0; width: 65px; height: 65px; font-size: 32px;">
                        W
                    </div>

                    <h2 class="fw-bold">Wave</h2>

                    <p class="mb-0">
                        Paiement mobile - Simulation
                    </p>

                </div>

                <div class="card-body p-4 p-md-5">

                    <div class="text-center mb-4">

                        <p class="text-muted mb-1">
                            Montant de votre commande
                        </p>

                        <h1 class="fw-bold text-dija">
                            {{ number_format($order->total, 0, ',', ' ') }} FCFA
                        </h1>

                    </div>

                    <hr>

                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Commande</span>
                        <strong>{{ $order->order_number }}</strong>
                    </div>

                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Cliente</span>
                        <strong>{{ $order->customer_name }}</strong>
                    </div>

                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Téléphone</span>
                        <strong>{{ $order->phone }}</strong>
                    </div>

                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Statut du paiement</span>
                        <span class="badge bg-warning text-dark">
                            Non payé
                        </span>
                    </div>

                    <div class="alert alert-info rounded-3 mt-4">
                        <strong>Mode simulation</strong>

                        <p class="mb-0 mt-2 small">
                            Cette page reproduit un parcours de paiement Wave
                            à des fins de test. Aucun transfert d'argent réel
                            ne sera effectué.
                        </p>
                    </div>

                    <form method="POST"
                          action="{{ route('payment.wave.confirm', $order->id) }}">

                        @csrf

                        <button type="submit"
                                class="btn btn-dija w-100 py-3">

                            Confirmer le paiement simulé

                        </button>

                    </form>

                    <a href="{{ route('orders.show', $order->id) }}"
                       class="btn btn-outline-secondary w-100 rounded-pill mt-3">

                        Retour aux détails de la commande

                    </a>

                </div>

            </div>

            <p class="text-center text-muted small mt-3">
                Dija Beauty  - Environnement de test
            </p>

        </div>

    </div>

</div>

@endsection
