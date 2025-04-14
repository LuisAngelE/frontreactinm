<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    use HasFactory;

    // Campos que se pueden llenar de forma masiva
    protected $fillable = [
        'person_name',
        'postal_code',
        'state_id',
        'colony',
        'street_name',
        'number_building',
        'number_int',
        'municipality_id',
        'iframe',
        'fractionamient',
        'name_fractionamient',
        'lote',
        'apple_house',
    ];

    // Campos que se ocultarán al convertir el modelo a JSON
    protected $hidden = [
        'addressable_id',
        'addressable_type',
        'created_at',
        'updated_at',
    ];

    // Relación polimórfica (puede pertenecer a distintos modelos)
    public function addressable()
    {
        return $this->morphTo();
    }

    // Relación con el estado
    public function state()
    {
        return $this->belongsTo(State::class, 'state_id');
    }

    // Relación con el municipio
    public function municipality()
    {
        return $this->belongsTo(Municipality::class, 'municipality_id');
    }
}
