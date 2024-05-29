<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PropertyDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'latitude',
        'longitude',
        'age',
        'rooms',
        'parking',
        'remodel',
        'bathroom',
        'half_bath',
        'size',
        'size_total',
        'laundry_room'
    ];
    protected $hidden = [
        'detailable_type',
        'detailable_id',
        'created_at',
        'updated_at',
    ];
    public function detailable()
    {
        return $this->morphTo();
    }
}
