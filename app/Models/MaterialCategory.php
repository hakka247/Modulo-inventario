<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Material;

class MaterialCategory extends Model
{
    protected $table = 'material_categories';

    protected $primaryKey = 'name';    // Usamos 'name' como clave primaria
    public $incrementing = false;      // No es autoincrementable
    protected $keyType = 'string';     // Es una cadena

    protected $fillable = [
        'name',
    ];

    public function materials()
    {
        return $this->hasMany(Material::class);
    }
}
