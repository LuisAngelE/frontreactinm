<!--
Este es el código HTML para el correo electrónico que informa al propietario de la propiedad sobre una solicitud de visita.
El correo incluye los siguientes detalles:
- Nombre del propietario
- Nombre y apellido del cliente que solicitó la visita
- Nombre y descripción de la propiedad
- Correo electrónico del cliente
- Asunto del cliente
- Fecha de registro de la visita
- Enlace para acceder a la plataforma "Yo Comparto" y aprobar la visita
La plantilla está diseñada para ser clara, organizada y atractiva visualmente.
-->
<!DOCTYPE html>
<html lang="es-MX">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Correo Yo Comparto</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@1,700&display=swap');

        body {
            font-family: 'Montserrat', sans-serif;
            color: #333;
            line-height: 1.6;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f9f9f9;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h1 {
            font-style: italic;
            font-weight: bold;
            color: #F39F5A;
            margin: 10px 0;
        }

        .content {
            background-color: #ffffff;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .content h2 {
            margin-bottom: 10px;
        }

        #button {
            display: block;
            width: fit-content;
            padding: 12px 24px;
            font-size: 16px;
            color: white;
            background-color: #F39F5A;
            text-align: center;
            text-decoration: none;
            border-radius: 5px;
            margin: 20px auto;
        }

        .footer {
            text-align: center;
            font-style: italic;
            font-weight: bold;
            color: #666;
            margin-top: 20px;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>Yo Comparto</h1>
            <hr>
        </div>
        <div class="content">
            <h2>Buen día estimado(a):
                <span style="color: #F39F5A;">
                    {{ $property->user->name }}
                    {{ $property->user->last_name }}
                </span>
            </h2>
            <h2>El Cliente,
                <span style="color: #F39F5A;">
                    {{ $booking->name }} {{ $booking->last_name }}
                </span>
                <span style="color: #000000;">
                    solicitó una visita a tu propiedad:
                </span>
                <span style="color: #F39F5A;">
                    {{ $property->name }}
                </span>
                <span style="color: #000000;">
                    con la descripción,
                </span>
                <span style="color:  #F39F5A;">
                    {{ $property->description }}
                </span>
            </h2>
            <h2>
                <span style="color: #000000;">
                    Se registró con el correo:
                </span>
                <span style="color:  #F39F5A;">
                    {{ $booking->email }}
                </span>
                <span style="color: #000000;">
                    , con el siguiente asunto:
                </span>
                <span style="color: #F39F5A;">
                    {{ $booking->message }}
                </span>
            </h2>
            <h2>
                <span style="color: #000000;">
                    Fecha registrada de la Visita:
                </span>
                <span style="color:  #0e0d0d;">
                    {{ \Carbon\Carbon::parse($booking->created_at)->translatedFormat('d \d\e F \d\e Y \a \l\a\s H:i') }}
                </span>
            </h2>
            <a href="{{ $urlPropietario }}" id="button">Acceder a Yo Comparto para aprobar la visita</a>
        </div>
        <div class="footer">
            Agradecemos tu confianza en <span style="color: #F39F5A;">Yo Comparto.</span> ¡Que tengas una excelente
            experiencia utilizando nuestros servicios!
            <hr>
        </div>
    </div>
</body>

</html>
