<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PropertyService extends Model
{
    use HasFactory;

    // Se define la tabla relacionada en la base de datos
    protected $table = 'property_services';  // La tabla 'property_services' almacena los servicios asociados a las propiedades.
}
