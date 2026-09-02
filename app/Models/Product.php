<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasUuids;

    protected $fillable = ['business_id', 'name', 'price', 'category_id', 'category', 'image_url', 'is_available'];

    // Relación: Un producto pertenece a una cafetería específica (Sección 6.2) [cite: 305]
    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }

    // Relación: Un producto puede aparecer en muchos ítems de diferentes comandas (3FN)
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
    // Relación: Un producto pertenece a una categoría dinámica 
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}