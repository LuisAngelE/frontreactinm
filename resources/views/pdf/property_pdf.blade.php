<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Ficha Tecnica - Yo Comparto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        .img {
            max-width: 100%;
            height: auto;
            max-height: 300px;
            object-fit: cover;
        }

        table {
            margin: auto;
            border-collapse: collapse;
            width: 80%;
            margin-bottom: 20px;
        }

        th,
        td {
            border: 1px solid black;
            padding: 10px;
            text-align: center;
        }

        .logo {
            font-size: 3em;
            /* Tamaño del logo */
            color: #FFB93A;
            /* Color del logo */
        }

        .images {
            height: 220px;
            widows: 220px;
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
    <h1 class="text-center logo">Yo Comparto</h1>
    <div class="text-end">
        <h5>ID: #{{ $properties->id }}</h5>
        <h5>{{ $properties->owner->name }}</h5>
        <h5>Tel: {{ $properties->owner->phone_number }}</h5>
    </div>
    <h2 class="text-center" style="color: #FFB93A">{{ $properties->name }}</h2><br>
    <div class="text-center">
        @if (isset($properties->images[0]))
            <img class="img" src="{{ 'https://mibien.s3.us-east-2.amazonaws.com/' . $properties->images[0]->url }}"
                alt="Property Image">
        @endif
    </div>
    <div class="text-center">
        <h5 style="color: #FFB93A">Descripción:</h5>
        <p>{{ $properties->description }}</p>
    </div>
    <div class="text-center" style="color: #FFB93A">
        <h5>Precios:</h5>
    </div>
    @foreach ($properties->rules as $rule)
        <div class="text-center">
            <p>
                Tipo de operación: {{ $rule->name }}<br>
                Precio de {{ $rule->name }}: $ {{ number_format($rule->detail->final_price, 2) }}
            </p>
        </div>
    @endforeach
    <h5 class="text-center" style="color: #FFB93A">Amenidades:</h5>
    <table>
        <tr>
            <td>
                <h6>Años de antigüedad:</h6>
            </td>
            <td>
                <h6>{{ $properties->details->age }}</h6>
            </td>
        </tr>
        <tr>
            <td>
                <h6>Habitaciones:</h6>
            </td>
            <td>
                <h6>{{ $properties->details->rooms }}</h6>
            </td>
        </tr>
        <tr>
            <td>
                <h6>Estacionamiento:</h6>
            </td>
            <td>
                <h6>{{ $properties->details->parking === 1 ? 'Sí' : 'No' }}</h6>
            </td>
        </tr>
        <tr>
            <td>
                <h6>En remodelación:</h6>
            </td>
            <td>
                <h6>{{ $properties->details->remodel === 1 ? 'Sí' : 'No' }}</h6>
            </td>
        </tr>
        <tr>
            <td>
                <h6>Baños:</h6>
            </td>
            <td>
                <h6>{{ $properties->details->bathroom }}</h6>
            </td>
        </tr>
        <tr>
            <td>
                <h6>Medios Baños:</h6>
            </td>
            <td>
                <h6>{{ $properties->details->half_bath }}</h6>
            </td>
        </tr>
        <tr>
            <td>
                <h6>Metros Totales:</h6>
            </td>
            <td>
                <h6>{{ $properties->details->size_total }} M²</h6>
            </td>
        </tr>
        <tr>
            <td>
                <h6>Metros Construidos:</h6>
            </td>
            <td>
                <h6>{{ $properties->details->size }} M</h6>
            </td>
        </tr>
    </table>
    <h5 class="text-center" style="color: #FFB93A">Ubicación:</h5>
    <div class="text-center">
        <p>
            Calle: {{ $properties->address->street_name }}<br>
            Colonia: {{ $properties->address->colony }}<br>
            Código Postal: {{ $properties->address->postal_code }}<br>
            Estado: {{ $properties->address->state->name }}<br>
            Municipio: {{ $properties->address->municipality->name }}<br>
            No. Ext: {{ $properties->address->number_building }}<br>
            No. Int: {{ $properties->address->number_int }}
        </p>
    </div>
    <h5 class="text-center" style="color: #FFB93A">Contacto:</h5>
    <div class="text-center">
        <p>
            Nombre: {{ $properties->owner->name }} {{ $properties->owner->last_name }}<br>
            Correo Electrónico: {{ $properties->owner->email }}<br>
            Número de Teléfono: {{ $properties->owner->phone_number }}
        </p>
    </div>
    @if ($properties->AditionalProperties->isNotEmpty())
        <h5 class="text-center" style="color: #FFB93A">Servicios agregados de la propiedad:</h5>
        @foreach ($properties->AditionalProperties as $AditionalPropertie)
            <div class="text-center">
                <p>{{ $AditionalPropertie->name }}</p>
            </div>
        @endforeach
    @endif
    <h5 class="text-center" style="color: #FFB93A">Catálogo de fotos:</h5> <br>
    <div class="text-center">
        @foreach ($properties->images as $property)
            <img class="images"src={{ 'https://mibien.s3.us-east-2.amazonaws.com/' . $property->url }}>
        @endforeach
    </div>
    <div class="footer">
        Agradecemos tu confianza en <span style="color: #F39F5A;">Yo Comparto.</span> ¡Que tengas una excelente
        experiencia utilizando nuestros servicios!
        <hr>
    </div>

</body>


</html>
