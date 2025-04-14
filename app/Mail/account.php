<?php

namespace App\Mail;

// Importaciones necesarias para que el correo pueda ser encolado, serializado y tener direcciones personalizadas.
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Address;

class Account extends Mailable
{
    // Usa traits que permiten que este correo pueda ser encolado (Queueable)
    // y serializado para ser enviado a través de trabajos en segundo plano (SerializesModels).
    use Queueable, SerializesModels;

    // Variables públicas que estarán disponibles en la vista del correo.
    public $user;
    public $randomPassword;
    public $url;

    // Constructor que recibe los datos necesarios para enviar el correo:
    // - $user: el objeto del usuario al que se le va a enviar el correo
    // - $randomPassword: contraseña generada aleatoriamente para el usuario
    // - $url: una URL que posiblemente será usada en el contenido del correo
    public function __construct($user, $randomPassword, $url)
    {
        $this->user = $user;
        $this->randomPassword = $randomPassword;
        $this->url = $url;
    }

    // Método que construye el correo.
    // - Define el remitente usando la clase Address (email + nombre amigable)
    // - Define el asunto del correo
    // - Define la vista Blade que se usará como contenido del correo ('mail.account')
    public function build()
    {
        return $this->from(new Address('soporte@yocomparto.com.mx', 'Yo Comparto'))
            ->subject('Información de tu cuenta')
            ->view('mail.account');
    }
}
