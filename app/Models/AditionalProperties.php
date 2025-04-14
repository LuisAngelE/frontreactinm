<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AditionalProperties extends Model
{
    use HasFactory;

    // Campos que se pueden llenar de forma masiva
    protected $fillable = [
        'name',         // Nombre de la propiedad adicional
        'property_id'   // ID de la propiedad a la que pertenece
    ];
}
