<?php

namespace App\Mail;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class Contraseña extends Mailable
{
    use Queueable, SerializesModels;

    public $randomPassword;
    public $user;

    public function __construct($randomPassword, $user)
    {
        $this->randomPassword = $randomPassword;
        $this->user = $user;
    }

    public function build()
    {
        return $this->view('mail.contraseña');
    }
}
