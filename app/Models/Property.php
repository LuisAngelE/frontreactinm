<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    // Constantes que definen los posibles estados de la propiedad
    const DRAFT = 1;
    const PENDING = 2;
    const PUBLISHED  = 3;
    const SOLD  = 4;
    const RENTED  = 5;

    use HasFactory;

    // Campos que se pueden llenar de forma masiva
    protected $fillable = [
        'name',          // Nombre de la propiedad
        'description',   // Descripción de la propiedad
        'user_id',       // ID del propietario de la propiedad
        'category_id',   // ID de la categoría de la propiedad
        'userInm_id',    // ID del asesor inmobiliario
        'status',        // Estado de la propiedad (borrador, publicado, etc.)
    ];

    // Campos que se deben ocultar al serializar el modelo
    protected $hidden = [
        'created_at',    // Fecha de creación
        'updated_at',    // Fecha de actualización
    ];

    // Relación polimórfica con Address: una propiedad tiene una dirección
    public function address()
    {
        return $this->morphOne(Address::class, 'addressable');
    }

    // Relación polimórfica con PropertyDetail: una propiedad tiene detalles adicionales
    public function details()
    {
        return $this->morphOne(PropertyDetail::class, 'detailable');
    }

    // Relación uno a muchos con Booking: una propiedad puede tener muchas citas
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    // Relación muchos a muchos con Service: una propiedad puede tener muchos servicios
    public function rules()
    {
        return $this->belongsToMany(Service::class, 'property_services')->as('detail')->withPivot('final_price', 'commission');
    }

    // Relación con el modelo User: una propiedad pertenece a un usuario (dueño)
    public function owner()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relación con el modelo Category: una propiedad pertenece a una categoría
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    // Relación polimórfica con Image: una propiedad puede tener muchas imágenes
    public function images()
    {
        return $this->morphMany(Image::class, 'imageable');
    }

    // Relación con View3D: una propiedad puede tener una vista 3D asociada
    public function views()
    {
        return $this->belongsTo(View3D::class, 'id', 'property_id');
    }

    // Relación uno a muchos con AditionalProperties: una propiedad puede tener muchas propiedades adicionales
    public function AditionalProperties()
    {
        return $this->hasMany(AditionalProperties::class, 'property_id');
    }

    // Relación con User: una propiedad también pertenece a un usuario (asesor inmobiliario)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relación con usersInm: una propiedad puede estar asociada a un asesor inmobiliario específico
    public function userInm()
    {
        return $this->belongsTo(usersInm::class, 'userInm_id');
    }
}
