<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    use HasFactory;

    // Campos que se pueden llenar de forma masiva
    protected $fillable = [
        'url', // URL de la imagen
    ];

    // Relación polimórfica: puede pertenecer a distintos modelos
    public function imageable()
    {
        return $this->morphTo();
    }
}
