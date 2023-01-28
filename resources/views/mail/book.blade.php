<!DOCTYPE html>
<html lang="es-MX">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Correo Century21-MiBien</title>
</head>
<body text=#CCCCCC>
    <center>
        <table>
            <tr>
            <th> 
                <img src="https://salonyspasv.com/wp-content/uploads/2022/09/new_logo.jpeg" width="250">
                <h1>Century21-MiBien</h1>
                <h4>Comprobante de tu visita</h4>
            </th>
            </tr>
            <tr>
                <td>
                    <h2>Buen día estimado cliente (a) {{$booking->name}} .</h2>
                    <h2>Se registro con el correo: {{$booking->email}}, con el siguiente asunto {{$booking->message}} </h2>
                    <h4>Gracias por confiar en nosotros, su reserva se hizo con éxito. </h4>
                </td>
            </tr>
            <tr>
                <td>Sin más por el momento que tenga un excelente día.</td>
            </tr>
        </table>
        <hr>
    </center>
</body>
</html> 