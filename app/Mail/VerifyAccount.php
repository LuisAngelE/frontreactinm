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

    public function __construct($code)
    {
        $this->code = $code;
    }

    public function envelope()
    {
        return new Envelope(
            from: new Address('soporte@wapizima.com.mx', 'Equipo de soporte'),
            subject: 'Verificación de tu cuenta',
        );
    }

    public function content()
    {
        return new Content(
            view: 'mail.verify-account',
        );
    }

    public function attachments()
    {
        return [];
    }
}
