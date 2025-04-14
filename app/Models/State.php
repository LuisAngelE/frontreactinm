<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class State extends Model
{
    use HasFactory;

    // Se ocultan los campos created_at y updated_at al serializar el modelo
    protected $hidden = ['created_at', 'updated_at'];

    // Relación uno a muchos con el modelo Municipality
    public function municipalities()
    {
        return $this->hasMany(Municipality::class);  // Un estado tiene muchos municipios asociados
    }
}
