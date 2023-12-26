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
                <h1>Century21-MiBien</h1>
                <h4>Comprobante de tu visita</h4>
            </th>
            </tr>
            <tr>
                <td style="background-color: #fbbc04;">
                    <h2>Buen día estimado asesor(a) <span style="color: white;">{{$property->user->name}}</span>.</h2>
                    <h2>El cliente <span style="color:  white;">{{$booking->name}}</span> solicitó una visita a la propiedad <span style="color:  white;">{{$property->name}}</span> con descripción <span style="color:  white;">{{$property->description}}</span>.</h2>
                
                    <h2>En la fecha:<span style="color:  white;">{{ \Carbon\Carbon::parse($booking->datetime)->translatedFormat('d \d\e F \d\e Y \a \l\a\s H:i') }}</span></h2>
                
                    <h2>Se registró con el correo: <span style="color:  white;">{{$booking->email}}</span>, con el siguiente asunto: <span style="color:  white;">{{$booking->message}}</span></h2>
                
                    <h4>Gracias por confiar en nosotros, su reserva se hizo con éxito.</h4>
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