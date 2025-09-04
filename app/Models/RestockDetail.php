<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestockDetail extends Model
{
    protected $table = 'restock_details';

    protected $fillable = [
        'restock_id',
        'product_id',
        'quantity',
        'unit_price',
    ];

    public function restock()
    {
        return $this->belongsTo(Restock::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
