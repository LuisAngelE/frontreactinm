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
        'municipality_id',
        'iframe'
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
}
