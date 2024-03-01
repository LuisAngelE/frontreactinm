<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="app.css">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>
</head>

<body>
    <div class="text">
        <h3 class="text-center">Yo Comparto</h3>
    </div>

    <hr class="border border-danger border-2 opacity-50">

    <div class="text">
        <h6 class="text-center">{{ $properties->name }}</h6>
    </div>

    <br><br>

    @foreach ($properties->images as $property)
        <img class="img"src={{ 'https://mibien.s3.us-east-2.amazonaws.com/' . $property->url }}>
    @endforeach

    <div class="text">
        <h6 class="text-center">Detalles generales:</h6>
    </div>

    <div>
        <h6>Descripcion:</h6>
        {{ $properties->description }}
    </div>

    <div class="text">
        <h6 class="text-center">Precios:</h6>
    </div>

    @foreach ($properties->rules as $rule)
        <div>
            <h6>Tipo de operación: {{ $rule->name }}</h6>
            <h6>Precio de {{ $rule->name }}: {{ $rule->detail->final_price }}</h6>
        </div>
    @endforeach

    <div class="text">
        <h6 class="text-center">Amenidades:</h6>
    </div>

    <div>
        <h6>Años de antiguedad:</h6>
    </div>
    <div>
        <h6>Habitaciones:</h6>
    </div>
    <div>
        <h6>Estacionamiento:</h6>
    </div>
    <div>
        <h6>En remodelacion:</h6>
    </div>
    <div>
        <h6>Baños:</h6>
    </div>
    <div>
        <h6>Medios Baños:</h6>
    </div>
    <div>
        <h6>Metros Totales:</h6>
    </div>
    <div>
        <h6>Metros Construidos:</h6>
    </div>
    <br>

    <div class="text">
        <h6 class="text-center">Ubicación:</h6>
    </div>

    <div>
        <h6>Calle:</h6>
    </div>
    <div>
        <h6>Colonia:</h6>
    </div>
    <div>
        <h6>Codigo Postal:</h6>
    </div>
    <div>
        <h6>Estado:</h6>
    </div>
    <div>
        <h6>Municipio:</h6>
    </div>
    <div>
        <h6>No.Ext:</h6>
    </div>
    <div>
        <h6>No.Int:</h6>
    </div>

    <div class="text">
        <h6 class="text-center">Referencias:</h6>
    </div>
    {{ $properties->address->iframe }}
    <iframe class="iframe" src=frameborder="0"></iframe>




    <div class="text">
        <h6 class="text-center">Contacto:</h6>
    </div>

    <div>
        <h6>Nombre:</h6>
    </div>
    <div>
        <h6>Correo Electronico:</h6>
    </div>
    <div>
        <h6>Numero de Telefono:</h6>
    </div>

    <div>
        <h6>Apellido:</h6>
    </div>

    <div class="text">
        <h6 class="text-center">Servicios agregados de la propiedad:</h6>
    </div>

    <hr class="border border-danger border-2 opacity-50">



















</body>

</html>

<style>
    .text {
        color: #662549;
    }

    .img {
        height: 220px;
        width: 220px;
    }

    .iframe {
        height: 50px;
        width: 50px;
    }
</style>
