<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalOrders = Order::count();

        $pendingOrders = Order::where('status', 'en_attente')->count();

        $totalProducts = Product::count();

        $totalCustomers = User::where('role', 'client')->count();

        $latestOrders = Order::with('user')
            ->latest()
            ->take(5)
            ->get();

        $recentProducts = Product::latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalOrders',
            'pendingOrders',
            'totalProducts',
            'totalCustomers',
            'latestOrders',
            'recentProducts'
        ));
    }
}
