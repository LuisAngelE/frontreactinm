<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Codes extends Model
{
    use HasFactory;

    // Nombre explícito de la tabla (opcional si el nombre coincide)
    protected $table = 'codes';

    // Campos que se pueden llenar de forma masiva
    protected $fillable = [
        'email', // Correo asociado al código
        'code',  // Código generado (ej. verificación)
    ];
}
