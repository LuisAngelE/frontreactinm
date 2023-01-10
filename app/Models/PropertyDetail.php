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
        'size',
    ];
    public function detailable()
    {
        return $this->morphTo();
    }
}
