<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    // Constantes para los posibles estados de una cita
    const PENDING = 1;
    const APPROVED  = 2;
    const ATTENDED = 3;
    const WITHOUT_ASSISTANCE = 4;

    use HasFactory;

    // Campos que se pueden llenar de forma masiva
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

    // Relación uno a muchos con reportes de visita
    public function reportBooking()
    {
        return $this->hasMany(ReportBooking::class, 'report_id');
    }

    // Relación con la propiedad agendada
    public function property()
    {
        return $this->belongsTo(Property::class);
    }
}
