<?php

namespace App\Mail;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class booksend extends Mailable
{
    use Queueable, SerializesModels;

    public $booking;

    public function __construct($booking)
    {
        $this->booking = $booking;
    }
    public function envelope()
    {
        return new Envelope(
            from: new Address('soporte@wapizima.com.mx', 'Equipo de soporte'),
//            replyTo: [
//                new Address('taylor@example.com', 'Taylor Otwell'),
//            ],
            subject: 'Verificación de cuenta',
        );
    }

    // public function build()
    // {
    //     return $this->view('mail.book');
    // }

    public function content()
    {
        return new Content(
            view: 'mail.book',
        );

//        return $this->view('mail.forgot-password-code');
    }

}
