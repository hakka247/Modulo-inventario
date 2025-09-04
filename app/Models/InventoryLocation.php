<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InventoryLocation extends Model
{
    use HasFactory;

    // Campos permitidos para asignación masiva
    protected $fillable = [
        'warehouse_id',
        'rack',
        'aisle',
        'shelf',
    ];

    /**
     * Relación: una ubicación de inventario pertenece a un almacén
     */
    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }
}
