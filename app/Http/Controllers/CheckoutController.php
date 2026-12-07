<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use App\Notifications\OrderStatusNotification;

class CheckoutController extends Controller
{
    /**
     * Afficher le formulaire de livraison et de paiement.
     */
    public function create()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Votre panier est vide.');
        }

        $products = Product::whereIn('id', array_keys($cart))
            ->where('is_active', true)
            ->get()
            ->keyBy('id');

        $subtotal = 0;

        foreach ($cart as $productId => $details) {
            $product = $products->get($productId);

            if (
                !$product ||
                (int) $details['quantity'] < 1 ||
                (int) $details['quantity'] > $product->stock
            ) {
                return redirect()->route('cart.index')
                    ->with('error', 'Un produit est indisponible ou son stock est insuffisant.');
            }

            $subtotal += (float) $product->price * (int) $details['quantity'];
        }

        $deliveryFee = 0;
        $total = $subtotal + $deliveryFee;

        return view('checkout.create', compact(
            'products',
            'cart',
            'subtotal',
            'deliveryFee',
            'total'
        ));
    }

    /**
     * Enregistrer la commande.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:1000'],

            'payment_method' => [
                'required',
                'in:wave_simulation,cash_on_delivery,wave_on_delivery'
            ],
        ]);

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Votre panier est vide.');
        }

        $order = DB::transaction(function () use ($cart, $validated) {

            $products = Product::whereIn('id', array_keys($cart))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($products->count() !== count($cart)) {
                throw ValidationException::withMessages([
                    'cart' => 'Un produit de votre panier n’existe plus.',
                ]);
            }

            $subtotal = 0;

            foreach ($cart as $productId => $details) {
                $product = $products->get($productId);
                $quantity = (int) $details['quantity'];

                if (
                    !$product->is_active ||
                    $quantity < 1 ||
                    $quantity > $product->stock
                ) {
                    throw ValidationException::withMessages([
                        'cart' => 'Le stock de ' . $product->name . ' est insuffisant.',
                    ]);
                }

                $subtotal += (float) $product->price * $quantity;
            }

            $deliveryFee = 0;

            // Création de la commande.
            $order = Order::create([
                'user_id' => auth()->id(),

                'order_number' => 'DB-' .
                    now()->format('YmdHis') . '-' .
                    strtoupper(Str::random(5)),

                'customer_name' => $validated['customer_name'],
                'phone' => $validated['phone'],
                'address' => $validated['address'],
                'city' => $validated['city'],
                'notes' => $validated['notes'] ?? null,

                'subtotal' => $subtotal,
                'delivery_fee' => $deliveryFee,
                'total' => $subtotal + $deliveryFee,

                'status' => 'en_attente',

                'payment_method' => $validated['payment_method'],
                'payment_status' => 'non_paye',
            ]);

            // Enregistrement des produits commandés et diminution du stock.
            foreach ($cart as $productId => $details) {
                $product = $products->get($productId);

                $quantity = (int) $details['quantity'];
                $unitPrice = (float) $product->price;

                $order->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'unit_price' => $unitPrice,
                    'quantity' => $quantity,
                    'subtotal' => $unitPrice * $quantity,
                ]);

                $product->decrement('stock', $quantity);
            }

            return $order;
        });

        // Vider le panier après l'enregistrement de la commande.
        session()->forget('cart');

        /*
         * REDIRECTION SELON LE MOYEN DE PAIEMENT
         */

        // Cas 1 : Wave en ligne (simulation).
        if ($order->payment_method === 'wave_simulation') {
            return redirect()->route('payment.wave.show', $order->id);
        }

        // Cas 2 : Paiement en espèces à la livraison.
        if ($order->payment_method === 'cash_on_delivery') {
            return redirect()->route('orders.show', $order->id)
                ->with(
                    'success',
                    'Votre commande a été enregistrée. Vous paierez en espèces au livreur lors de la livraison.'
                );
        }

        // Cas 3 : Paiement Wave au livreur.
        if ($order->payment_method === 'wave_on_delivery') {
            return redirect()->route('orders.show', $order->id)
                ->with(
                    'success',
                    'Votre commande a été enregistrée. Vous pourrez effectuer votre paiement Wave auprès du livreur à la réception.'
                );
        }

        return redirect()->route('orders.show', $order->id);
    }

    /**
     * Afficher la page de paiement Wave simulé.
     */
    public function showWavePayment(int $order)
    {
        $order = auth()->user()
            ->orders()
            ->with('items')
            ->findOrFail($order);

        if ($order->payment_method !== 'wave_simulation') {
            abort(404);
        }

        if ($order->payment_status === 'paye') {
            return redirect()->route('orders.show', $order->id)
                ->with('success', 'Cette commande est déjà payée.');
        }

        return view('payments.wave-simulation', compact('order'));
    }

    /**
     * Confirmer un paiement Wave simulé.
     */
    public function confirmWavePayment(int $order)
    {
        $order = auth()->user()
            ->orders()
            ->findOrFail($order);

        if ($order->payment_method !== 'wave_simulation') {
            abort(404);
        }

        if ($order->payment_status === 'paye') {
            return redirect()->route('orders.show', $order->id)
                ->with('success', 'Cette commande est déjà payée.');
        }

        DB::transaction(function () use ($order) {

            $order = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($order->payment_status === 'paye') {
                return;
            }

            $reference = 'WAVE-SIM-' . strtoupper(Str::random(12));

            $order->update([
                'payment_status' => 'paye',
                'payment_reference' => $reference,
            ]);

            $order->user->notify(
                new OrderStatusNotification(
                    'Votre paiement Wave simulé a été confirmé. Merci pour votre commande !',
                    $order->order_number,
                    $order->id,
                    'paiement'
                )
            );
        });

        return redirect()->route('orders.show', $order->id)
            ->with('success', 'Paiement Wave simulé confirmé avec succès !');
    }

    /**
     * Afficher les détails d'une commande.
     */
    public function show(int $order)
    {
        $order = auth()->user()
            ->orders()
            ->with('items')
            ->findOrFail($order);

        return view('orders.show', compact('order'));
    }
}