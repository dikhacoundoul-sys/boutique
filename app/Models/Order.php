<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'order_number',
        'customer_name',
        'phone',
        'address',
        'city',
        'notes',
        'subtotal',
        'delivery_fee',
        'total',
        'status',
        'payment_method',
        'payment_status',
        'delivery_status',
        'delivery_person',
        'delivery_phone',
        'delivered_at',
        'payment_reference',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'delivery_fee' => 'decimal:2',
            'total' => 'decimal:2',
            'delivered_at' => 'datetime',
        ];
    }

    // Une commande appartient à une cliente
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Une commande contient plusieurs produits
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}