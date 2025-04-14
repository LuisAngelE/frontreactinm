<?php

namespace App\Models;

// Importación de clases necesarias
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

    // Tipos de usuarios definidos como constantes
    const AA = 1;  // Administrador
    const INM = 2;  // Inmobiliaria
    const ASE = 3;  // Asesor
    const IND = 4;  // Individual

    // Atributos que se pueden asignar masivamente
    protected $fillable = [
        'name',        // Nombre del usuario
        'last_name',   // Apellido del usuario
        'type_user',   // Tipo de usuario (usado con las constantes anteriores)
        'phone_number', // Número de teléfono
        'email',       // Correo electrónico
        'password',    // Contraseña
    ];

    // Atributos que se deben ocultar al serializar el modelo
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

    // Atributos que deben ser casteados a tipos específicos
    protected $casts = [
        'email_verified_at' => 'datetime',  // Convertir 'email_verified_at' a formato datetime
    ];

    /**
     * Relación polimórfica con el modelo Image (Imagen del perfil del usuario)
     */
    public function imageProfile()
    {
        return $this->morphOne(Image::class, 'imageable');
    }

    /**
     * Verifica si el usuario es administrador
     */
    public function isAdmin()
    {
        return $this->type_user == User::AA;  // Retorna true si el tipo de usuario es administrador
    }

    /**
     * Relación uno a muchos con el modelo usersInm
     */
    public function userInm()
    {
        return $this->hasMany(usersInm::class, 'user_id');
    }

    /**
     * Relación uno a muchos con el modelo Consultation
     */
    public function consultations()
    {
        return $this->hasMany(Consultation::class);
    }

    /**
     * Relación uno a muchos con el modelo Booking (Reservas del usuario)
     */
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Relación uno a muchos con el modelo Property (Propiedades del usuario)
     */
    public function properties()
    {
        return $this->hasMany(Property::class, 'user_id');
    }
}
