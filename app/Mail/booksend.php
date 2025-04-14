<?php

namespace App\Mail;

use App\Models\Booking; // Importa el modelo Booking (posiblemente no necesario aquí si no se usa directamente)
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class booksend extends Mailable
{
    // Traits que permiten que este correo sea encolado y serializado si se usa en colas (queues).
    use Queueable, SerializesModels;

    // Variable pública que contendrá la información de la reserva (booking)
    public $booking;

    // Constructor que recibe un objeto de reserva ($booking) y lo asigna a la propiedad pública
    public function __construct($booking)
    {
        $this->booking = $booking;
    }

    // Método que construye el correo
    // Define que la vista 'mail.book' será usada como plantilla para el contenido del correo
    public function build()
    {
        return $this->view('mail.book');
    }
}
