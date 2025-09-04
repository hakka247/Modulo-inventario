<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quote extends Model
{
    protected $fillable = [
        'customer_id',
        'date',
        'total_amount',
        'status',
        'notes',
    ];

    // Relaciones

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function quoteDetails()
    {
        return $this->hasMany(QuoteDetail::class);
    }
}
