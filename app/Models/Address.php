<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    use HasFactory;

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
    protected $hidden = [
        'addressable_id',
        'addressable_type',
        'created_at',
        'updated_at',
    ];
    public function addressable()
    {
        return $this->morphTo();
    }

    public function state()
    {
        return $this->belongsTo(State::class, 'state_id');
    }
    public function municipality()
    {
        return $this->belongsTo(Municipality::class, 'municipality_id');
    }

}
