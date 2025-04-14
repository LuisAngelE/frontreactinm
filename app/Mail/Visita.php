<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Address;

class Visita extends Mailable
{
    use Queueable, SerializesModels;

    public $booking;
    public $property;
    public $urlPropietario;

    public function __construct($booking, $property, $urlPropietario)
    {
        $this->booking = $booking;                 // Información de la cita o visita
        $this->property = $property;               // Información del inmueble
        $this->urlPropietario = $urlPropietario;   // Enlace para el propietario (ver detalles, confirmar, etc.)
    }

    public function envelope()
    {
        return new Envelope(
            from: new Address('soporte@yocomparto.com.mx', 'Yo Comparto'), // Remitente
            subject: 'Visita de Propiedad ', // Asunto del correo
        );
    }

    public function content()
    {
        return new Content(
            view: 'mail.book', // Vista Blade que se usa para mostrar el contenido del correo
        );
    }

    public function attachments()
    {
        return []; // No se adjuntan archivos
    }
}
