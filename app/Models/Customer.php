<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    // Campos que pueden asignarse masivamente
    protected $fillable = [
        'name',
        'address',
        'phone',
        'email',
    ];

    // Relación con cotizaciones (quotes)
    public function quotes()
    {
        return $this->hasMany(Quote::class);
    }

    // Relación con ventas (sales)
    public function sales()
    {
        return $this->hasMany(Sale::class);
    }
}
