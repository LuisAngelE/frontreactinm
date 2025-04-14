<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Municipality extends Model
{
    use HasFactory;

    // Campos que se deben ocultar al serializar el modelo (ej. en JSON)
    protected $hidden = ['created_at', 'updated_at'];

    // Relación con el modelo State: un municipio pertenece a un estado
    public function states()
    {
        return $this->belongsTo(State::class);
    }
}
