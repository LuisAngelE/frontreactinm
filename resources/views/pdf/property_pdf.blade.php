<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Ficha Tecnica - Yo Comparto</title>
    <link href="{{ asset('https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css') }}" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="{{ asset('https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js') }}"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>
    <style>
        table {
            margin: auto;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid black;
            padding: 10px;
            text-align: center;
        }
    </style>
</head>

<body>
    <h1 class="text-center" style="color: #FFB93A">Yo Comparto</h1>

    <hr class="border border-danger border-2 opacity-50">

    <div class="text-end">
        <h5>ID: #{{ $properties->id }}</h5>

        <h5>Tel: {{ $properties->owner->phone_number }}</h5>
    </div>

    <h2 class="text-center" style="color: #FFB93A"> {{ $properties->name }}</h2><br>

    @foreach ($properties->images as $property)
        <img class="img"src={{ 'https://mibien.s3.us-east-2.amazonaws.com/' . $property->url }}>
    @endforeach

    <div class="text-center">
        <h5 style="color: #FFB93A">Descripcion:</h5>
        <h6>{{ $properties->description }}</h6>
    </div>

    <div class="text-center" style="color: #FFB93A">
        <h5>Precios:</h5>
    </div>

    @foreach ($properties->rules as $rule)
        <div class="text-center">
            <h6>
                Tipo de operación:
                {{ $rule->name }}
            </h6>
        </div>
        <div class="text-center">
            <h6>
                Precio de {{ $rule->name }}:
                $ {{ number_format($rule->detail->final_price, 2) }}
            </h6>
        </div>
    @endforeach

    <h5 class="text-center" style="color: #FFB93A">Amenidades:</h5>
    <table border="1">
        <tr>
            <td>
                <h6>Años de antiguedad:</h6>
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
                <h6>
                    {{ $properties->details->parking === 1 ? 'Si' : 'No' }}
                </h6>
            </td>
        </tr>
        <tr>
            <td>
                <h6>En remodelacion:</h6>
            </td>
            <td>
                <h6>
                    {{ $properties->details->remodel === 1 ? 'Si' : 'No' }}
                </h6>
            </td>
        </tr>
        <tr>
            <td>
                <h6>Baños:</h6>
            </td>
            <td>
                <h6>
                    {{ $properties->details->bathroom }}
                </h6>
            </td>
        </tr>
        <tr>
            <td>
                <h6>Medios Baños:</h6>
            </td>
            <td>
                <h6>
                    {{ $properties->details->half_bath }}
                </h6>
            </td>
        </tr>
        <tr>
            <td>
                <h6>Metros Totales:</h6>
            </td>
            <td>
                <h6>
                    {{ $properties->details->size_total }} M²
                </h6>
            </td>
        </tr>
        <tr>
            <td>
                <h6>Metros Construidos:</h6>
            </td>
            <td>
                <h6>
                    {{ $properties->details->size }} M
                </h6>
            </td>
        </tr>
    </table>

    <h5 class="text-center" style="color: #FFB93A">Ubicación:</h5>
    <div class="text-center">
        <h6>
            Calle: {{ $properties->address->street_name }}
            <br>
            Colonia: {{ $properties->address->colony }}
            <br>
            Codigo Postal: {{ $properties->address->postal_code }}
            <br>
            Estado: {{ $properties->address->state->name }}
            <br>
            Municipio: {{ $properties->address->municipality->name }}
            <br>
            No.Ext: {{ $properties->address->number_building }}
            <br>
            No.Int: {{ $properties->address->number_int }}
        </h6>
    </div>

    <h5 class="text-center" style="color: #FFB93A">Contacto:</h5>
    <div class="text-center">
        <h6>
            Nombre:
            {{ $properties->owner->name }}
            <br>
            Apellido:
            {{ $properties->owner->last_name }}
            <br>
            Correo Electronico:
            {{ $properties->owner->email }}
            <br>
            Numero de Telefono:
            {{ $properties->owner->phone_number }}
        </h6>
    </div>

    @if ($properties->AditionalProperties->isNotEmpty())
        <h5 class="text-center" style="color: #FFB93A">Servicios agregados de la propiedad:</h5>
        @foreach ($properties->AditionalProperties as $AditionalPropertie)
            <div class="text-center">
                <h6>
                    {{ $AditionalPropertie->name }}
                </h6>
            </div>
        @endforeach
    @endif
</body>

</html>
<style>
    .img {
        height: 220px;
        width: 220px;
        display: flex;
        justify-content: center;
        align-items: center;

    }
</style>
