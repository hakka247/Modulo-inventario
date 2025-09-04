<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    protected $fillable = [
        'warehouse_id',
        'rack',
        'aisle',
        'shelf',
    ];

    // Relación con Warehouse (almacén)
    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }
}
