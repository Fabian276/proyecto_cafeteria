<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    use HasUuids;

    protected $fillable = [
        'business_id', 'customer_id', 'order_number', 'status', 
        'total_price', 'technical_commission', 
        'kitchen_started_at', 'ready_at', 'delivered_at'
    ];

    // Casts para manejar las marcas de tiempo logísticas de forma nativa con Carbon
    protected $casts = [
        'kitchen_started_at' => 'datetime',
        'ready_at' => 'datetime',
        'delivered_at' => 'datetime',
    ];

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    // Relación: Una comanda tiene muchos ítems (platillos/bebidas)
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    // Relación: Una comanda genera un único registro de control de retiro
    public function logistic(): HasOne
    {
        return $this->hasOne(CustomerLogistic::class);
    }
}