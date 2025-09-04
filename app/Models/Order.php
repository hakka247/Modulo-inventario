<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'customer_id',
        'order_date',
        'total',
        'notes',
    ];

    // Relación con Customer
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    // Si quieres, puedes agregar relación con shipments u otros modelos relacionados
    public function shipments()
    {
        return $this->hasMany(Shipment::class);
    }
}
