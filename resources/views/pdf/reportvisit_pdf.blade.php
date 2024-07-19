<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Reporte de Visita - Yo Comparto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            color: #333;
            margin: 20px;
        }

        .logo {
            font-size: 3em;
            color: #FFB93A;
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
        }

        .footer {
            text-align: center;
            font-style: italic;
            font-weight: bold;
            color: #666;
            margin-top: 30px;
        }

        .text-warning {
            color: #E99B00;
        }

        .text-dark {
            color: #000000;
        }

        .section-title {
            background-color: #F39F5A;
            color: white;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .property-info,
        .visit-info,
        .report-info {
            margin-bottom: 30px;
        }

        .info-title {
            font-weight: bold;
            margin-top: 10px;
        }

        .report-section {
            margin-bottom: 20px;
            background-color: #f9f9f9;
            padding: 15px;
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .report-section h6 {
            margin-bottom: 5px;
            font-weight: bold;
        }

        .report-item {
            display: flex;
            justify-content: space-between;
            padding: 5px 0;
            border-bottom: 1px solid #ccc;
        }

        .report-item:last-child {
            border-bottom: none;
        }
    </style>
</head>

<body>
    <h1 class="text-center logo">Yo Comparto</h1>

    <h5 class="text-warning section-title">Reporte de visita...</h5>
    <div class="img-container">
        @if (isset($propertyData->images[0]))
            <img class="img" src="{{ $propertyData->images[0]['url'] }}" alt="Property Image">
        @endif
    </div>

    <div class="property-info">
        <h5 class="text-warning section-title">Información de la Propiedad:</h5>
        <div class="info-title">Nombre:</div>
        <p>{{ $propertyData->name }}</p>
        <div class="info-title">De:</div>
        <p>{{ $propertyData->owner->name }}</p>
        @foreach ($propertyData->rules as $rule)
            <div class="info-title">En:</div>
            <p>{{ $rule->name }} $ {{ number_format($rule->detail->final_price, 2) }} MXN</p>
        @endforeach
        <div class="info-title">Descripción:</div>
        <p>{{ $propertyData->description }}</p>
    </div>

    <div class="visit-info">
        <h5 class="text-warning section-title">Detalles de la Visita:</h5>
        <div class="info-title">Nombre del Cliente:</div>
        <p>{{ $bookingData->name }} {{ $bookingData->last_name }}</p>
        <div class="info-title">Correo Electrónico:</div>
        <p>{{ $bookingData->email }}</p>
        <div class="info-title">Número de Teléfono:</div>
        <p>{{ $bookingData->phone }}</p>
        <div class="info-title">Fecha Registrada de la Visita:</div>
        <p>{{ \Carbon\Carbon::parse($bookingData->created_at)->translatedFormat('d \d\e F \d\e Y \a \l\a\s H:i') }}</p>
        <div class="info-title">Comentarios del Cliente:</div>
        <p>{{ $bookingData->message }}</p>
    </div>

    <div class="report-info">
        <h5 class="text-warning section-title">Información de Reporte:</h5>
        @php
            $bookingData = json_decode($bookingData, true);
            $reportBooking = $bookingData['report_booking'] ?? [];
        @endphp

        @if (!empty($reportBooking))
            @foreach ($reportBooking as $report)
                <div class="report-section">
                    <div class="report-item">
                        <h6>Ubicación:</h6>
                        <div>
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
                        </div>
                    </div>
                    <div class="report-item">
                        <h6>Comentarios:</h6>
                        <div>{{ $report['comments'] }}</div>
                    </div>
                    <div class="report-item">
                        <h6>Espacios:</h6>
                        <div>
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
                        </div>
                    </div>
                    <div class="report-item">
                        <h6>Considera esta propiedad como una alternativa de compra/renta?</h6>
                        <div>
                            @if ($report['purchase_rent'] === 1)
                                Sí
                            @elseif ($report['purchase_rent'] === 2)
                                No
                            @else
                                No especificado
                            @endif
                        </div>
                    </div>
                    <div class="report-item">
                        <h6>Estado de conservación:</h6>
                        <div>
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
                        </div>
                    </div>
                    <div class="report-item">
                        <h6>¿Por qué?</h6>
                        <div>{{ $report['because'] }}</div>
                    </div>
                    <div class="report-item">
                        <h6>Distribución:</h6>
                        <div>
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
                        </div>
                    </div>
                    <div class="report-item">
                        <h6>El servicio que ha recibido es:</h6>
                        <div>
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
                        </div>
                    </div>
                    <div class="report-item">
                        <h6>Funcionalidad:</h6>
                        <div>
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
                        </div>
                    </div>
                    <div class="report-item">
                        <h6>Observaciones:</h6>
                        <div>{{ $report['observations'] }}</div>
                    </div>
                    <div class="report-item">
                        <h6>Precio:</h6>
                        <div>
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
                        </div>
                    </div>
                </div>
            @endforeach
        @else
            <p>No hay detalles de reporte de reservas disponibles.</p>
        @endif
    </div>

    <div class="text-center">
        <h5 class="text-dark">Firma del Cliente:</h5>
        <br><br><br>
        ____________________________________________________
    </div>

    <div class="footer">
        Agradecemos tu confianza en <span class="text-warning">Yo Comparto.</span> ¡Que tengas una excelente experiencia
        utilizando nuestros servicios!
        <hr>
    </div>
</body>

</html>
