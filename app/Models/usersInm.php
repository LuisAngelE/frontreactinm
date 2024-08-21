<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Laravel\Cashier\Billable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Model;

class usersInm extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles, Billable;

    protected $table = 'usersInm';

    const ASEINM = 5;
    protected $fillable = [
        'name',
        'last_name',
        'type_user',
        'phone_number',
        'email',
        'user_id',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'updated_at',
        'created_at',
        'email_verified_at',
        'stripe_id',
        'pm_type',
        'pm_last_four',
        'trial_ends_at',
        'stripe_id',
    ];

    public function imageProfile()
    {
        return $this->morphOne(Image::class, 'imageable');
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function properties()
    {
        return $this->hasMany(Property::class, 'userInm_id');
    }
}
