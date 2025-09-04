<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = 'categories'; // tabla real en la base de datos

    protected $fillable = ['name'];

    // Relación: una categoría tiene muchos materiales
    public function materials()
    {
        return $this->hasMany(Material::class);
    }
}
