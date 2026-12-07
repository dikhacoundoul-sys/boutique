<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // Afficher le panier
    public function index()
    {
        $cart = session()->get('cart', []);

        $products = Product::whereIn('id', array_keys($cart))->get();

        return view('cart.index', compact('cart', 'products'));
    }

    // Ajouter un produit
    public function add(Product $product)
    {
        if (!$product->is_active || $product->stock <= 0) {
            return back()->with('error', 'Ce produit est indisponible.');
        }

        $cart = session()->get('cart', []);

        $quantity = ($cart[$product->id]['quantity'] ?? 0) + 1;

        if ($quantity > $product->stock) {
            return back()->with('error', 'Stock insuffisant pour ce produit.');
        }

        $cart[$product->id] = [
            'quantity' => $quantity,
        ];

        session()->put('cart', $cart);

        return redirect()->route('cart.index')
            ->with('success', 'Produit ajouté au panier !');
    }

    // Modifier la quantité
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $quantity = (int) $request->quantity;

        if ($quantity > $product->stock) {
            return back()->with('error', 'La quantité demandée dépasse le stock disponible.');
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] = $quantity;
        }

        session()->put('cart', $cart);

        return back()->with('success', 'Quantité mise à jour.');
    }

    // Supprimer un produit
    public function remove(Product $product)
    {
        $cart = session()->get('cart', []);

        unset($cart[$product->id]);

        session()->put('cart', $cart);

        return back()->with('success', 'Produit retiré du panier.');
    }
}
