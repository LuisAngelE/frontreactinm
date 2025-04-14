<!--
Este es el código HTML para el correo electrónico que informa al usuario sobre los detalles de la visita a la propiedad que han seleccionado.
El correo contiene la siguiente información personalizada:
- Nombre y apellido del usuario
- Nombre y descripción de la propiedad
- Dirección de la propiedad
- Fecha de registro de la visita
- Mensaje del cliente
- Enlace para acceder a la plataforma "Yo Comparto" para verificar el estado de la visita
Esta plantilla está diseñada para proporcionar la información relevante al usuario de manera clara y visualmente atractiva.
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
            <h2>Buen día estimado(a): <span style="color: #F39F5A;">{{ $book->name }} {{ $book->last_name }}</span>
            </h2>

            <h2>Nos complace informarte sobre los detalles de tu visita a la propiedad que has seleccionado:</h2>

            <h2>Nombre de la Propiedad: <span style="color: #F39F5A;">{{ $property->name }}</span></h2>

            <h2>Descripción: <span style="color: #F39F5A;">{{ $property->description }}</span></h2>

            <h2>Dirección:
                <span style="color: #F39F5A;">
                    {{ $property->address->street_name }}
                    {{ $property->address->colony }}
                </span>
            </h2>

            <h2>Fecha registrada de la Visita:
                <span style="color: #F39F5A;">
                    {{ \Carbon\Carbon::parse($book->created_at)->translatedFormat('d \d\e F \d\e Y \a \l\a\s H:i') }}
                </span>
            </h2>

            <h2>Mensaje del Cliente: <span style="color: #F39F5A;">{{ $book->message }}</span></h2>

            <h2>Si no realizaste esta solicitud o tienes alguna pregunta, por favor, contáctanos de inmediato.</h2>

            <a href="{{ $urlVisit }}" id="button">Acceder a Yo Comparto para ver el status de mi visita </a>
        </div>
        <div class="footer">
            Agradecemos tu confianza en <span style="color: #F39F5A;">Yo Comparto.</span> ¡Que tengas una excelente
            experiencia utilizando nuestros servicios!
            <hr>
        </div>
    </div>
</body>

</html>
