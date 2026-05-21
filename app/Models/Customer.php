<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    use HasUuids;

    protected $fillable = ['name', 'email', 'level', 'points', 'current_streak', 'last_streak_activity'];

    // Relación: Un cliente puede tener muchas órdenes a lo largo del tiempo
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    // Relación: Registro del comportamiento logístico del cliente (Sección 4.2)
    public function logistics(): HasMany
    {
        return $this->hasMany(CustomerLogistic::class);
    }
}