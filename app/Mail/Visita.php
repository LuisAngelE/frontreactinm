<?php

namespace App\Mail;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class Visita extends Mailable
{
    use Queueable, SerializesModels;

    public $booking;
    public $property;

    public function __construct($booking,$property)
    {
        $this->booking = $booking;
        $this->property = $property;
    }

    public function build()
    {
        return $this->view('mail.book');
    }

}
