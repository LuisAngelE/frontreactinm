<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'message',
        'phone',
        'email',
        'last_name',
        'property_id',
        'datetime',
        'user_id',
    ];
    public function reportBooking()
    {
        return $this->hasMany(ReportBooking::class, 'report_id');
    }
}
