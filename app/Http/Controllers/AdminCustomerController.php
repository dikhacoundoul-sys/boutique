<?php

namespace App\Http\Controllers;

use App\Models\User;

class AdminCustomerController extends Controller
{
    // Afficher la liste des clientes
    public function index()
    {
        $customers = User::where('role', 'client')
            ->withCount('orders')
            ->latest()
            ->paginate(10);

        $totalCustomers = User::where('role', 'client')->count();

        $customersWithOrders = User::where('role', 'client')
            ->has('orders')
            ->count();

        return view('admin.customers.index', compact(
            'customers',
            'totalCustomers',
            'customersWithOrders'
        ));
    }

    // Afficher les informations d'une cliente
    public function show(User $user)
    {
        abort_unless($user->role === 'client', 404);

        $customer = $user->load([
            'orders' => function ($query) {
                $query->with('items')->latest();
            }
        ]);

        return view('admin.customers.show', compact('customer'));
    }
}
