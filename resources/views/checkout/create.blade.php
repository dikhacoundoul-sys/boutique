@extends('layouts.app')

@section('title', 'Livraison et paiement - Dija Beauty')

@section('content')

<div class="container py-5">

{{-- EN-TÊTE --}}
<div class="text-center mb-5">
    <span class="text-dija fw-semibold">DIJA BEAUTY</span>
    <h1 class="fw-bold mt-2">Finaliser ma commande</h1>
    <p class="text-muted">
        Encore quelques informations avant de confirmer votre commande.
    </p>
</div>

{{-- ERREURS --}}
@if($errors->any())
    <div class="alert alert-danger rounded-3">
        <strong>Veuillez vérifier les informations :</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-4">

    {{-- FORMULAIRE --}}
    <div class="col-lg-7">

        <div class="card border-0 shadow-sm rounded-4 p-4">

            <form method="POST" action="{{ route('checkout.store') }}">
                @csrf

                {{-- INFORMATIONS DE LIVRAISON --}}
                <h4 class="fw-bold mb-4">
                    <span class="text-dija">01.</span>
                    Informations de livraison
                </h4>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nom complet *</label>
                    <input
                        type="text"
                        name="customer_name"
                        class="form-control"
                        value="{{ old('customer_name', auth()->user()->name) }}"
                        placeholder="Votre nom complet"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Téléphone *</label>
                    <input
                        type="tel"
                        name="phone"
                        class="form-control"
                        value="{{ old('phone', auth()->user()->phone) }}"
                        placeholder="Exemple : 77 000 00 00"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Adresse de livraison *</label>
                    <input
                        type="text"
                        name="address"
                        class="form-control"
                        value="{{ old('address') }}"
                        placeholder="Quartier, rue, numéro..."
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Ville *</label>
                    <input
                        type="text"
                        name="city"
                        class="form-control"
                        value="{{ old('city') }}"
                        placeholder="Exemple : Dakar"
                        required>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Instructions complémentaires
                    </label>
                    <textarea
                        name="notes"
                        class="form-control"
                        rows="3"
                        placeholder="Un repère pour trouver votre adresse...">{{ old('notes') }}</textarea>
                </div>

                <hr class="my-4">

                {{-- MODE DE PAIEMENT --}}
                <h4 class="fw-bold mb-3">
                    <span class="text-dija">02.</span>
                    Mode de paiement
                </h4>

                <p class="text-muted mb-3">
                    Comment souhaitez-vous régler votre commande ?
                </p>

                {{-- WAVE EN LIGNE --}}
                <label class="payment-option d-flex align-items-center gap-3 p-3 rounded-3 mb-3">

                    <input
                        type="radio"
                        name="payment_method"
                        value="wave_simulation"
                        class="form-check-input"
                        {{ old('payment_method', 'wave_simulation') === 'wave_simulation' ? 'checked' : '' }}
                        required>

                    <div class="payment-wave-icon">
                        <img src="{{ asset('images/wave.png') }}"
                            alt="Logo Wave">
                    </div>
                    <div class="flex-grow-1">
                        <h6 class="fw-bold mb-1">
                            Wave en ligne
                        </h6>
                        <small class="text-muted">
                            Paiement depuis votre téléphone avant la livraison.
                        </small>
                    </div>

                    <span class="badge bg-warning text-dark"></span>

                </label>

                {{-- ESPÈCES À LA LIVRAISON --}}
                <label class="payment-option d-flex align-items-center gap-3 p-3 rounded-3 mb-3">

                    <input
                        type="radio"
                        name="payment_method"
                        value="cash_on_delivery"
                        class="form-check-input"
                        {{ old('payment_method') === 'cash_on_delivery' ? 'checked' : '' }}
                        required>

                    <div class="payment-method-icon cash-icon">
                        <i class="bi bi-cash-stack"></i>
                    </div>

                    <div class="flex-grow-1">
                        <h6 class="fw-bold mb-1">
                            Espèces à la livraison
                        </h6>
                        <small class="text-muted">
                            Payez directement le livreur à la réception.
                        </small>
                    </div>

                    <i class="bi bi-truck text-muted fs-4"></i>

                </label>

                {{-- WAVE AU LIVREUR --}}
                <label class="payment-option d-flex align-items-center gap-3 p-3 rounded-3 mb-3">

                    <input
                        type="radio"
                        name="payment_method"
                        value="wave_on_delivery"
                        class="form-check-input"
                        {{ old('payment_method') === 'wave_on_delivery' ? 'checked' : '' }}
                        required>

                    <div class="payment-wave-icon">
                        <img src="{{ asset('images/wave.png') }}"
                            alt="Logo Wave">
                    </div>

                    <div class="flex-grow-1">
                        <h6 class="fw-bold mb-1">
                            Wave à la livraison
                        </h6>
                        <small class="text-muted">
                            Effectuez le transfert Wave au livreur à la réception.
                        </small>
                    </div>

                    <i class="bi bi-truck text-muted fs-4"></i>

                </label>

                {{-- INFORMATIONS --}}
                <div id="payment-information" class="alert alert-info rounded-3 small">
                    <i class="bi bi-info-circle me-2"></i>
                    Le paiement Wave en ligne est actuellement en mode simulation.
                    Aucun argent réel ne sera débité.
                </div>

                {{-- VALIDATION --}}
                <button type="submit" class="btn btn-dija w-100 py-3 mt-3">
                    <i class="bi bi-check-circle me-2"></i>
                    Confirmer ma commande
                </button>

                <p class="text-muted text-center small mt-3 mb-0">
                    Votre commande sera enregistrée avec le moyen de paiement choisi.
                </p>

            </form>

        </div>

    </div>

    {{-- RÉSUMÉ DE LA COMMANDE --}}
    <div class="col-lg-5">

        <div class="card border-0 shadow-sm rounded-4 p-4">

            <h4 class="fw-bold mb-4">
                <i class="bi bi-bag-check me-2"></i>
                Résumé de ma commande
            </h4>

            @foreach($products as $product)

                @php
                    $quantity = $cart[$product->id]['quantity'];
                    $lineTotal = (float) $product->price * $quantity;
                @endphp

                <div class="d-flex align-items-center gap-3 mb-3">

                    <img
                        src="{{ asset($product->image) }}"
                        alt="{{ $product->name }}"
                        class="checkout-product-image">

                    <div class="flex-grow-1">
                        <h6 class="mb-1">{{ $product->name }}</h6>
                        <small class="text-muted">
                            Quantité : {{ $quantity }}
                        </small>
                    </div>

                    <strong>
                        {{ number_format($lineTotal, 0, ',', ' ') }} FCFA
                    </strong>

                </div>

            @endforeach

            <hr>

            <div class="d-flex justify-content-between mb-2">
                <span>Sous-total</span>
                <strong>
                    {{ number_format($subtotal, 0, ',', ' ') }} FCFA
                </strong>
            </div>

            <div class="d-flex justify-content-between mb-2">
                <span>Livraison</span>
                <strong>
                    {{ number_format($deliveryFee, 0, ',', ' ') }} FCFA
                </strong>
            </div>

            <hr>

            <div class="d-flex justify-content-between">
                <h5 class="fw-bold">Total</h5>
                <h5 class="text-dija fw-bold">
                    {{ number_format($total, 0, ',', ' ') }} FCFA
                </h5>
            </div>

            <div class="alert alert-light rounded-3 mt-4 mb-0">
                <small class="text-muted">
                    <i class="bi bi-shield-check me-1"></i>
                    Vous pourrez régler votre commande en ligne ou directement
                    auprès du livreur lors de la réception.
                </small>
            </div>

        </div>

    </div>

</div>

</div>

{{-- ADAPTATION DU MESSAGE SELON LE PAIEMENT --}}
<script> document.addEventListener('DOMContentLoaded', function () {      const paymentOptions = document.querySelectorAll(         'input[name="payment_method"]'     );      const information = document.getElementById('payment-information');      function updatePaymentInformation() {          const selected = document.querySelector(             'input[name="payment_method"]\:checked'         );          if (!selected) return;          if (selected.value === 'wave_simulation') {             information.className = 'alert alert-info rounded-3 small';             information.innerHTML =                 '\<i class="bi bi-info-circle me-2">\</i>' +                 'Le paiement Wave en ligne est actuellement en mode simulation. ' +                 'Aucun argent réel ne sera débité.';         }          if (selected.value === 'cash_on_delivery') {             information.className = 'alert alert-success rounded-3 small';             information.innerHTML =                 '\<i class="bi bi-cash-stack me-2">\</i>' +                 'Vous paierez en espèces directement au livreur ' +                 'lors de la réception de votre commande.';         }          if (selected.value === 'wave_on_delivery') {             information.className = 'alert alert-success rounded-3 small';             information.innerHTML =                 '\<i class="bi bi-phone me-2">\</i>' +                 'Vous effectuerez un transfert Wave au livreur ' +                 'lors de la réception de votre commande.';         }     }      paymentOptions.forEach(function (option) {         option.addEventListener('change', updatePaymentInformation);     });      updatePaymentInformation(); }); \</script>

@endsection
