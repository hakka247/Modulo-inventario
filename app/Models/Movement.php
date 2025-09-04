<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Movement extends Model
{
    protected $fillable = [
        'date',
        'type',
        'origin',
        'destination',
        'product_id',
        'quantity',
    ];

    // Relación con Product
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
