
@extends('layouts.app')

@section('content')
<div class="container py-5">

    <div class="mb-4">
        <span class="text-muted">Dija Beauty / Administration</span>
        <h1 class="fw-bold mt-2">Gestion des clientes</h1>
        <p class="text-muted">Consulte les comptes des clientes inscrites.</p>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="admin-stat-card">
                <span>Total des clientes</span>
                <h2>{{ $totalCustomers }}</h2>
            </div>
        </div>

        <div class="col-md-6">
            <div class="admin-stat-card">
                <span>Clientes ayant déjà commandé</span>
                <h2>{{ $customersWithOrders }}</h2>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            <h4 class="fw-bold mb-4">Liste des clientes</h4>

            @if($customers->count() > 0)

                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th>Prénom</th>
                                <th>E-mail</th>
                                <th>Téléphone</th>
                                <th>Commandes</th>
                                <th>Inscription</th>
                                <th>Détails</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($customers as $customer)
                                <tr>
                                    <td>{{ $customer->name }}</td>
                                    <td>{{ $customer->first_name }}</td>
                                    <td>{{ $customer->email }}</td>
                                    <td>{{ $customer->phone ?? 'Non renseigné' }}</td>
                                    <td>
                                        <span class="badge bg-light text-dark">
                                            {{ $customer->orders_count }}
                                        </span>
                                    </td>
                                    <td>{{ $customer->created_at->format('d/m/Y') }}</td>
                                    <td>
                                        <a href="{{ route('admin.customers.show', $customer) }}"
                                           class="btn btn-sm btn-outline-secondary rounded-pill">
                                            Voir le profil
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $customers->links() }}
                </div>

            @else
                <div class="text-center py-5">
                    <h5>Aucune cliente inscrite</h5>
                    <p class="text-muted">Les nouvelles inscriptions apparaîtront ici.</p>
                </div>
            @endif

        </div>
    </div>

</div>
@endsection
