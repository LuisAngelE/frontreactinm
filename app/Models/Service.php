<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    // Se define la tabla relacionada en la base de datos
    protected $table = 'services';  // La tabla 'services' almacena los distintos servicios disponibles.

    // Campos que se pueden llenar de forma masiva
    protected $fillable = [
        'name'  // Nombre del servicio (por ejemplo, limpieza, mantenimiento, etc.)
    ];

    // Campos que se deben ocultar al serializar el modelo
    protected $hidden = [
        'created_at',  // Fecha de creación del registro
        'updated_at',  // Fecha de última actualización
    ];

    // Relación muchos a muchos con el modelo Property a través de la tabla intermedia 'property_services'
    public function properties()
    {
        return $this->belongsToMany(Property::class, 'property_services');
    }
}
