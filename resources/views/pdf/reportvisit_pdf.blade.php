{{--Este archivo HTML genera un reporte detallado sobre la visita a una propiedad en el sitio "Yo Comparto".
El reporte incluye información completa sobre la propiedad (nombre, propietario, descripción, precio, imágenes),
detalles sobre la visita (nombre del cliente, correo, teléfono, fecha y comentarios del cliente), y un análisis completo de la propiedad
con indicadores de evaluación sobre la ubicación, espacios, conservación, distribución, funcionalidad, precio, y el servicio recibido.
Además, incluye una sección para que el cliente firme electrónicamente el reporte, utilizando Bootstrap para un diseño limpio y responsivo
y Font Awesome para los íconos que acompañan la información presentada en tablas. --}}
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="wid8th=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Reporte de Visita - Yo Comparto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Arial', sans-serif;
            color: #333;
            margin: 20px;
        }

        .logo {
            font-size: 2.5em;
            color: #FFB93A;
            text-align: center;
            margin-bottom: 20px;
        }

        .img-container {
            text-align: center;
            margin-bottom: 20px;
        }

        .img {
            max-width: 100%;
            height: auto;
            max-height: 300px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid #ddd;
        }

        .footer {
            text-align: center;
            font-style: italic;
            font-weight: bold;
            color: #666;
            margin-top: 30px;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }

        table {
            margin: auto;
            border-collapse: collapse;
            width: 100%;
            margin-bottom: 20px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f4f4f4;
        }

        .icon {
            color: #FFB93A;
            margin-right: 8px;
        }

        .section-title {
            color: #FFB93A;
            margin-top: 10px;
            margin-bottom: 10px;
            font-size: 1.2em;
        }

        .section-content {
            margin-bottom: 20px;
        }
    </style>
</head>

<body>
    <h1 class=" logo">Yo Comparto</h1>

    <div class="text-center">
        <h5><i class="fas fa-building icon"></i> {{ $propertyData->name }}</h5>
        <div class="img-container">
            @if (isset($propertyData->images[0]))
                <img class="img" src="{{ $propertyData->images[0]['url'] }}" alt="Property Image">
            @endif
        </div>

        <div class="section-content">
            <h5>Información de la Propiedad</h5>
            <p><i class="fas fa-building icon"></i> {{ $propertyData->name }}</p>
            <p><i class="fas fa-user icon"></i> De: {{ $propertyData->owner->name }}</p>
            @foreach ($propertyData->rules as $rule)
                <p><i class="fas fa-tags icon"></i> En: {{ $rule->name }} <i class="fas fa-dollar-sign icon"></i>
                    ${{ number_format($rule->detail->final_price, 2) }} MXN</p>
            @endforeach
            <p><i class="fas fa-info-circle icon"></i> {{ $propertyData->description }}</p>

            <h5>Detalles de la Visita:</h5>
            <p><i class="fas fa-user icon"></i> Nombre del Cliente: {{ $bookingData->name }}
                {{ $bookingData->last_name }}</p>
            <p><i class="fas fa-envelope icon"></i> Correo Electrónico: {{ $bookingData->email }}</p>
            <p><i class="fas fa-phone icon"></i> Número de Teléfono: {{ $bookingData->phone }}</p>
            <p><i class="fas fa-calendar-day icon"></i> Fecha Registrada de la Visita:
                {{ \Carbon\Carbon::parse($bookingData->created_at)->translatedFormat('d \d\e F \d\e Y \a \l\a\s H:i') }}
            </p>
            <p><i class="fas fa-comments icon"></i> Comentarios del Cliente: {{ $bookingData->message }}</p>
            <br><br><br><br>

            <h5><i class="fas fa-file-alt icon"></i> Información de Reporte:</h5>
            @php
                $bookingData = json_decode($bookingData, true);
                $reportBooking = $bookingData['report_booking'] ?? [];
            @endphp
            @if (!empty($reportBooking))
                @foreach ($reportBooking as $report)
                    <table>
                        <tr>
                            <th><i class="fas fa-map-marker-alt icon"></i> Ubicación:</th>
                            <td>
                                @if ($report['location'] === 1)
                                    Muy Bien
                                @elseif ($report['location'] === 2)
                                    Bien
                                @elseif ($report['location'] === 3)
                                    Regular
                                @elseif ($report['location'] === 4)
                                    Mal
                                @else
                                    No especificado
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th><i class="fas fa-bed icon"></i> Espacios:</th>
                            <td>
                                @if ($report['spaces'] === 1)
                                    Muy Bien
                                @elseif ($report['spaces'] === 2)
                                    Bien
                                @elseif ($report['spaces'] === 3)
                                    Regular
                                @elseif ($report['spaces'] === 4)
                                    Mal
                                @else
                                    No especificado
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th><i class="fas fa-car icon"></i> Estado de conservación:</th>
                            <td>
                                @if ($report['conservation'] === 1)
                                    Muy Bien
                                @elseif ($report['conservation'] === 2)
                                    Bien
                                @elseif ($report['conservation'] === 3)
                                    Regular
                                @elseif ($report['conservation'] === 4)
                                    Mal
                                @else
                                    No especificado
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th><i class="fas fa-home icon"></i> Distribución:</th>
                            <td>
                                @if ($report['distribution'] === 1)
                                    Muy Bien
                                @elseif ($report['distribution'] === 2)
                                    Bien
                                @elseif ($report['distribution'] === 3)
                                    Regular
                                @elseif ($report['distribution'] === 4)
                                    Mal
                                @else
                                    No especificado
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th><i class="fas fa-bath icon"></i> Funcionalidad:</th>
                            <td>
                                @if ($report['functionality'] === 1)
                                    Muy Bien
                                @elseif ($report['functionality'] === 2)
                                    Bien
                                @elseif ($report['functionality'] === 3)
                                    Regular
                                @elseif ($report['functionality'] === 4)
                                    Mal
                                @else
                                    No especificado
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th><i class="fas fa-dollar-sign icon"></i> Precio:</th>
                            <td>
                                @if ($report['price'] === 1)
                                    Muy Bien
                                @elseif ($report['price'] === 2)
                                    Bien
                                @elseif ($report['price'] === 3)
                                    Regular
                                @elseif ($report['price'] === 4)
                                    Mal
                                @else
                                    No especificado
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th><i class="fas fa-comment-dots icon"></i> Comentarios:</th>
                            <td>{{ $report['comments'] }}</td>
                        </tr>
                        <tr>
                            <th><i class="fas fa-check-circle icon"></i> Considera esta propiedad como una alternativa
                                de compra/renta?:</th>
                            <td>
                                @if ($report['purchase_rent'] === 1)
                                    Sí
                                @elseif ($report['purchase_rent'] === 2)
                                    No
                                @else
                                    No especificado
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th><i class="fas fa-question-circle icon"></i> ¿Por qué?:</th>
                            <td>{{ $report['because'] }}</td>
                        </tr>
                        <tr>
                            <th><i class="fas fa-star icon"></i> El servicio que ha recibido es:</th>
                            <td>
                                @if ($report['service'] === 1)
                                    Muy Bien
                                @elseif ($report['service'] === 2)
                                    Bien
                                @elseif ($report['service'] === 3)
                                    Regular
                                @elseif ($report['service'] === 4)
                                    Mal
                                @else
                                    No especificado
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th><i class="fas fa-eye icon"></i> Observaciones:</th>
                            <td>{{ $report['observations'] }}</td>
                        </tr>
                    </table>
                @endforeach
            @else
                <p><i class="fas fa-exclamation-triangle icon"></i> No hay detalles de reporte de reservas disponibles.
                </p>
            @endif

            <h5 class="text-dark">Firma del Cliente:</h5>
            <br><br><br>
            ____________________________________________________
        </div>
    </div>

    <div class="footer">
        Agradecemos tu confianza en <span style="color: #FFB93A;">Yo Comparto.</span> ¡Que tengas una excelente
        experiencia utilizando nuestros servicios!
    </div>
</body>

</html>
