<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Récupérer les commandes de la cliente connectée
        $orders = $user->orders()
            ->with('items')
            ->latest()
            ->get();

        return view('dashboard', compact('user', 'orders'));
    }
}