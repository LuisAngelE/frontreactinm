<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Address;

class Contraseña extends Mailable
{
    use Queueable, SerializesModels;

    public $randomPassword;
    public $user;
    public $url;

    public function __construct($randomPassword, $user, $url)
    {
        $this->randomPassword = $randomPassword;
        $this->user = $user;
        $this->url = $url;
    }

    public function envelope()
    {
        return new Envelope(
            from: new Address('soporte@yocomparto.com.mx', 'Yo Comparto'),
            subject: 'Contraseña de tu cuenta',
        );
    }

    public function content()
    {
        return new Content(
            view: 'mail.contraseña',
        );
    }

    public function attachments()
    {
        return [];
    }
}
