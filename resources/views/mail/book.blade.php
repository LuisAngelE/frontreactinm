<!DOCTYPE html>
<html lang="es-MX">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Correo YoComparto</title>
</head>

<body text=#CCCCCC>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@1,700&display=swap');
    </style>

    <table style="margin: 0 auto; width: 60%; text-align: justify; font-family: 'Montserrat', sans-serif;">
        <tr>
            <th>
                <h1 style="text-align: center; font-style: italic; font-weight: bold; color:#F39F5A">Yo Comparto</h1>
            </th>
        </tr>
        <tr>
            <td style="background-color: white; padding: 20px; font-style: italic; font-weight: bold;">
                <h2>
                    <span style="color: #451952;">Buen día estimado(a):</span>
                    <span style="color: #F39F5A;">{{ $property->user->name }}</span>
                </h2>
                <h2>
                    <span style="color: #451952;">El Cliente, </span>
                    <span style="color: #F39F5A; font-weight: bold;">
                        {{ $booking->name }}
                    </span>
                    <span style="color: #451952;">solicitó una visita a tu propiedad:</span>
                    <span style="color: #F39F5A; font-weight: bold;"> {{ $property->name }}</span>
                    <span style="color: #451952;">con la descripción,</span>
                    <span style="color:  #F39F5A; font-weight: bold;">{{ $property->description }} </span>.
                </h2>

                <h2>
                    <span style="color: #451952; font-weight: bold;">Se registró con el correo:</span>
                    <span style="color:  #F39F5A;"> {{ $booking->email }}</span>
                    <span style="color: #451952; font-weight: bold;">, con el siguiente asunto:</span>
                    <span style="color: #F39F5A; font-weight: bold;">{{ $booking->message }}</span>
                </h2>

                <h2>
                    <span style="color: #451952; font-weight: bold;">Fecha registrada:</span>
                    <span style="color:  #F39F5A;">
                        {{ \Carbon\Carbon::parse($booking->created_at)->translatedFormat('d \d\e F \d\e Y \a \l\a\s H:i') }}
                    </span>
                </h2>


            </td>
        </tr>
        <tr>
            <td style="padding: 10px; text-align: center; font-style: italic; font-weight: bold; color:#451952">
                Agradecemos su atención y colaboración. Estamos aquí para brindarle el mejor servicio posible. ¡Que
                tenga un excelente día!

            </td>
        </tr>
    </table>
    <hr style="margin: 20px auto;">
</body>

</html>
