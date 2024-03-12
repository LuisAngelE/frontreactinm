<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{ asset('app.css') }}">
    <title>Ficha Tecnica - Yo Comparto</title>
    <link href="{{ asset('https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css') }}" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="{{ asset('https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js') }}"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>
</head>

<body>
    <div class="text">
        <h2 class="text-center">Yo Comparto</h2>
    </div>

    <hr class="border border-danger border-2 opacity-50">

    <div class="text-end">
        <h6>ID: #{{ $properties->id }}</h6>
        <h6>{{ $properties->owner->phone_number }}</h6>
    </div>

    <div class="text">
        <h4 class="text-center">{{ $properties->name }}</h4>
    </div><br>

    @foreach ($properties->images as $property)
        <img class="img"src={{ 'https://mibien.s3.us-east-2.amazonaws.com/' . $property->url }}>
    @endforeach

    <div class="text">
        <h6 class="text-center">Detalles generales:</h6>
    </div>
    <div class="text-center">
        <h6>Descripcion:</h6>
        {{ $properties->description }}
    </div>

    <hr class="border border-danger border-2 opacity-50">

    <div class="text">
        <h6 class="text-center">Precios:</h6>
    </div>
    <div class="text-center">
        @foreach ($properties->rules as $rule)
            <h6>Tipo de operación:</h6>
            {{ $rule->name }}
            <h6>Precio de {{ $rule->name }}:</h6>
            $ {{ $rule->detail->final_price }}
        @endforeach

    </div>

    <hr class="border border-danger border-2 opacity-50">

    <div class="text">
        <h6 class="text-center">Amenidades:</h6>
    </div>
    <div class="text-center">
        <h6>Años de antiguedad:</h6>
        {{ $properties->details->age }}

        <h6>Habitaciones:</h6>
        {{ $properties->details->rooms }}

        <h6>Estacionamiento:</h6>
        {{ $properties->details->parking === 1 ? 'Si' : 'No' }}

        <h6>En remodelacion:</h6>
        {{ $properties->details->remodel === 1 ? 'Si' : 'No' }}

        <h6>Baños:</h6>
        {{ $properties->details->bathroom }}

        <h6>Medios Baños:</h6>
        {{ $properties->details->half_bath }}

        <h6>Metros Totales:</h6>
        {{ $properties->details->size_total }}M²

        <h6>Metros Construidos:</h6>
        {{ $properties->details->size }}M
    </div>

    <hr class="border border-danger border-2 opacity-50">

    <div class="text">
        <h6 class="text-center">Ubicación:</h6>
    </div>
    <div class="text-center">
        <h6>Calle:</h6>
        {{ $properties->address->street_name }}

        <h6>Colonia:</h6>
        {{ $properties->address->colony }}

        <h6>Codigo Postal:</h6>
        {{ $properties->address->postal_code }}

        <h6>Estado:</h6>
        {{ $properties->address->state->name }}

        <h6>Municipio:</h6>
        {{ $properties->address->municipality->name }}

        <h6>No.Ext:</h6>
        {{ $properties->address->number_building }}

        <h6>No.Int:</h6>
        {{ $properties->address->number_int }}
    </div>
    <hr class="border border-danger border-2 opacity-50">

    <div class="text">
        <h6 class="text-center">Contacto:</h6>
    </div>
    <div class="text-center">
        <h6>Nombre:</h6>
        {{ $properties->owner->name }}

        <h6>Correo Electronico:</h6>
        {{ $properties->owner->email }}

        <h6>Numero de Telefono:</h6>
        {{ $properties->owner->phone_number }}

        <h6>Apellido:</h6>
        {{ $properties->owner->last_name }}
    </div>

    @if ($properties->AditionalProperties->isNotEmpty())
        <hr class="border border-danger border-2 opacity-50">

        <div class="text">
            <h6 class="text-center">Servicios agregados de la propiedad:</h6>
        </div>
        @foreach ($properties->AditionalProperties as $AditionalPropertie)
            <h6 class="text-center">
                {{ $AditionalPropertie->name }}
            </h6>
        @endforeach
    @endif


</body>

</html>

<style>
    .text {
        color: #FFB93A;
    }

    .img {
        height: 220px;
        width: 220px;
        display: flex;
        justify-content: center;
        align-items: center;

    }
</style>
