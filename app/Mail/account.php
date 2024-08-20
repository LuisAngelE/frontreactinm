<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Address;

class Account extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $randomPassword;
    public $url;

    public function __construct($user, $randomPassword, $url)
    {
        $this->user = $user;
        $this->randomPassword = $randomPassword;
        $this->url = $url;
    }

    public function build()
    {
        return $this->from(new Address('soporte@yocomparto.com.mx', 'Yo Comparto'))
            ->subject('Información de tu cuenta')
            ->view('mail.account');
    }
}

