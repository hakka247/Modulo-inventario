<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Warehouse extends Model
{
    use HasFactory;

    // Campos que se pueden asignar masivamente (mass assignment)
    protected $fillable = [
        'name',
        'address',
        'manager',
    ];

    // Si quieres, aquí puedes agregar relaciones o métodos adicionales
}
