<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    // Campo que se puede llenar de forma masiva
    protected $fillable = [
        'name', // Nombre de la categoría
    ];

    // Relación uno a muchos: una categoría puede tener muchas propiedades
    public function properties()
    {
        return $this->hasMany(Property::class);
    }
}
