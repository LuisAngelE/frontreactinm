<!DOCTYPE html>
<html lang="es-MX">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Correo Yo Comparto</title>
</head>

<body text=#CCCCCC>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@1,700&display=swap');
    </style>
    <hr style="margin: 20px auto;">

    <table style="margin: 0 auto; width: 60%; text-align: justify; font-family: 'Montserrat', sans-serif;">
        <tr>
            <th>
                <h1 style="text-align: center; font-style: italic; font-weight: bold; color:#F39F5A">Yo Comparto</h1>

            </th>
        </tr>
        <tr>
            <td style="background-color: white; padding: 20px; font-style: italic; font-weight: bold;">
                <h2><span style="color: #451952;">Buen día estimado(a):</span>
                    <span style="color: #F39F5A;">{{ $user->name }}</span>
                </h2>

                <h2>
                    <span style="color: #451952;">Hemos generado con éxito tu nueva contraseña para acceder a tu cuenta
                        en
                        <span style="color: #F39F5A;">Yo Comparto.</span>
                        Esta contraseña es única y temporal, te recomendamos cambiarla tan pronto como inicies sesión.
                        Puedes acceder a tu cuenta utilizando tu correo electrónico y la nueva contraseña proporcionada
                        a continuación.
                    </span>
                </h2>

                <h2>
                    <span style="color: #451952;">Correo Electronico:</span>
                    <span style="color: #F39F5A;">{{ $user->email }}</span>
                </h2>

                <h2>
                    <span style="color: #451952;">Contraseña:</span>
                    <span style="color: #F39F5A;">{{ $randomPassword }}</span>
                </h2>

                <h2>
                    <span style="color: #451952;"> Recuerda que tu seguridad es nuestra prioridad. No compartas tu
                        contraseña con nadie. Si experimentas algún problema al iniciar sesión, estamos aquí para
                        ayudarte. Ponte en contacto con nuestro equipo de soporte.</span>
                </h2>

                <h2><span style="color: #451952;">Si no realizaste esta solicitud o tienes alguna pregunta, por favor,
                        contáctanos de inmediato.</span>
                </h2>
            </td>
        </tr>
        <tr>
            <td style="padding: 10px; text-align: center; font-style: italic; font-weight: bold; color:#451952">
                Agradecemos tu confianza en <span style="color: #F39F5A;">Yo
                    Comparto.</span> ¡Que tengas una excelente
                experiencia utilizando nuestros
                servicios!</td>
        </tr>
    </table>
    <hr style="margin: 20px auto;">


</body>

</html>
