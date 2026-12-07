
@extends('layouts.app')

@section('title', 'Mon panier - Dija Beauty')

@section('content')

<div class="container py-5">

    <h1 class="mb-4"> <i class="bi bi-cart"></i> Mon panier</h1>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if($products->isEmpty())

        <div class="text-center py-5">
            <h3>Votre panier est vide</h3>
            <p class="text-muted">Découvrez nos produits de beauté.</p>

            <a href="{{ route('home') }}" class="btn btn-dija">
                Découvrir les produits
            </a>
        </div>

    @else

        @php
            $total = 0;
        @endphp

        <div class="row g-4">

            <div class="col-lg-8">

                @foreach($products as $product)

                    @php
                        $quantity = $cart[$product->id]['quantity'];
                        $subtotal = $product->price * $quantity;
                        $total += $subtotal;
                    @endphp

                    <div class="card border-0 shadow-sm rounded-4 mb-3">
                        <div class="card-body">

                            <div class="row align-items-center g-3">

                                <div class="col-4 col-md-3">
                                    @if($product->image)
                                        <img
                                            src="{{ asset($product->image) }}"
                                            alt="{{ $product->name }}"
                                            class="cart-product-image">
                                    @else
                                        <div class="cart-product-placeholder">
                                            
                                        </div>
                                    @endif
                                </div>

                                <div class="col-8 col-md-9">

                                    <h5>{{ $product->name }}</h5>

                                    <p class="text-dija fw-bold">
                                        {{ number_format((float) $product->price, 0, ',', ' ') }} FCFA
                                    </p>

                                    <form method="POST"
                                          action="{{ route('cart.update', $product) }}"
                                          class="d-flex align-items-center gap-2 flex-wrap">
                                        @csrf
                                        @method('PATCH')

                                        <label>Quantité :</label>

                                        <input
                                            type="number"
                                            name="quantity"
                                            value="{{ $quantity }}"
                                            min="1"
                                            max="{{ $product->stock }}"
                                            class="form-control"
                                            style="width: 85px">

                                        <button type="submit"
                                                class="btn btn-outline-secondary btn-sm">
                                            Modifier
                                        </button>
                                    </form>

                                    <p class="mt-2 mb-2">
                                        Sous-total :
                                        <strong>
                                            {{ number_format((float) $subtotal, 0, ',', ' ') }} FCFA
                                        </strong>
                                    </p>

                                    <form method="POST"
                                          action="{{ route('cart.remove', $product) }}">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-link text-danger p-0">
                                            Supprimer
                                        </button>
                                    </form>

                                </div>
                            </div>

                        </div>
                    </div>

                @endforeach

            </div>

            <div class="col-lg-4">

                <div class="card border-0 shadow-sm rounded-4 p-4">

                    <h4>Résumé de la commande</h4>

                    <hr>
                    <div class="d-flex justify-content-between">
                        <span>Total</span>

                        <strong class="text-dija">
                            {{ number_format((float) $total, 0, ',', ' ') }} FCFA
                        </strong>
                    </div>

                     <a href="{{ route('checkout.create') }}" class="btn btn-dija w-100 mt-4">
                        Valider ma commande
                    </a>

                    <small class="text-muted mt-2">
                        La validation des commandes sera activée à la prochaine étape.
                    </small>

                </div>

            </div>

        </div>

    @endif

</div>
@endsection
