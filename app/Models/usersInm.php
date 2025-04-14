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

    // Especifica el nombre de la tabla asociada al modelo
    protected $table = 'usersInm';

    // Tipo de usuario específico para 'usersInm'
    const ASEINM = 5;

    // Atributos que se pueden asignar masivamente
    protected $fillable = [
        'name',        // Nombre del usuario
        'last_name',   // Apellido del usuario
        'type_user',   // Tipo de usuario
        'phone_number', // Número de teléfono
        'email',       // Correo electrónico
        'user_id',     // Relación con el propietario del usuario
        'password',    // Contraseña
    ];

    // Atributos que deben ser ocultos al serializar el modelo
    protected $hidden = [
        'password',           // Contraseña
        'remember_token',     // Token de "recordarme"
        'updated_at',         // Fecha de última actualización
        'created_at',         // Fecha de creación
        'email_verified_at',  // Fecha de verificación del correo
        'stripe_id',          // ID de Stripe
        'pm_type',            // Tipo de pago en Stripe
        'pm_last_four',       // Últimos cuatro dígitos de la tarjeta
        'trial_ends_at',      // Fecha de finalización de prueba
    ];

    /**
     * Relación polimórfica con el modelo Image (Imagen del perfil del usuario)
     */
    public function imageProfile()
    {
        return $this->morphOne(Image::class, 'imageable');
    }

    /**
     * Relación uno a muchos inversa con el modelo User (Propietario del usuario inmobiliario)
     */
    public function owner()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relación uno a muchos con el modelo Property (Propiedades asociadas al usuario inmobiliario)
     */
    public function properties()
    {
        return $this->hasMany(Property::class, 'userInm_id');
    }
}
