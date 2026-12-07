
@extends('layouts.app')

@section('content')
<div class="container py-5">

    <div class="mb-4">
        <a href="{{ route('home') }}" class="text-dija text-decoration-none">
            ← Retour à l'accueil
        </a>
    </div>

    <div class="row align-items-center g-5">

        {{-- Photo du produit --}}
        <div class="col-md-6">
            <div class="product-detail-image">
                @if($product->image && file_exists(public_path($product->image)))
                    <img
                        src="{{ asset($product->image) }}"
                        alt="{{ $product->name }}">
                @else
                    <div class="product-detail-placeholder">
                    </div>
                @endif
            </div>
        </div>

        {{-- Informations du produit --}}
        <div class="col-md-6">

            <span class="badge rounded-pill bg-dija text-dark px-3 py-2 mb-3">
                {{ $product->category }}
            </span>

            <h1 class="mb-3">{{ $product->name }}</h1>

            <h3 class="text-dija fw-bold mb-4">
                {{ number_format((float) $product->price, 0, ',', ' ') }} FCFA
            </h3>

            <div class="product-description mb-4">
                <h5>Description</h5>

                <p>
                    {{ $product->description ?: 'Découvrez ce produit de beauté de notre collection Dija Beauty.' }}
                </p>
            </div>

            <div class="mb-4">
                @if($product->stock > 0)
                    <span class="text-success fw-semibold">
                        ✓ Disponible
                    </span>
                    <p class="text-muted small mt-1">
                        {{ $product->stock }} unité(s) en stock
                    </p>
                @else
                    <span class="text-danger fw-semibold">
                        Rupture de stock
                    </span>
                @endif
            </div>

            <div class="mt-4 d-flex gap-2 flex-wrap">
            @if($product->stock > 0)
                <form method="POST" action="{{ route('cart.add', $product) }}">
                    @csrf
                    <button type="submit" class="btn btn-dija">
                      <i class="bi bi-cart-plus"></i> Ajouter au panier
                    </button>
                </form>
            @endif
            <a href="{{ route('home') }}" class="btn btn-outline-secondary rounded-pill">
                Continuer mes achats
            </a>

        </div>

        </div>
    </div>
</div>
@endsection
