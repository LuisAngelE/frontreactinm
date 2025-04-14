<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Address;

class VerifyAccount extends Mailable
{
    use Queueable, SerializesModels;

    public $code;
    public $url;

    public function __construct($code, $url)
    {
        $this->code = $code; // Código de verificación que el usuario debe usar
        $this->url = $url;   // Enlace para verificar la cuenta
    }

    public function envelope()
    {
        return new Envelope(
            from: new Address('soporte@yocomparto.com.mx', 'Yo Comparto'),
            subject: 'Verificación de tu cuenta', // Asunto del correo
        );
    }

    public function content()
    {
        return new Content(
            view: 'mail.verify-account', // Vista Blade del correo
        );
    }

    public function attachments()
    {
        return []; // No se envían archivos adjuntos
    }
}
