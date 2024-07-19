<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Reporte de Visita - Yo Comparto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<style>
    .logo {
        font-size: 3em;
        color: #FFB93A;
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
    }

    .table {
        margin: auto;
        border-collapse: collapse;
        width: 80%;
        margin-bottom: 20px;
    }

    .table th,
    .table td {
        border: 1px solid black;
        padding: 5px;
        text-align: center;
    }

    .footer {
        text-align: center;
        font-style: italic;
        font-weight: bold;
        color: #666;
        margin-top: 20px;
    }

    .text-warning {
        color: #E99B00;
    }

    .text-dark {
        color: #000000;
    }

    .text-warning {
        color: #F39F5A;
    }
</style>

<body>
    <h1 class="text-center logo">Yo Comparto</h1>

    <h5 class="text-warning">Reporte de visita...</h5>
    <div class="img-container">
        @if (isset($propertyData->images[0]))
            <img class="img" src="{{ $propertyData->images[0]['url'] }}" alt="Property Image">
        @endif
    </div>

    <h5 class="text-warning">Información de la Propiedad:</h5>
    <h5>{{ $propertyData->name }}</h5>
    <h5>De: {{ $propertyData->owner->name }}</h5>
    @foreach ($propertyData->rules as $rule)
        <h5>En: {{ $rule->name }} $ {{ number_format($rule->detail->final_price, 2) }} MXN</h5>
    @endforeach
    <p>{{ $propertyData->description }}</p>

    <h5 class="text-warning">Detalles de la Visita:</h5>
    <h5>Nombre del Cliente: {{ $bookingData->name }} {{ $bookingData->last_name }}</h5>
    <h5>Correo Electrónico: {{ $bookingData->email }}</h5>
    <h5>Numero de Teléfono: {{ $bookingData->phone }}</h5>
    <h5>Fecha Registrada de la Visita:
        {{ \Carbon\Carbon::parse($bookingData->created_at)->translatedFormat('d \d\e F \d\e Y \a \l\a\s H:i') }}</h5>
    <h5>Comentarios del Cliente: {{ $bookingData->message }}</h5>

    <h5 class="text-warning">Información de Reporte:</h5>
    @php
        $bookingData = json_decode($bookingData, true);
        $reportBooking = $bookingData['report_booking'] ?? [];
    @endphp

    @if (!empty($reportBooking))
        @foreach ($reportBooking as $report)
            <div>
                <p>ID: {{ $report['id'] }}</p>
                <p>Location: {{ $report['location'] }}</p>
                <p>Spaces: {{ $report['spaces'] }}</p>
                <p>Conservation: {{ $report['conservation'] }}</p>
                <p>Distribution: {{ $report['distribution'] }}</p>
                <p>Functionality: {{ $report['functionality'] }}</p>
                <p>Price: {{ $report['price'] }}</p>
                <p>Comments: {{ $report['comments'] }}</p>
                <p>Purchase/Rent: {{ $report['purchase_rent'] }}</p>
                <p>Because: {{ $report['because'] }}</p>
                <p>Service: {{ $report['service'] }}</p>
                <p>Observations: {{ $report['observations'] }}</p>
                <p>Report ID: {{ $report['report_id'] }}</p>
            </div>
        @endforeach
    @else
        <p>No report booking details available.</p>
    @endif

    <table class="table">
        <tr>
            <td>
                <h6>Ubicación:</h6>
            </td>
            <td></td>
            <td>
                <h6>Comentarios:</h6>
            </td>
            <td></td>
        </tr>
        <tr>
            <td>
                <h6>Espacios:</h6>
            </td>
            <td></td>
            <td>
                <h6>Considera esta propiedad como una alternativa de compra/renta?</h6>
            </td>
            <td></td>
        </tr>
        <tr>
            <td>
                <h6>Estado de conservación:</h6>
            </td>
            <td></td>
            <td>
                <h6>¿Por qué?</h6>
            </td>
            <td></td>
        </tr>
        <tr>
            <td>
                <h6>Distribución:</h6>
            </td>
            <td></td>
            <td>
                <h6>El servicio que ha recibido es:</h6>
            </td>
            <td></td>
        </tr>
        <tr>
            <td>
                <h6>Funcionalidad:</h6>
            </td>
            <td></td>
            <td>
                <h6>Observaciones:</h6>
            </td>
            <td></td>
        </tr>
        <tr>
            <td>
                <h6>Precio:</h6>
            </td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
    </table>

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



