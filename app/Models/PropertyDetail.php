<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PropertyDetail extends Model
{
    use HasFactory;

    // Campos que se pueden llenar de forma masiva
    protected $fillable = [
        'latitude',      // Latitud de la propiedad
        'longitude',     // Longitud de la propiedad
        'age',           // Edad de la propiedad
        'rooms',         // Número de habitaciones
        'parking',       // Número de espacios de estacionamiento
        'remodel',       // Indica si ha sido remodelada
        'bathroom',      // Número de baños
        'half_bath',     // Número de medio baños
        'size',          // Tamaño de la propiedad (m2)
        'size_total',    // Tamaño total (m2)
        'laundry_room'   // Indica si tiene cuarto de lavandería
    ];

    // Campos que se deben ocultar al serializar el modelo
    protected $hidden = [
        'detailable_type',  // Tipo del modelo relacionado (polimórfico)
        'detailable_id',    // ID del modelo relacionado (polimórfico)
        'created_at',       // Fecha de creación
        'updated_at',       // Fecha de actualización
    ];

    // Relación polimórfica: puede pertenecer a distintos modelos
    public function detailable()
    {
        return $this->morphTo();
    }
}
