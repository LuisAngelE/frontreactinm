<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Laravel\Cashier\Billable;
use App\Models\Consultation;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles, Billable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    //Tipos d eusuarios
    const AA = 1;
    const INM = 2;
    const ASE = 3;
    const IND = 4;
    protected $fillable = [
        'name',
        'last_name',
        'type_user',
        'phone_number',
        'email',
        'password',
    ];



    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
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

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function imageProfile()
    {
        return $this->morphOne(Image::class, 'imageable');
    }
    public function isAdmin()
    {
        return $this->type_user == User::AA;
    }
    public function userInm()
    {
        return $this->hasMany(usersInm::class, 'user_id');
    }

    public function consultations()
    {
        return $this->hasMany(Consultation::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function properties()
    {
        return $this->hasMany(Property::class, 'user_id');
    }
}
