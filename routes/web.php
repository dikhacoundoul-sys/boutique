<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\AdminProductController;
use App\Http\Controllers\AdminCustomerController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\NotificationController;

// Accueil
Route::get('/', [HomeController::class, 'index'])->name('home');

// Détails des produits
Route::get('/produit/{slug}', [ProductController::class, 'show'])
    ->name('products.show');

// Panier
Route::get('/panier', [CartController::class, 'index'])
    ->name('cart.index');

Route::post('/panier/ajouter/{product}', [CartController::class, 'add'])
    ->name('cart.add');

Route::patch('/panier/modifier/{product}', [CartController::class, 'update'])
    ->name('cart.update');

Route::delete('/panier/supprimer/{product}', [CartController::class, 'remove'])
    ->name('cart.remove');

// Routes pour les visiteurs non connectés
Route::middleware('guest')->group(function () {

    Route::get('/inscription', [RegisterController::class, 'create'])
        ->name('register');

    Route::post('/inscription', [RegisterController::class, 'store'])
        ->name('register.store');

    Route::get('/connexion', [LoginController::class, 'create'])
        ->name('login');

    Route::post('/connexion', [LoginController::class, 'store'])
        ->name('login.store');

});

// Routes réservées aux clientes connectées
Route::middleware('auth')->group(function () {

    Route::get('/mon-compte', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::post('/deconnexion', [LoginController::class, 'destroy'])
        ->name('logout');

    // Commandes
    Route::get('/commande', [CheckoutController::class, 'create'])
        ->name('checkout.create');

    Route::post('/commande', [CheckoutController::class, 'store'])
        ->name('checkout.store');

    Route::get('/mes-commandes/{order}', [CheckoutController::class, 'show'])
    ->name('orders.show');
     // Notifications clientes
    Route::get('/mes-notifications', [NotificationController::class, 'index'])
        ->name('notifications.index');

    Route::patch('/mes-notifications/{id}/lire', [NotificationController::class, 'markAsRead'])
        ->name('notifications.read');

    Route::patch('/mes-notifications/lire-tout', [NotificationController::class, 'markAllAsRead'])
        ->name('notifications.readAll');
    // Paiement Wave simulé
    Route::get('/paiement/wave/{order}', [CheckoutController::class, 'showWavePayment'])
        ->name('payment.wave.show');

    Route::post('/paiement/wave/{order}/confirmer', [CheckoutController::class, 'confirmWavePayment'])
        ->name('payment.wave.confirm');

});
Route::middleware('admin')->group(function () {
    Route::get('/admin/commandes', [AdminOrderController::class, 'index'])
        ->name('admin.orders.index');
    Route::patch('/admin/commandes/{order}/statut', [AdminOrderController::class, 'updateStatus'])
    ->name('admin.orders.updateStatus');Route::get('/admin/produits', [AdminProductController::class, 'index'])
    ->name('admin.products.index');

    Route::get('/admin/produits/ajouter', [AdminProductController::class, 'create'])
        ->name('admin.products.create');

    Route::post('/admin/produits', [AdminProductController::class, 'store'])
        ->name('admin.products.store');

    Route::get('/admin/produits/{product}/modifier', [AdminProductController::class, 'edit'])
        ->name('admin.products.edit');

    Route::put('/admin/produits/{product}', [AdminProductController::class, 'update'])
        ->name('admin.products.update');

    Route::patch('/admin/produits/{product}/disponibilite', [AdminProductController::class, 'toggleStatus'])
        ->name('admin.products.toggleStatus');
        Route::get('/admin/clientes', [AdminCustomerController::class, 'index'])
    ->name('admin.customers.index');

    Route::get('/admin/clientes/{user}', [AdminCustomerController::class, 'show'])
    ->name('admin.customers.show');
    Route::get('/admin', [AdminDashboardController::class, 'index'])
    ->name('admin.dashboard');

    Route::patch('/admin/commandes/{order}/livraison', [AdminOrderController::class, 'updateDelivery'])
        ->name('admin.orders.updateDelivery');

});
