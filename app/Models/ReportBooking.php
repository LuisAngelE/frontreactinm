<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReportBooking extends Model
{
    use HasFactory;

    protected $fillable = [
        'location',
        'spaces',
        'conservation',
        'distribution',
        'functionality',
        'price',
        'comments',
        'purchase_rent',
        'because',
        'service',
        'observations',
        'report_id',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];
}
