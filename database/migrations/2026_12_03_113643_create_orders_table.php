<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            // Cliente qui passe la commande
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // Numéro unique de commande
            $table->string('order_number')->unique();

            // Informations de livraison
            $table->string('customer_name');
            $table->string('phone');
            $table->string('address');
            $table->string('city');
            $table->text('notes')->nullable();

            // Montants
            $table->decimal('subtotal', 12, 2);
            $table->decimal('delivery_fee', 12, 2)->default(0);
            $table->decimal('total', 12, 2);

            // État de la commande
            $table->string('status')->default('en_attente');

            // Paiement
            $table->string('payment_method')->nullable();
            $table->string('payment_status')->default('non_paye');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};