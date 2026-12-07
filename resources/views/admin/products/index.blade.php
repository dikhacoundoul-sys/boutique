
@extends('layouts.app')

@section('content')
<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <span class="text-muted">Dija Beauty / Administration</span>
            <h1 class="fw-bold mt-2">Gestion des produits</h1>
            <p class="text-muted mb-0">Gère ton catalogue et les stocks.</p>
        </div>

        <a href="{{ route('admin.products.create') }}" class="btn btn-dija">
            + Ajouter un produit
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="admin-stat-card">
                <span>Total des produits</span>
                <h2>{{ $totalProducts }}</h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="admin-stat-card">
                <span>Produits disponibles</span>
                <h2>{{ $activeProducts }}</h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="admin-stat-card">
                <span>Ruptures de stock</span>
                <h2>{{ $outOfStock }}</h2>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            <h4 class="fw-bold mb-4">Catalogue des produits</h4>

            @if($products->count() > 0)

                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Photo</th>
                                <th>Produit</th>
                                <th>Catégorie</th>
                                <th>Prix</th>
                                <th>Stock</th>
                                <th>Disponibilité</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($products as $product)
                                <tr>
                                    <td>
                                        @if($product->image)
                                            <img
                                                src="{{ asset($product->image) }}"
                                                alt="{{ $product->name }}"
                                                class="admin-product-image"
                                            >
                                        @else
                                            <div class="admin-product-placeholder">🌸</div>
                                        @endif
                                    </td>

                                    <td class="fw-semibold">
                                        {{ $product->name }}
                                    </td>

                                    <td>{{ $product->category }}</td>

                                    <td class="fw-bold">
                                        {{ number_format((float) $product->price, 0, ',', ' ') }} FCFA
                                    </td>

                                    <td>{{ $product->stock }}</td>

                                    <td>
                                        @if($product->is_active && $product->stock > 0)
                                            <span class="badge bg-success">Disponible</span>
                                        @elseif($product->stock <= 0)
                                            <span class="badge bg-danger">Rupture</span>
                                        @else
                                            <span class="badge bg-secondary">Désactivé</span>
                                        @endif
                                    </td>

                                    <td>
                                        <div class="d-flex flex-column gap-2">
                                            <a href="{{ route('admin.products.edit', $product) }}"
                                               class="btn btn-sm btn-outline-secondary rounded-pill">
                                                Modifier
                                            </a>

                                            <form action="{{ route('admin.products.toggleStatus', $product) }}"
                                                  method="POST">
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                        class="btn btn-sm btn-outline-primary rounded-pill w-100">
                                                    {{ $product->is_active ? 'Désactiver' : 'Activer' }}
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $products->links() }}
                </div>

            @else
                <p class="text-center text-muted py-5">
                    Aucun produit enregistré.
                </p>
            @endif

        </div>
    </div>

</div>
@endsection
