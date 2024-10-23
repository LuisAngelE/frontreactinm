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


    public function __construct($book, $property, $urlVisit)
    {
        $this->book = $book;
        $this->property = $property;
        $this->urlVisit = $urlVisit;
    }

    public function envelope()
    {
        return new Envelope(
            from: new Address('soporte@yocomparto.com.mx', 'Yo Comparto'),
            subject: 'Detalle de tu visita solicitada',
        );
    }

    public function content()
    {
        return new Content(
            view: 'mail.ClientVisit',
        );
    }

    public function attachments()
    {
        return [];
    }
}
