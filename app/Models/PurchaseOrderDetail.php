<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrderDetail extends Model
{
    public $incrementing = false; // porque la tabla usa clave primaria compuesta
    public $timestamps = false;   // si no tienes columnas timestamps

    protected $primaryKey = ['order_id', 'material_id', 'supplier_id']; // clave primaria compuesta no estándar en Eloquent

    protected $fillable = [
        'order_id',
        'material_id',
        'supplier_id',
    ];

    // Relaciones

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function material()
    {
        return $this->belongsTo(Material::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }
}
