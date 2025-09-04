<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Restock extends Model
{
    protected $table = 'restocks';

    protected $fillable = [
        'supplier_id',
        'restock_date',
        'total_amount',
        'status',
    ];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function restockDetails()
    {
        return $this->hasMany(RestockDetail::class);
    }
}
