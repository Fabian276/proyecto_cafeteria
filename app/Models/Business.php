<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Business extends Model
{
    use HasUuids;

    protected $fillable = ['name', 'plan_tier'];

    // Relación: Un negocio tiene muchos productos en su menú (Sección 6.2)
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    // Relación: Un negocio tiene muchas comandas
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    // Relación: Un negocio tiene muchos empleados de caja/cocina
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}