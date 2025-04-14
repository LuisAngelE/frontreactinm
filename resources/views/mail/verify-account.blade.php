<!--
Este es el código HTML para el correo electrónico de verificación de correo electrónico de "Yo Comparto".
El correo se utiliza para enviar un código de verificación al usuario,
para que pueda completar el proceso de verificación de su cuenta.
El contenido personalizado incluye:
- Mensaje de bienvenida al usuario
- Título sobre la verificación del correo
- Código de verificación generado
- Enlace para ingresar el código
- Información sobre la validez del código (30 minutos)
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
            <h2>
                Buen día estimado(a)
            </h2>

            <h2>
                Verificacion de tu Correo Electronico
            </h2>

            <h2>
                Para continuar con el proceso de verificación, necesitas el siguiente
                código de verificación. Por favor, ingrésalo en el campo correspondiente.
            </h2>

            <h2>
                Código de Verificación:
                <span style="color: #F39F5A;">{{ $code }}</span>
            </h2>

            <a href="{{ $url }}" id="button">Ingresar código de verificación</a>

            <h2>
                Este código es válido por 30 minutos y es de uso único. Si no has
                solicitado este código, por favor ignora este mensaje o ponte en contacto con nosotros para
                mayor seguridad.
            </h2>
        </div>

        <div class="footer">
            Agradecemos tu confianza en <span style="color: #F39F5A;">Yo Comparto.</span> ¡Que tengas una excelente
            experiencia utilizando nuestros servicios!
            <hr>
        </div>
    </div>
</body>

</html>
