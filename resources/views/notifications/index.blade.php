 @extends('layouts.app')

@section('title', 'Mes notifications - Dija Beauty')

@section('content')
<div class="container py-5">

    {{-- En-tête --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="fw-bold mb-2">
                <i class="bi bi-bell me-2"></i>Mes notifications
            </h1>
            <p class="text-muted mb-0">
                Retrouvez ici les informations concernant vos commandes,
                paiements et livraisons.
            </p>
        </div>

        @if($unreadCount > 0)
            <form action="{{ route('notifications.readAll') }}" method="POST">
                @csrf
                @method('PATCH')

                <button type="submit" class="btn btn-outline-secondary rounded-pill px-4">
                    <i class="bi bi-check2-all me-2"></i>
                    Tout marquer comme lu
                </button>
            </form>
        @endif
    </div>

    {{-- Messages de confirmation --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-3" role="alert">
            <i class="bi bi-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Résumé --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4 d-flex justify-content-between align-items-center">
            <div>
                <h5 class="fw-bold mb-1">
                    <i class="bi bi-inbox me-2"></i>Centre de notifications
                </h5>
                <p class="text-muted mb-0 small">
                    Vous êtes informée de l'évolution de vos commandes.
                </p>
            </div>

            <div class="text-end">
                <span class="badge rounded-pill bg-danger fs-6">
                    {{ $unreadCount }} non lue(s)
                </span>
            </div>
        </div>
    </div>

    {{-- Liste des notifications --}}
    @forelse($notifications as $notification)

        @php
            $data = $notification->data ?? [];

            $type = $data['type'] ?? 'commande';
            $orderId = $data['order_id'] ?? null;

            if ($type === 'livraison') {
                $icon = 'bi-truck';
                $heading = 'Information sur votre livraison';
                $color = 'info';
            } elseif ($type === 'paiement') {
                $icon = 'bi-credit-card';
                $heading = 'Confirmation de paiement';
                $color = 'primary';
            } else {
                $icon = 'bi-bag-check';
                $heading = 'Information sur votre commande';
                $color = 'success';
            }
        @endphp

        <div class="card border-0 shadow-sm rounded-4 mb-3
            {{ $notification->read_at ? '' : 'notification-unread' }}">

            <div class="card-body p-4">

                <div class="d-flex align-items-start gap-3">

                    {{-- Icône --}}
                    <div class="notification-icon notification-icon-{{ $color }}">
                        <i class="bi {{ $icon }}"></i>
                    </div>

                    {{-- Contenu --}}
                    <div class="flex-grow-1">

                        <div class="d-flex flex-column flex-md-row justify-content-between gap-2">

                            <div>
                                <h5 class="fw-bold mb-1">
                                    {{ $heading }}
                                </h5>

                                @if(!$notification->read_at)
                                    <span class="badge bg-danger rounded-pill">
                                        <i class="bi bi-dot"></i>
                                        Nouvelle notification
                                    </span>
                                @else
                                    <span class="badge bg-light text-muted rounded-pill">
                                        <i class="bi bi-check2 me-1"></i>
                                        Déjà lue
                                    </span>
                                @endif
                            </div>

                            <small class="text-muted">
                                <i class="bi bi-clock me-1"></i>
                                {{ $notification->created_at->format('d/m/Y à H:i') }}
                            </small>

                        </div>

                        {{-- Message --}}
                        <p class="text-muted mt-3 mb-2">
                            {{ $data['message'] ?? 'Vous avez reçu une nouvelle notification.' }}
                        </p>

                        {{-- Numéro de commande --}}
                        @if(!empty($data['order_number']))
                            <p class="small mb-3">
                                <i class="bi bi-receipt me-1"></i>
                                <strong>Commande :</strong>
                                {{ $data['order_number'] }}
                            </p>
                        @endif

                        {{-- Actions --}}
                        <div class="d-flex flex-wrap gap-2">

                            @if($orderId)
                                <a href="{{ route('orders.show', $orderId) }}"
                                   class="btn btn-sm btn-dija rounded-pill px-3">
                                    <i class="bi bi-eye me-1"></i>
                                    Voir ma commande
                                </a>
                            @else
                                <a href="{{ route('dashboard') }}"
                                   class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                                    <i class="bi bi-person-circle me-1"></i>
                                    Mon compte
                                </a>
                            @endif

                            @if(!$notification->read_at)
                                <form
                                    action="{{ route('notifications.read', $notification->id) }}"
                                    method="POST">

                                    @csrf
                                    @method('PATCH')

                                    <button type="submit"
                                            class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                                        <i class="bi bi-check2 me-1"></i>
                                        Marquer comme lu
                                    </button>
                                </form>
                            @endif

                        </div>

                    </div>
                </div>

            </div>
        </div>

    @empty

        {{-- Aucune notification --}}
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body text-center py-5">

                <div class="notification-empty-icon">
                    <i class="bi bi-bell-slash"></i>
                </div>

                <h4 class="fw-bold mt-3">
                    Aucune notification
                </h4>

                <p class="text-muted mb-4">
                    Vous n'avez pas encore reçu de notification.
                    Vos prochaines informations apparaîtront ici.
                </p>

                <a href="{{ route('home') }}"
                   class="btn btn-dija rounded-pill px-4">
                    <i class="bi bi-bag-heart me-2"></i>
                    Découvrir nos produits
                </a>

            </div>
        </div>

    @endforelse

    {{-- Pagination --}}
    @if($notifications->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $notifications->links() }}
        </div>
    @endif

</div>
@endsection