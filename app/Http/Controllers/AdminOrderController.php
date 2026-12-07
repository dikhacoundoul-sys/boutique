<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Notifications\OrderStatusNotification;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    /**
     * Afficher toutes les commandes.
     */
    public function index()
    {
        $orders = Order::with(['user', 'items'])
            ->latest()
            ->paginate(10);

        $totalOrders = Order::count();

        $pendingOrders = Order::where('status', 'en_attente')->count();

        $preparingOrders = Order::where('status', 'en_preparation')->count();

        $deliveredOrders = Order::where('status', 'livree')->count();

        return view('admin.orders.index', compact(
            'orders',
            'totalOrders',
            'pendingOrders',
            'preparingOrders',
            'deliveredOrders'
        ));
    }

    /**
     * Modifier le statut général d'une commande.
     */
    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                'in:en_attente,confirmee,en_preparation,expediee,livree,annulee'
            ],
        ]);

        $oldStatus = $order->status;
        $newStatus = $validated['status'];

        $order->update([
            'status' => $newStatus,
        ]);

        // Envoyer une notification uniquement si le statut change.
        if ($oldStatus !== $newStatus && $order->user) {

            $messages = [
                'en_attente' => 'Votre commande est en attente de traitement.',
                'confirmee' => 'Bonne nouvelle ! Votre commande a été confirmée.',
                'en_preparation' => 'Votre commande est actuellement en préparation.',
                'expediee' => 'Votre commande a été expédiée et est en route.',
                'livree' => 'Votre commande a été livrée. Merci pour votre confiance !',
                'annulee' => 'Votre commande a été annulée.',
            ];

            $order->user->notify(
                new OrderStatusNotification(
                    $messages[$newStatus],
                    $order->order_number,
                    $order->id,
                    'commande'
                )
            );
        }

        return redirect()
            ->route('admin.orders.index')
            ->with('success', 'Le statut de la commande a été mis à jour.');
    }

    /**
     * Modifier les informations de livraison.
     */
    public function updateDelivery(Request $request, Order $order)
    {
        $validated = $request->validate([
            'delivery_status' => [
                'required',
                'in:non_assignee,assignee,en_cours,livree,echec'
            ],

            'delivery_person' => [
                'nullable',
                'string',
                'max:255'
            ],

            'delivery_phone' => [
                'nullable',
                'string',
                'max:30'
            ],
        ]);

        $oldDeliveryStatus = $order->delivery_status;
        $newDeliveryStatus = $validated['delivery_status'];

        $order->update([
            'delivery_status' => $newDeliveryStatus,
            'delivery_person' => $validated['delivery_person'] ?? null,
            'delivery_phone' => $validated['delivery_phone'] ?? null,

            'delivered_at' => $newDeliveryStatus === 'livree'
                ? ($order->delivered_at ?? now())
                : null,
        ]);

        // Envoyer une notification si le statut de livraison change.
        if ($oldDeliveryStatus !== $newDeliveryStatus && $order->user) {

            $messages = [
                'non_assignee' => 'Votre livraison est en attente d’attribution.',
                'assignee' => 'Un livreur a été attribué à votre commande.',
                'en_cours' => 'Votre commande est actuellement en cours de livraison.',
                'livree' => 'Votre commande vient d’être livrée. Merci de votre confiance !',
                'echec' => 'La livraison de votre commande n’a pas abouti. Veuillez contacter notre service client.',
            ];

            $order->user->notify(
                new OrderStatusNotification(
                    $messages[$newDeliveryStatus],
                    $order->order_number,
                    $order->id,
                    'livraison'
                )
            );
        }

        return redirect()
            ->route('admin.orders.index')
            ->with('success', 'Les informations de livraison ont été mises à jour.');
    }
}