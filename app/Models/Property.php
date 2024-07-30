<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Property extends Model
{

    const DRAFT = 1;
    const PENDING = 2;
    const PUBLISHED  = 3;
    const SOLD  = 4;
    const RENTED  = 5;
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'user_id',
        'category_id',
        'userInm_id',
        'status',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    public function address()
    {
        return $this->morphOne(Address::class, 'addressable');
    }
    public function details()
    {
        return $this->morphOne(PropertyDetail::class, 'detailable');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function rules()
    {
        return $this->belongsToMany(Service::class, 'property_services',)->as('detail')->withPivot('final_price', 'commission');
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function images()
    {
        return $this->morphMany(Image::class, 'imageable');
    }

    public function views()
    {
        return $this->belongsTo(View3D::class, 'id', 'property_id');
    }

    public function AditionalProperties()
    {
        return $this->hasMany(AditionalProperties::class, 'property_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function userInm()
    {
        return $this->belongsTo(usersInm::class, 'userInm_id');
    }
}
