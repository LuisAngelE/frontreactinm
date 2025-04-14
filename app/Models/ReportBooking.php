<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReportBooking extends Model
{
    use HasFactory;

    // Campos que se pueden llenar de forma masiva
    protected $fillable = [
        'location',        // Ubicación del inmueble
        'spaces',          // Número de espacios (por ejemplo, habitaciones, parqueos)
        'conservation',    // Estado de conservación del inmueble
        'distribution',    // Distribución de los espacios
        'functionality',   // Funcionalidad del inmueble
        'price',           // Precio de compra o renta
        'comments',        // Comentarios adicionales
        'purchase_rent',   // Tipo de transacción (compra o renta)
        'because',         // Razón del informe (por ejemplo, motivo del reporte)
        'service',         // Servicio relacionado con el reporte
        'observations',    // Observaciones adicionales
        'report_id',       // ID del reporte relacionado
    ];

    // Campos que se deben ocultar al serializar el modelo
    protected $hidden = [
        'created_at',      // Fecha de creación del registro
        'updated_at',      // Fecha de última actualización
    ];
}
