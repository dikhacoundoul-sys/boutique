
@extends('layouts.app')

@section('content')
<div class="container py-5">

    <div class="mb-4">
        <span class="text-muted">Administration / Produits</span>
        <h1 class="fw-bold mt-2">Ajouter un produit</h1>
        <p class="text-muted">Remplis les informations du nouvel article.</p>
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

            <form action="{{ route('admin.products.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <div class="row g-4">

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nom du produit *</label>
                        <input type="text" name="name"
                               class="form-control"
                               value="{{ old('name') }}"
                               placeholder="Exemple : Crème hydratante"
                               required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Catégorie *</label>
                        <input type="text" name="category"
                               class="form-control"
                               value="{{ old('category') }}"
                               placeholder="Exemple : Soins du visage"
                               required>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea name="description"
                                  class="form-control"
                                  rows="4"
                                  placeholder="Décris ton produit...">{{ old('description') }}</textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Prix en FCFA *</label>
                        <input type="number" name="price"
                               class="form-control"
                               value="{{ old('price') }}"
                               min="0" step="1" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Quantité en stock *</label>
                        <input type="number" name="stock"
                               class="form-control"
                               value="{{ old('stock', 0) }}"
                               min="0" required>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Photo du produit</label>
                        <input type="file" name="image"
                               class="form-control"
                               accept="image/*">
                        <small class="text-muted">
                            Formats image acceptés, maximum 2 Mo.
                        </small>
                    </div>

                </div>

                <div class="d-flex gap-2 flex-wrap mt-5">
                    <button type="submit" class="btn btn-dija">
                        Enregistrer le produit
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
