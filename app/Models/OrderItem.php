<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'product_id',
        'product_name',
        'unit_price',
        'quantity',
        'subtotal',
    ];

    protected function casts(): array
    {
        return [
            'unit_price' => 'decimal:2',
            'subtotal' => 'decimal:2',
            'quantity' => 'integer',
        ];
    }

    // Le détail appartient à une commande
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    // Le détail est lié à un produit
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}