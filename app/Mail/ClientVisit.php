<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Address;

class ClientVisit extends Mailable
{
    use Queueable, SerializesModels;

    public $book;
    public $property;
    public $urlVisit;

    // Constructor que recibe los datos necesarios para construir el correo:
    // - $book: los datos de la reserva (visita)
    // - $property: información de la propiedad que se va a visitar
    // - $urlVisit: enlace para consultar más información o confirmar la visita
    public function __construct($book, $property, $urlVisit)
    {
        $this->book = $book;
        $this->property = $property;
        $this->urlVisit = $urlVisit;
    }

    // Método envelope() configura el remitente y el asunto del correo.
    public function envelope()
    {
        return new Envelope(
            from: new Address('soporte@yocomparto.com.mx', 'Yo Comparto'),
            subject: 'Detalle de tu visita solicitada',
        );
    }

    // Método content() indica qué vista Blade se usará como contenido del correo.
    public function content()
    {
        return new Content(
            view: 'mail.ClientVisit',
        );
    }

    // Método attachments() retorna un arreglo de archivos adjuntos, en este caso está vacío.
    public function attachments()
    {
        return [];
    }
}
