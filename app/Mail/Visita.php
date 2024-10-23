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
        $this->booking = $booking;
        $this->property = $property;
        $this->urlPropietario = $urlPropietario;
    }

    public function envelope()
    {
        return new Envelope(
            from: new Address('soporte@yocomparto.com.mx', 'Yo Comparto'),
            subject: 'Visita de Propiedad ',
        );
    }

    public function content()
    {
        return new Content(
            view: 'mail.book',
        );
    }

    public function attachments()
    {
        return [];
    }
}
