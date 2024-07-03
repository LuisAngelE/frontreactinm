<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    const PENDING = 1;
    const APPROVED  = 2;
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
        'status',
    ];
    public function reportBooking()
    {
        return $this->hasMany(ReportBooking::class, 'report_id');
    }

    public function property()
    {
        return $this->belongsTo(Property::class);
    }
}
