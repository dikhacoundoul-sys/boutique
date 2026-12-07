
@extends('layouts.app')

@section('content')
<div class="container py-5">

    <div class="mb-4">
        <a href="{{ route('admin.customers.index') }}"
           class="text-decoration-none text-muted">
            ← Retour aux clientes
        </a>

        <h1 class="fw-bold mt-3">Profil de la cliente</h1>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">

            <h4 class="fw-bold mb-3">
                {{ $customer->first_name }} {{ $customer->name }}
            </h4>

            <div class="row g-3">
                <div class="col-md-6">
                    <span class="text-muted">Adresse e-mail</span>
                    <p class="fw-semibold">{{ $customer->email }}</p>
                </div>

                <div class="col-md-6">
                    <span class="text-muted">Téléphone</span>
                    <p class="fw-semibold">
                        {{ $customer->phone ?? 'Non renseigné' }}
                    </p>
                </div>

                <div class="col-md-6">
                    <span class="text-muted">Date d'inscription</span>
                    <p class="fw-semibold">
                        {{ $customer->created_at->format('d/m/Y') }}
                    </p>
                </div>

                <div class="col-md-6">
                    <span class="text-muted">Nombre de commandes</span>
                    <p class="fw-semibold">{{ $customer->orders->count() }}</p>
                </div>
            </div>

        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            <h4 class="fw-bold mb-4">Historique des commandes</h4>

            @forelse($customer->orders as $order)

                <div class="border rounded-3 p-3 mb-3">

                    <div class="d-flex justify-content-between flex-wrap gap-2">
                        <strong>{{ $order->order_number }}</strong>

                        <span class="text-muted">
                            {{ $order->created_at->format('d/m/Y H:i') }}
                        </span>
                    </div>

                    <p class="mt-2 mb-1">
                        Montant :
                        <strong>
                            {{ number_format((float) $order->total, 0, ',', ' ') }} FCFA
                        </strong>
                    </p>

                    <p class="mb-2">
                        Statut : {{ str_replace('_', ' ', $order->status) }}
                    </p>

                    <p class="text-muted small mb-0">
                        {{ $order->items->count() }} ligne(s) de produit
                    </p>

                </div>

            @empty
                <p class="text-muted text-center py-4">
                    Cette cliente n'a pas encore passé de commande.
                </p>
            @endforelse

        </div>
    </div>

</div>
@endsection
