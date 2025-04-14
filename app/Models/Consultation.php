<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Consultation extends Model
{
    use HasFactory;

    // Nombre explícito de la tabla
    protected $table = 'consultation';

    // Campos que se pueden llenar de forma masiva
    protected $fillable = [
        'name',       // Nombre del contacto
        'last_name',  // Apellido del contacto
        'email',      // Correo electrónico
        'phone',      // Teléfono
        'message',    // Mensaje enviado
        'user_id',    // ID del usuario asociado
    ];

    // Relación: una consulta pertenece a un usuario
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
