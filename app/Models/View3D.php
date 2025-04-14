<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class View3D extends Model
{
    use HasFactory;

    // Especifica el nombre de la tabla asociada al modelo
    protected $table = 'view3dproperties';

    // Atributos que se pueden asignar masivamente
    protected $fillable = [
        'link',        // Enlace a la vista 3D de la propiedad
        'property_id', // ID de la propiedad asociada
    ];
}
