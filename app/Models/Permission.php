<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    use HasFactory;

    // Campos que se deben ocultar al serializar el modelo (ej. en JSON)
    protected $hidden = [
        'guard_name', // Nombre del guardia de autorización (ej. 'web' o 'api')
        'created_at', // Fecha de creación
        'updated_at', // Fecha de actualización
    ];

    // Campos que se pueden llenar de forma masiva
    protected $fillable = [
        'name', // Nombre de la permisión
        // 'guard_name' // Opcional, si se necesita manejar múltiples guardias
    ];
}
