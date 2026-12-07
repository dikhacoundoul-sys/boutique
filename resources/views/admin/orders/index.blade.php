@extends('layouts.app')

@section('content')
<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <span class="text-muted">Dija Beauty / Administration</span>
            <h1 class="fw-bold mt-2">Gestion des commandes</h1>
            <p class="text-muted mb-0">
                Consulte et suis les commandes de tes clientes.
            </p>
        </div>

        <a href="{{ route('home') }}" class="btn btn-outline-secondary rounded-pill">
            Retour à la boutique
        </a>
    </div>

    {{-- Statistiques --}}
    <div class="row g-3 mb-4">

        <div class="col-md-3 col-sm-6">
            <div class="admin-stat-card">
                <span>Total des commandes</span>
                <h2>{{ $totalOrders }}</h2>
                <small>Toutes les commandes</small>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="admin-stat-card">
                <span>En attente</span>
                <h2>{{ $pendingOrders }}</h2>
                <small>À traiter</small>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="admin-stat-card">
                <span>En préparation</span>
                <h2>{{ $preparingOrders }}</h2>
                <small>Commandes en cours</small>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="admin-stat-card">
                <span>Livrées</span>
                <h2>{{ $deliveredOrders }}</h2>
                <small>Commandes terminées</small>
            </div>
        </div>

    </div>

    {{-- Messages --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Veuillez corriger les erreurs suivantes :</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Tableau des commandes --}}
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            <h4 class="fw-bold mb-4">Liste des commandes</h4>

            @if($orders->count() > 0)

                <div class="table-responsive">
                    <table class="table align-middle">

                        <thead>
                            <tr>
                                <th>Commande</th>
                                <th>Cliente</th>
                                <th>Téléphone</th>
                                <th>Date</th>
                                <th>Montant</th>
                                <th>Statut</th>
                                <th>Gestion</th>
                                <th>Livraison</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($orders as $order)

                                <tr>
                                    {{-- Numéro de commande --}}
                                    <td class="fw-semibold">
                                        {{ $order->order_number }}
                                    </td>

                                    {{-- Cliente --}}
                                    <td>
                                        {{ $order->customer_name }}
                                    </td>

                                    {{-- Téléphone cliente --}}
                                    <td>
                                        {{ $order->phone }}
                                    </td>

                                    {{-- Date --}}
                                    <td>
                                        {{ $order->created_at->format('d/m/Y H:i') }}
                                    </td>

                                    {{-- Montant --}}
                                    <td class="fw-bold">
                                        {{ number_format((float) $order->total, 0, ',', ' ') }} FCFA
                                    </td>

                                    {{-- Statut de la commande --}}
                                    <td>
                                        @if($order->status === 'en_attente')
                                            <span class="badge bg-warning text-dark">En attente</span>
                                        @elseif($order->status === 'confirmee')
                                            <span class="badge bg-info text-dark">Confirmée</span>
                                        @elseif($order->status === 'en_preparation')
                                            <span class="badge bg-info text-dark">En préparation</span>
                                        @elseif($order->status === 'expediee')
                                            <span class="badge bg-primary">Expédiée</span>
                                        @elseif($order->status === 'livree')
                                            <span class="badge bg-success">Livrée</span>
                                        @elseif($order->status === 'annulee')
                                            <span class="badge bg-danger">Annulée</span>
                                        @else
                                            <span class="badge bg-secondary">{{ $order->status }}</span>
                                        @endif
                                    </td>

                                    {{-- Gestion de la commande --}}
                                    <td style="min-width: 170px;">

                                        <a href="{{ route('orders.show', $order->id) }}"
                                           class="btn btn-sm btn-outline-secondary rounded-pill mb-2">
                                            Voir
                                        </a>

                                        <form action="{{ route('admin.orders.updateStatus', $order->id) }}"
                                              method="POST">

                                            @csrf
                                            @method('PATCH')

                                            <select name="status"
                                                    class="form-select form-select-sm mb-2">

                                                <option value="en_attente" @selected($order->status === 'en_attente')>
                                                    En attente
                                                </option>

                                                <option value="confirmee" @selected($order->status === 'confirmee')>
                                                    Confirmée
                                                </option>

                                                <option value="en_preparation" @selected($order->status === 'en_preparation')>
                                                    En préparation
                                                </option>

                                                <option value="expediee" @selected($order->status === 'expediee')>
                                                    Expédiée
                                                </option>

                                                <option value="livree" @selected($order->status === 'livree')>
                                                    Livrée
                                                </option>

                                                <option value="annulee" @selected($order->status === 'annulee')>
                                                    Annulée
                                                </option>

                                            </select>

                                            <button type="submit" class="btn btn-sm btn-dija">
                                                Enregistrer
                                            </button>

                                        </form>
                                    </td>

                                    {{-- Gestion de la livraison --}}
                                    <td style="min-width: 250px;">

                                        <form action="{{ route('admin.orders.updateDelivery', $order->id) }}"
                                              method="POST">

                                            @csrf
                                            @method('PATCH')

                                            <div class="mb-2">
                                                <label class="form-label small fw-semibold">
                                                    Statut de livraison
                                                </label>

                                                <select name="delivery_status"
                                                        class="form-select form-select-sm">

                                                    <option value="non_assignee"
                                                        @selected($order->delivery_status === 'non_assignee')>
                                                        Non assignée
                                                    </option>

                                                    <option value="assignee"
                                                        @selected($order->delivery_status === 'assignee')>
                                                        Livreur assigné
                                                    </option>

                                                    <option value="en_cours"
                                                        @selected($order->delivery_status === 'en_cours')>
                                                        En cours
                                                    </option>

                                                    <option value="livree"
                                                        @selected($order->delivery_status === 'livree')>
                                                        Livrée
                                                    </option>

                                                    <option value="echec"
                                                        @selected($order->delivery_status === 'echec')>
                                                        Échec
                                                    </option>

                                                </select>
                                            </div>

                                            <div class="mb-2">
                                                <label class="form-label small fw-semibold">
                                                    Nom du livreur
                                                </label>

                                                <input type="text"
                                                       name="delivery_person"
                                                       class="form-control form-control-sm"
                                                       value="{{ $order->delivery_person }}"
                                                       placeholder="Nom du livreur">
                                            </div>

                                            <div class="mb-2">
                                                <label class="form-label small fw-semibold">
                                                    Téléphone du livreur
                                                </label>

                                                <input type="text"
                                                       name="delivery_phone"
                                                       class="form-control form-control-sm"
                                                       value="{{ $order->delivery_phone }}"
                                                       placeholder="Téléphone du livreur">
                                            </div>

                                            <button type="submit"
                                                    class="btn btn-sm btn-success w-100">
                                                Enregistrer la livraison
                                            </button>

                                        </form>

                                        {{-- Date de livraison --}}
                                        @if($order->delivered_at)
                                            <small class="text-success d-block mt-2">
                                                <strong>Livrée le :</strong>
                                                {{ $order->delivered_at->format('d/m/Y à H:i') }}
                                            </small>
                                        @endif

                                    </td>

                                </tr>

                            @endforeach
                        </tbody>

                    </table>
                </div>

                {{-- Pagination --}}
                <div class="mt-3">
                    {{ $orders->links() }}
                </div>

            @else

                <div class="text-center py-5">
                    <h5>Aucune commande pour le moment</h5>
                    <p class="text-muted mb-0">
                        Les commandes des clientes apparaîtront ici.
                    </p>
                </div>

            @endif

        </div>
    </div>

</div>
@endsection