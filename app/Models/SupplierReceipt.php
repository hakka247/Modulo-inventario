<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupplierReceipt extends Model
{
    protected $table = 'supplier_receipts';

    protected $fillable = [
        'supplier_id',
        'receipt_date',
        'total_amount',
        'status',
    ];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function receiptDetails()
    {
        return $this->hasMany(SupplierReceiptDetail::class);
    }
}
