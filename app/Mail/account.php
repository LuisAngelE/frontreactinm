<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Address;

class account extends Mailable
{
    use Queueable, SerializesModels;

    public $book;
    public $randomPassword;
    public $url;

    public function __construct($book, $randomPassword, $url)
    {
        $this->book = $book;
        $this->randomPassword = $randomPassword;
        $this->url = $url;
    }

    public function envelope()
    {
        return new Envelope(
            from: new Address('soporte@wapizima.com.mx', 'Yo Comparto'),
            subject: 'Información de tu cuenta',
        );
    }

    public function content()
    {
        return new Content(
            view: 'mail.account',
        );
    }

    public function attachments()
    {
        return [];
    }
}
