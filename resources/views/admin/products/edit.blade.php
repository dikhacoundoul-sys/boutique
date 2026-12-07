
@extends('layouts.app')

@section('content')
<div class="container py-5">

    <div class="mb-4">
        <span class="text-muted">Administration / Produits</span>
        <h1 class="fw-bold mt-2">Modifier le produit</h1>
        <p class="text-muted">{{ $product->name }}</p>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4 p-md-5">

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.products.update', $product) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="row g-4">

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nom du produit *</label>
                        <input type="text" name="name"
                               class="form-control"
                               value="{{ old('name', $product->name) }}"
                               required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Catégorie *</label>
                        <input type="text" name="category"
                               class="form-control"
                               value="{{ old('category', $product->category) }}"
                               required>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea name="description"
                                  class="form-control"
                                  rows="4">{{ old('description', $product->description) }}</textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Prix en FCFA *</label>
                        <input type="number" name="price"
                               class="form-control"
                               value="{{ old('price', $product->price) }}"
                               min="0" step="1" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Quantité en stock *</label>
                        <input type="number" name="stock"
                               class="form-control"
                               value="{{ old('stock', $product->stock) }}"
                               min="0" required>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Photo actuelle</label>
                        @if($product->image)
                            <div class="mb-3">
                                <img src="{{ asset($product->image) }}"
                                     alt="{{ $product->name }}"
                                     class="admin-product-image"
                                     style="width:120px;height:120px;">
                            </div>
                        @else
                            <p class="text-muted">Aucune photo enregistrée.</p>
                        @endif

                        <label class="form-label fw-semibold">Choisir une nouvelle photo</label>
                        <input type="file" name="image"
                               class="form-control"
                               accept="image/*">
                    </div>

                </div>

                <div class="d-flex gap-2 flex-wrap mt-5">
                    <button type="submit" class="btn btn-dija">
                        Enregistrer les modifications
                    </button>

                    <a href="{{ route('admin.products.index') }}"
                       class="btn btn-outline-secondary rounded-pill">
                        Annuler
                    </a>
                </div>

            </form>

        </div>
    </div>
</div>
@endsection
