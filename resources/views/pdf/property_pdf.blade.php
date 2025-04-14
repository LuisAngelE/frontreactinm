{{-- Este archivo HTML genera una ficha técnica detallada para mostrar la información de una propiedad en el sitio web "Yo Comparto".
Incluye detalles como la ubicación, precio, características (habitaciones, baños, estacionamiento),
amenidades, servicios adicionales, contacto del propietario, y una galería de imágenes de la propiedad.
También incluye un mapa estático de Google Maps con la ubicación exacta de la propiedad y una sección de referencias.
Se hace uso de Bootstrap para el diseño responsivo y Font Awesome para los íconos que acompañan la información. --}}
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Ficha Técnica - Yo Comparto</title>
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

        .contact-info,
        .address-info {
            margin-bottom: 10px;
        }

        .images {
            height: 20%;
            width: 40%;
        }
    </style>
</head>

<body>
    <h1 class="logo">Yo Comparto</h1>

    <div class="text-end mb-4">
        <h5><i class="fas fa-id-card icon"></i> ID: #{{ $properties->id }}</h5>
        <h5><i class="fas fa-user icon"></i> {{ $properties->owner->name }}</h5>
        <h5><i class="fas fa-phone icon"></i> Tel: {{ $properties->owner->phone_number }}</h5>
    </div>

    <div class="text-center">
        <h2 class="section-title">{{ $properties->name }}</h2>
        @if (isset($properties->images[0]))
            <div class="img-container">
                <img class="img"
                    src="{{ 'https://mibien.s3.us-east-2.amazonaws.com/' . $properties->images[0]->url }}"
                    alt="Property Image">
            </div>
        @endif

        <div class="section-content">

            <h5 class="section-title"><i class="fas fa-info-circle icon"></i> Descripción:</h5>
            <p>{{ $properties->description }}</p>

            <h5 class="section-title"><i class="fas fa-dollar-sign icon"></i> Precios:</h5>
            @foreach ($properties->rules as $rule)
                <p>
                    <i class="fas fa-tags icon"></i> Tipo de operación: {{ $rule->name }}<br>
                    <i class="fas fa-tag icon"></i> Precio de {{ $rule->name }}: $
                    {{ number_format($rule->detail->final_price, 2) }}
                </p>
            @endforeach

            <h5 class="section-title"><i class="fas fa-cogs icon"></i> Amenidades:</h5>
            <table>
                <tr>
                    <th><i class="fas fa-calendar-alt icon"></i> Años de antigüedad:</th>
                    <td>{{ $properties->details->age }}</td>
                </tr>
                <tr>
                    <th><i class="fas fa-bed icon"></i> Habitaciones:</th>
                    <td>{{ $properties->details->rooms }}</td>
                </tr>
                <tr>
                    <th><i class="fas fa-car icon"></i> Estacionamiento:</th>
                    <td>{{ $properties->details->parking === 1 ? 'Sí' : 'No' }}</td>
                </tr>
                <tr>
                    <th><i class="fas fa-home icon"></i> En remodelación:</th>
                    <td>{{ $properties->details->remodel === 1 ? 'Sí' : 'No' }}</td>
                </tr>
                <tr>
                    <th><i class="fas fa-bath icon"></i> Baños:</th>
                    <td>{{ $properties->details->bathroom }}</td>
                </tr>
                <tr>
                    <th><i class="fas fa-bath icon"></i> Medios Baños:</th>
                    <td>{{ $properties->details->half_bath }}</td>
                </tr>
                <tr>
                    <th><i class="fas fa-ruler-combined icon"></i> Metros Totales:</th>
                    <td>{{ $properties->details->size_total }} M²</td>
                </tr>
                <tr>
                    <th><i class="fas fa-ruler-combined icon"></i> Metros Construidos:</th>
                    <td>{{ $properties->details->size }} M</td>
                </tr>
            </table>

            <h5 class="section-title"><i class="fas fa-map-marker-alt icon"></i> Ubicación:</h5>
            <div class="address-info">
                <p>
                    <i class="fas fa-road icon"></i> Calle: {{ $properties->address->street_name }}<br>
                    <i class="fas fa-building icon"></i> Colonia: {{ $properties->address->colony }}<br>
                    <i class="fas fa-map-marker-alt icon"></i> Código Postal:
                    {{ $properties->address->postal_code }}<br>
                    <i class="fas fa-city icon"></i> Estado: {{ $properties->address->state->name }}<br>
                    <i class="fas fa-map-marker-alt icon"></i> Municipio:
                    {{ $properties->address->municipality->name }}<br>
                    <i class="fas fa-house-user icon"></i> No. Ext: {{ $properties->address->number_building }}<br>
                    <i class="fas fa-house-user icon"></i> No. Int: {{ $properties->address->number_int }}
                </p>
            </div>

            <h5 class="section-title"><i class="fas fa-map-marker-alt icon"></i> Referencias:</h5>
            <img src="https://maps.googleapis.com/maps/api/staticmap?center={{ $latitude }},{{ $longitude }}&zoom=16&size=600x450&markers=color:red%7Clabel:C%7C{{ $latitude }},{{ $longitude }}&key=AIzaSyD7HfdUOFBcaGFd3hfS-MQr4X5Qi8hTGCo"
                alt="Mapa de ubicación"
                style="max-width: 100%; height: auto; border: 1px solid #ddd; border-radius: 5px;">

            <h5 class="section-title"><i class="fas fa-user-circle icon"></i> Contacto:</h5>
            <div class="contact-info">
                <p>
                    <i class="fas fa-user icon"></i> Nombre: {{ $properties->owner->name }}
                    {{ $properties->owner->last_name }}<br>
                    <i class="fas fa-envelope icon"></i> Correo Electrónico: {{ $properties->owner->email }}<br>
                    <i class="fas fa-phone icon"></i> Número de Teléfono: {{ $properties->owner->phone_number }}
                </p>
            </div>

            @if ($properties->AditionalProperties->isNotEmpty())
                <h5 class="section-title"><i class="fas fa-concierge-bell icon"></i> Servicios agregados de la
                    propiedad:
                </h5>
                @foreach ($properties->AditionalProperties as $AditionalPropertie)
                    <p>{{ $AditionalPropertie->name }}</p>
                @endforeach
            @endif

            <h5 class="section-title"><i class="fas fa-camera icon"></i> Catálogo de fotos:</h5>
            <br><br>
            @foreach ($properties->images as $property)
                <img class="images" src={{ 'https://mibien.s3.us-east-2.amazonaws.com/' . $property->url }}>
            @endforeach
        </div>
    </div>

    <div class="footer">
        Agradecemos tu confianza en <span style="color: #FFB93A;">Yo Comparto.</span> ¡Que tengas una excelente
        experiencia utilizando nuestros servicios!
    </div>
</body>

</html>
