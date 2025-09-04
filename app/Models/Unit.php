<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{
    protected $table = 'units';

    protected $fillable = [
        'name',         // nombre de la unidad, ej: "Kilogramo", "Litro"
        'abbreviation', // abreviatura, ej: "kg", "L"
        'description',  // descripción opcional
        'status',       // estado activo/inactivo
    ];

    // Relación con materiales (por ejemplo)
    public function materials()
    {
        return $this->hasMany(Material::class);
    }
}
