<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appraisal extends Model
{
    use HasFactory;

    // Relación polimórfica uno a uno con Address
    public function address()
    {
        return $this->morphOne(Address::class, 'addressable');
    }
}
