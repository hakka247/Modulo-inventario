<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SupplierMaterial extends Model
{
    use HasFactory;

    // Permitir asignación masiva solo para estos campos
    protected $fillable = ['name', 'contact', 'phone', 'email'];
}
