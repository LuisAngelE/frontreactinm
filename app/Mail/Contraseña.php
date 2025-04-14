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

    // Variables públicas que estarán disponibles en la vista del correo
    public $randomPassword;
    public $user;
    public $url;

    // Constructor que recibe:
    // - $randomPassword: la contraseña generada para el usuario
    // - $user: objeto con los datos del usuario (nombre, correo, etc.)
    // - $url: enlace donde el usuario puede iniciar sesión u otra acción
    public function __construct($randomPassword, $user, $url)
    {
        $this->randomPassword = $randomPassword;
        $this->user = $user;
        $this->url = $url;
    }

    // Define el remitente y el asunto del correo
    public function envelope()
    {
        return new Envelope(
            from: new Address('soporte@yocomparto.com.mx', 'Yo Comparto'),
            subject: 'Contraseña de tu cuenta',
        );
    }

    // Define qué vista se usará como cuerpo del correo
    public function content()
    {
        return new Content(
            view: 'mail.contraseña',
        );
    }

    // En este caso no se adjuntan archivos al correo
    public function attachments()
    {
        return [];
    }
}
