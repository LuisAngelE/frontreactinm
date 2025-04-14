<?php

namespace App\Http\Controllers;

/*Las sentencias *use* se utilizan para importar clases que se utilizarán en el código,
ya sea para definir nuevas clases, validar solicitudes o utilizar controladores existentes.*/

use App\Models\Property;
use App\Models\Service;
use App\Models\Image;
use App\Traits\S3ImageManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\booksend;
use App\Models\AditionalProperties;
use App\Models\User;
use App\Models\usersInm;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class PropertyController extends BaseController
{
    use S3ImageManager;

    /*
    El método __construct() se llama cuando se crea una instancia del controlador y se utiliza para definir los middleware que se aplican a las rutas.
    En este caso, el middleware 'auth:sanctum' se aplica a todas las rutas del controlador, excepto a las siguientes: 'index', 'uploadImage', 'generatePDF', 'deleteImage'.
    */
    public function __construct()
    {
        $this->middleware('auth:sanctum')->except(['index', 'uploadImage', 'generatePDF', 'deleteImage']);
    }

    /*
    El método 'index' obtiene una lista de propiedades con información relacionada, como dirección, detalles, reglas, propietario, imágenes, categoría y vistas.
    Aplica filtros dinámicos a las propiedades basadas en parámetros de entrada como 'tipos', 'categorias', 'name', 'state' y 'municipality'.
    Si los parámetros 'tipos' y 'categorias' son arrays válidos, se aplican filtros de búsqueda para coincidir con servicios específicos y categorías.
    El método también filtra propiedades por nombre o dirección. Finalmente, se generan las URLs de las imágenes para cada propiedad y se devuelve la respuesta con los resultados obtenidos.
    */
    public function index(Request $request)
    {
        $properties = Property::with('address',  'address.state', 'address.municipality', 'details', 'rules', 'owner', 'userInm', 'images', 'category', 'views', 'AditionalProperties')
            ->where('status', 3)
            ->latest();

        $tipos = $request->input("tipos");
        $categorias = $request->input("categorias");
        $state = $request->input("state");
        $municipality = $request->input("municipality");

        // Verificar si $tipos y $categorias son arrays válidos
        if (!empty($tipos) && is_array($tipos) && !empty($categorias) && is_array($categorias)) {
            if (!empty(array_filter($tipos))) {
                $properties = $properties->whereHas('rules', function ($query) use ($tipos) {
                    $query->whereIn('services.name', $tipos);
                });
            }

            if (!empty(array_filter($categorias))) {
                $properties = $properties->whereHas('category', function ($query) use ($categorias) {
                    $query->whereIn('name', $categorias);
                });
            }
        }

        // Filtrar por nombre y direccion
        if ($request->has("name")) {
            $name = $request->input("name");
            $properties->where(function ($query) use ($name) {
                $query->where('name', 'like', '%' . $name . '%')
                    ->orWhereHas('address', function ($query) use ($name) {
                        $query->where('street_name', 'like', '%' . $name . '%');
                    });
            });
        }

        // Filtrar por estado
        if (!empty($state)) {
            $properties = $properties->whereHas('address.state', function ($query) use ($state) {
                $query->where('id', $state);
            });
        }

        // Filtrar por municipio
        if (!empty($municipality)) {
            $properties = $properties->whereHas('address.municipality', function ($query) use ($municipality) {
                $query->where('id', $municipality);
            });
        }

        $properties = $properties->get();

        foreach ($properties as $property) {
            $this->generateImageUrls($property);
        }

        return $this->successResponse(['data' => $properties], 200);
    }

    /*
    El método 'indexAdmin' obtiene todas las propiedades con información relacionada como dirección, detalles, reglas, propietario, usuario inmobiliario, imágenes, categoría, vistas y propiedades adicionales.
    Se filtran las propiedades con un estado de 3 (probablemente propiedades activas o disponibles), y se ordenan por la fecha más reciente.
    Luego, se generan las URLs de las imágenes para cada propiedad y se devuelve una respuesta con los resultados obtenidos.
    */
    public function indexAdmin(Request $request)
    {
        $properties = Property::with('address', 'details', 'rules', 'owner', 'userInm', 'images', 'category', 'views', 'AditionalProperties')
            ->where('status', 3)
            ->latest()
            ->get();

        foreach ($properties as $property) {
            $this->generateImageUrls($property);
        }

        return $this->successResponse(['data' => $properties], 200);
    }

    /*
    El método 'IndexPerTypeUser' obtiene las propiedades asociadas a un usuario específico, identificado por su ID.
    Primero, obtiene el usuario autenticado a través de 'Auth::user($id)'. Luego, filtra las propiedades con un estado de 3 (probablemente propiedades activas o disponibles) y que están asociadas al usuario, ya sea por 'user_id' o 'userInm_id'.
    Las propiedades se ordenan por la fecha más reciente y se recuperan junto con su información relacionada, como dirección, detalles, reglas, propietario, usuario inmobiliario, imágenes, categoría, vistas y propiedades adicionales.
    Finalmente, se generan las URLs de las imágenes para cada propiedad y se devuelve la respuesta con los resultados obtenidos.
    */
    public function IndexPerTypeUser($id)
    {
        $user = Auth::user($id);
        $properties = Property::with('address', 'details', 'rules', 'owner', 'userInm', 'images', 'category', 'views', 'AditionalProperties')
            ->where('status', 3)
            ->where(function ($query) use ($id) {
                $query->where('user_id', $id)
                    ->orWhere('userInm_id', $id);
            })
            ->latest()
            ->get();

        foreach ($properties as $property) {
            $this->generateImageUrls($property);
        }

        return $this->successResponse(['data' => $properties], 200);
    }

    /*
    El método 'store' se encarga de validar y registrar una nueva propiedad en el sistema. Primero, valida que todos los campos requeridos estén presentes en la solicitud. Si algún campo falta o es incorrecto, devuelve un error 400 con los mensajes de validación.
    Dependiendo del tipo de usuario ('type_user'), determina si la propiedad está asociada a un usuario inmobiliario (usersInm) o a un usuario autenticado, y luego crea una nueva propiedad con la información proporcionada.
    Después, asocia las reglas y detalles de la propiedad, como la edad, número de habitaciones, tamaño y otros, junto con la dirección de la propiedad. Finalmente, retorna una respuesta exitosa con los datos de la propiedad recién creada.
    */
    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'name'  => 'required',
                'description'  => 'required',
                'category_id'  => 'required',
                'rule_id'  => 'required',
                'final_price'  => 'required',
                'age'  => 'required',
                'rooms'  => 'required',
                'parking'  => 'required',
                'remodel'  => 'required',
                'bathroom'  => 'required',
                'half_bath'  => 'required',
                'size'  => 'required',
                'size_total'  => 'required',
                'postal_code'  => 'required',
                'state_id'  => 'required',
                'municipality_id'  => 'required',
                'colony' => 'required',
                'street_name' => 'required',
                'number_building' => 'required',
                'number_int' => 'required',
                'iframe' => 'required',
            ]);
            if ($validator->fails()) {
                return response()->json($validator->errors()->all(), 400);
            }
            //flujo de inmobiliaria
            $type_user = $request->type_user;

            if ($type_user === '5') {
                $user = usersInm::findOrFail($request->user_id);
                $user = $user->user_id;
            } else {
                $user = Auth::user();
                $user = $user->id;
            }


            $property = Property::create([
                'name' => $request->input('name'),
                'description' => $request->input('description'),
                'category_id' => $request->input('category_id'),
                'userInm_id' => $request->input('userInm_id'),
                'user_id' => $user,
                'status' => Property::PENDING,
            ]);

            $ruleIds = $request->input('rule_id');
            $finalPrice = $request->input('final_price');
            $commission = $request->input('commission');

            $property->rules()->attach($ruleIds, [
                'commission' => $commission,
                'final_price' => $finalPrice,
            ]);

            $property->details()->create([
                'age' => $request->input('age',),
                'rooms' => $request->input('rooms',),
                'parking' => $request->input('parking',),
                'remodel' => $request->input('remodel',),
                'bathroom' => $request->input('bathroom',),
                'half_bath' => $request->input('half_bath',),
                'size' => $request->input('size',),
                'size_total' => $request->input('size_total',),
            ]);
            $property->address()->create([
                'postal_code' => $request->input('postal_code'),
                'state_id' => $request->input('state_id'),
                'municipality_id' => $request->input('municipality_id'),
                'colony' => $request->input('colony'),
                'street_name' => $request->input('street_name'),
                'number_building' => $request->input('number_building'),
                'number_int' => $request->input('number_int'),
                'iframe' => $request->input('iframe'),
            ]);
            return $this->successResponse(['data' => $property, "message" => 'La propiedad se registro correctamente'], 201);
        } catch (e) {
            return response()->json(['message' => e . message], 500);
        }
    }

    /*
    El método 'update' permite actualizar los detalles de una propiedad existente. Primero, valida que todos los campos requeridos estén presentes en la solicitud; si alguno falta o es incorrecto, se devuelve un error 400 con los mensajes de validación.
    Luego, busca la propiedad por su ID y actualiza sus atributos principales como nombre, descripción, categoría, usuario inmobiliario y estado.
    A continuación, actualiza las reglas asociadas a la propiedad, eliminando las reglas anteriores y asociando las nuevas con los valores de precio final y comisión proporcionados.
    También actualiza los detalles de la propiedad, como edad, número de habitaciones, estacionamientos, remodelaciones, baños, tamaño y más. Finalmente, actualiza la dirección de la propiedad con la nueva información y devuelve la propiedad actualizada con un mensaje de éxito.
    */
    public function update(Request $request, $id)
    {
        try {
            $vali = Validator::make($request->all(), [
                'name'  => 'required',
                'description'  => 'required',
                'category_id'  => 'required',
                'rule_id'  => 'required',
                'final_price'  => 'required',
                'age'  => 'required',
                'rooms'  => 'required',
                'parking'  => 'required',
                'remodel'  => 'required',
                'bathroom'  => 'required',
                'half_bath'  => 'required',
                'size'  => 'required',
                'size_total'  => 'required',
                'postal_code'  => 'required',
                'state_id'  => 'required',
                'municipality_id'  => 'required',
                'colony' => 'required',
                'street_name' => 'required',
                'number_building' => 'required',
                'number_int' => 'required',
                'iframe' => 'required',
            ]);

            if ($vali->fails()) {
                return response()->json($vali->errors()->all(), 400);
            }

            $property = Property::findOrFail($id);

            $property->update([
                'name' => $request->input('name'),
                'description' => $request->input('description'),
                'category_id' => $request->input('category_id'),
                'userInm_id' => $request->input('userInm_id'),
                'status' =>  $request->input('status'),
            ]);


            $ruleIds = $request->input('rule_id');
            $finalPrice = $request->input('final_price');
            $commission = $request->input('commission');

            $property->rules()->detach();

            $property->rules()->attach($ruleIds, [
                'final_price' => $finalPrice,
                'commission' => $commission,
            ]);

            $property->details()->update([
                'age' => $request->input('age',),
                'rooms' => $request->input('rooms',),
                'parking' => $request->input('parking',),
                'remodel' => $request->input('remodel',),
                'bathroom' => $request->input('bathroom',),
                'half_bath' => $request->input('half_bath',),
                'size' => $request->input('size',),
                'size_total' => $request->input('size_total',),
            ]);
            $property->address()->update([
                'postal_code' => $request->input('postal_code'),
                'state_id' => $request->input('state_id'),
                'municipality_id' => $request->input('municipality_id'),
                'colony' => $request->input('colony'),
                'street_name' => $request->input('street_name'),
                'number_building' => $request->input('number_building'),
                'number_int' => $request->input('number_int'),
                'iframe' => $request->input('iframe'),
            ]);
            return $property;
            return $this->response()->json(['data' => $property, 'message' => 'La propiedad se edito correctamente'], 201);
        } catch (e) {
            return response()->json(['message' => e . message], 500);
        }
    }

    /*
    El método 'uploadImage' permite cargar una imagen para una propiedad específica. Primero, valida que la solicitud contenga un archivo de imagen. Si la validación falla, devuelve un error 400 con los mensajes de error.
    Luego, busca la propiedad por su ID y cuenta cuántas imágenes están asociadas a ella. Si el archivo de imagen está presente, se obtiene su contenido y se convierte a base64, luego se guarda en el sistema de almacenamiento utilizando una función llamada 'saveImages'.
    La imagen guardada se asocia con la propiedad en la base de datos. Después de guardar la imagen, el método vuelve a cargar la propiedad con sus relaciones y servicios adicionales y devuelve la propiedad actualizada junto con los servicios en formato JSON con un código de éxito 201.
    */
    public function uploadImage(Request $request, $property_id)
    {
        try {
            $validate = Validator::make($request->all(), [
                'file' => 'required|image'
            ]);

            if ($validate->fails()) {
                return response()->json($validate->errors()->all(), 400);
            }

            // $id=1;
            $propert = Property::withCount('images')->findOrFail($property_id);
            $property = Property::with('address', 'address.state', 'address.municipality', 'details', 'rules', 'owner', 'userInm', 'images', 'category', 'views', 'AditionalProperties')->findOrFail($property_id);
            $services = AditionalProperties::where('property_id', $property->id)->get();
            // if (!$request->hasFile('image'))
            //     return $this->errorResponse('No se ha seleccionado ninguna imagen', 400);
            if ($request->hasFile('file')) {
                $count = $propert->images_count != 0 ? $propert->images_count + 1 : 1;
                $image = file_get_contents($request->file('file')->path());
                $base64Image = base64_encode($image);
                $path = "properties";
                $url = $this->saveImages($base64Image, "properties", $property->id . '_' . $count);
                $property->images()->create([
                    "url" => $url,
                ]);
                $count++;
                $property = Property::with('address', 'address.state', 'address.municipality', 'details', 'rules', 'owner', 'userInm', 'images', 'category', 'views', 'AditionalProperties')->findOrFail($property_id);


                return $this->successResponse(['data' => $property, 'services' => $services], 201);
            }
        } catch (e) {
            return response()->json(['message' => e . message], 500);
        }
    }

    /*
    El método 'getPendingProperties' obtiene todas las propiedades que tienen un estado de "PENDING". Carga las relaciones necesarias para obtener detalles completos de las propiedades. Luego, recorre cada propiedad generando las URLs de las imágenes asociadas. Finalmente, devuelve las propiedades en formato JSON con un código de éxito 200.
    */
    public function getPendingProperties()
    {
        $properties = Property::with('address', 'details', 'rules', 'owner', 'userInm', 'images', 'category', 'views', 'AditionalProperties')
            ->where('status', Property::PENDING)->latest()->get();

        foreach ($properties as $property) {
            $this->generateImageUrls($property);
        }

        return $this->successResponse(['data' => $properties], 200);
    }

    /*
    El método 'getPendingPropertiesuser' obtiene todas las propiedades con estado "PENDING" asociadas a un usuario específico. Filtra las propiedades que pertenecen al usuario autenticado o a un usuario inmobiliario. Carga las relaciones necesarias para obtener los detalles completos de las propiedades. Luego, recorre cada propiedad generando las URLs de las imágenes asociadas. Finalmente, devuelve las propiedades en formato JSON con un código de éxito 200.
    */
    public function getPendingPropertiesuser($id)
    {
        $user = Auth::user($id);
        $properties = Property::with('address', 'details', 'rules', 'owner', 'userInm', 'images', 'category', 'views', 'AditionalProperties')
            ->where('status', Property::PENDING)
            ->where(function ($query) use ($id) {
                $query->where('user_id', $id)
                    ->orWhere('userInm_id', $id);
            })
            ->latest()
            ->get();

        foreach ($properties as $property) {
            $this->generateImageUrls($property);
        }

        return $this->successResponse(['data' => $properties], 200);
    }

    /*
    Esta función publica una propiedad pendiente dada su ID.
    Busca la propiedad con el estado "pendiente" y, si existe, cambia su estado a "publicada".
    Si no se encuentra, devuelve un mensaje indicando que no fue encontrada.
    */
    public function publishProperty(int $propertyId)
    {
        $property = Property::where('id', $propertyId)->where('status', Property::PENDING)->first();
        if ($property) {
            $property->status = Property::PUBLISHED;
            $property->save();

            return "La propiedad con ID $propertyId ha sido publicada.";
        } else {
            return "No se encontró ninguna propiedad pendiente con el ID $propertyId.";
        }
    }

    /*
    Esta función cambia el estado de una propiedad publicada a pendiente, dado su ID.
    Busca la propiedad con el estado "publicada" y, si existe, cambia su estado a "pendiente".
    Si no se encuentra, devuelve un mensaje indicando que no fue encontrada.
    */
    public function BackPublishProperty(int $propertyId)
    {
        $property = Property::where('id', $propertyId)->where('status', Property::PUBLISHED)->first();
        if ($property) {
            $property->status = Property::PENDING;
            $property->save();

            return "La propiedad con ID $propertyId ha sido pendiente.";
        } else {
            return "No se encontró ninguna propiedad pendiente con el ID $propertyId.";
        }
    }

    /*
    Este endpoint muestra los detalles de una propiedad con su ID, incluyendo relaciones como dirección, detalles, propietario e imágenes.
    También obtiene los servicios adicionales relacionados con la propiedad.
    */
    public function show($id)
    {
        $property = Property::with('address', 'address.state', 'address.municipality', 'details', 'rules', 'owner', 'userInm', 'images', 'category', 'views', 'AditionalProperties')->find($id);
        $services = AditionalProperties::where('property_id', $id)->get();
        return $this->successResponse(['data' => $property, "services" => $services], 201);
    }

    /*
    Este endpoint muestra los detalles completos de una propiedad para el administrador, dada su ID.
    Recupera la propiedad con sus relaciones y obtiene los servicios adicionales relacionados.
    */
    public function showAdmin($id)
    {
        $property = Property::with('address', 'address.state', 'address.municipality', 'details', 'rules', 'owner', 'userInm', 'images', 'category', 'views', 'AditionalProperties')->find($id);
        $services = AditionalProperties::where('property_id', $id)->get();
        return $this->successResponse(['data' => $property, "services" => $services], 201);
    }


    /*
    Este endpoint elimina una propiedad dada su ID.
    Elimina primero las propiedades adicionales y las reservas asociadas,
    y luego elimina la propiedad de la base de datos.
    */
    public function destroy($id)
    {
        $property = Property::findOrFail($id);
        $property->aditionalProperties()->delete();
        $property->bookings()->delete();
        $property->delete();
        return $this->successResponse(['message' => 'La propiedad se ha eliminado exitosamente'], 200);
    }

    /*Este código define una función countProperty que cuenta el número total de propiedades almacenadas en la base de datos utilizando el método count()*/
    public function countProperty()
    {
        $count = Property::count();
        return $this->successResponse(['count' => $count]);
    }

    /*Este código define una función countRent que cuenta el número de propiedades que tienen la regla "Renta" en la base de datos.*/
    public function countRent()
    {
        $propertiesForRent = Property::whereHas('rules', function ($query) {
            $query->where('name', '=', 'Renta');
        })->count();

        return response()->json(['propertiesForRent' => $propertiesForRent]);
    }

    /*Este código define una función llamada countVent que cuenta la cantidad de propiedades disponibles para venta en la base de datos.*/
    public function countVent()
    {
        $propertiesForSale = Property::whereHas('rules', function ($query) {
            $query->where('name', '=', 'Venta');
        })->count();

        return response()->json(['propertiesForSale' => $propertiesForSale]);
    }

    /*
    Este endpoint elimina una propiedad por su ID, eliminando primero las propiedades adicionales y reservas asociadas,
    y luego la propiedad de la base de datos.
    */
    public function deleteImage(Request $request)
    {
        $this->validate(
            $request,
            [
                'image_id' => 'required',
                'path' => 'required'
            ]
        );
        $this->deleteImageByUrl($request->path);
        //$this->deleteImageByUrl('/properties/78');
        $image = Image::where('imageable_id', $request->image_id)
            ->where('url', $request->path)
            ->delete();
        if (!$image) {
            return response()->json(['message' => 'No se encontro imagen'], 404);
        }
        return response()->json(['message' => 'Image deleted successfully'], 200);
    }

    /*
    Este endpoint genera un archivo PDF con los detalles de una propiedad dada su ID.
    Recupera la propiedad junto con sus relaciones y, si no está pendiente, genera un PDF con la información y las coordenadas de la propiedad.
    Si no se encuentra la propiedad, retorna un error 404.
    */
    public function generatePDF(Request $request, $id)
    {
        $properties = Property::with('address', 'details', 'rules', 'owner', 'userInm', 'images', 'category', 'views', 'AditionalProperties')
            ->where('status', '!=', Property::PENDING)
            ->find($id);

        if (!$properties) {
            return response()->json(['error' => 'Propiedad no encontrada'], 404);
        }

        $iframe_src = $properties->address->iframe;
        $coordinates = $this->extractCoordinates($iframe_src);

        $pdf = Pdf::loadView('pdf.property_pdf', [
            'properties' => $properties,
            'latitude' => $coordinates['latitude'],
            'longitude' => $coordinates['longitude']
        ]);

        return $pdf->download('propiedades.pdf');
    }

    /*
    Esta función extrae las coordenadas de latitud y longitud de un iframe dado.
    Utiliza expresiones regulares para obtener los valores de latitud y longitud desde el atributo `src` del iframe.
    Si no se encuentran las coordenadas, devuelve "No disponible".
    */
    private function extractCoordinates($iframe_src)
    {
        preg_match('/2d(-?[0-9\.]+)/', $iframe_src, $longitude_matches);
        preg_match('/3d(-?[0-9\.]+)/', $iframe_src, $latitude_matches);

        $longitude = $longitude_matches[1] ?? 'No disponible';
        $latitude = $latitude_matches[1] ?? 'No disponible';

        return [
            'latitude' => $latitude,
            'longitude' => $longitude
        ];
    }

    /*
    Esta función genera las URLs completas de las imágenes asociadas a una propiedad.
    Dependiendo del entorno (producción, prueba o local), se asigna una ruta base diferente para las imágenes almacenadas en S3.
    Si la propiedad tiene imágenes, se les asigna la URL correspondiente con el nombre de la propiedad y un contador.
    */
    private function generateImageUrls($property)
    {
        $environment = env('APP_ENV', 'local');
        if ($environment === 'production') {
            $path = 'https://mibien.s3.us-east-2.amazonaws.com/production/properties/';
        } elseif ($environment === 'test') {
            $path = 'https://mibien.s3.us-east-2.amazonaws.com/test/properties/';
        } else {
            $path = 'https://mibien.s3.us-east-2.amazonaws.com/local/properties/';
        }
        if ($property->images) {
            $count = 1;
            foreach ($property->images as $image) {
                $image->url = $path . $property->id . '_' . $count;
                $count++;
            }
        }
        return $property;
    }

    /*
    Este endpoint cambia el estado de una propiedad a "vendida" dada su ID.
    Busca la propiedad con el estado "publicada" y, si existe, cambia su estado a "vendida".
    Si no se encuentra la propiedad, retorna un error 404.
    */
    public function SOLD(int $propertyId)
    {
        $property = Property::where('id', $propertyId)->where('status', Property::PUBLISHED)->first();

        if ($property) {
            $property->status = Property::SOLD;
            $property->save();

            return response()->json(['message' => "La propiedad con ID $propertyId ha sido marcada como vendida."], 200);
        } else {
            return response()->json(['message' => "No se encontró ninguna propiedad publicada con el ID $propertyId."], 404);
        }
    }

    /*
    Este endpoint cambia el estado de una propiedad de "vendida" a "publicada" dada su ID.
    Busca la propiedad con el estado "vendida" y, si existe, cambia su estado a "publicada".
    Si no se encuentra la propiedad, retorna un error 404.
    */
    public function SoldToPublished(int $propertyId)
    {
        $property = Property::where('id', $propertyId)->where('status', Property::SOLD)->first();

        if ($property) {
            $property->status = Property::PUBLISHED;
            $property->save();

            return response()->json(['message' => "La propiedad con ID $propertyId ha sido marcada como publicada."], 200);
        } else {
            return response()->json(['message' => "No se encontró ninguna propiedad vendida con el ID $propertyId."], 404);
        }
    }

    /*
    Este endpoint obtiene todas las propiedades con estado "vendida", incluyendo sus relaciones.
    Genera las URLs de las imágenes para cada propiedad antes de retornar la respuesta.
    */
    public function getSOLD()
    {
        $properties = Property::with('address',  'address.state', 'address.municipality', 'details', 'rules', 'owner', 'userInm', 'images', 'category', 'views', 'AditionalProperties')
            ->where('status', Property::SOLD)->latest()->get();

        foreach ($properties as $property) {
            $this->generateImageUrls($property);
        }

        return $this->successResponse(['data' => $properties], 200);
    }

    /*
    Este endpoint obtiene todas las propiedades vendidas asociadas a un usuario (por ID).
    Filtra por `user_id` o `userInm_id` y carga las relaciones necesarias.
    También genera las URLs de las imágenes para cada propiedad.
    */
    public function getSOLDTypeUser($id)
    {
        $user = Auth::user($id);
        $properties = Property::with('address', 'address.state', 'address.municipality', 'details', 'rules', 'owner', 'userInm', 'images', 'category', 'views', 'AditionalProperties')
            ->where('status', Property::SOLD)
            ->where(function ($query) use ($id) {
                $query->where('user_id', $id)
                    ->orWhere('userInm_id', $id);
            })
            ->latest()
            ->get();

        foreach ($properties as $property) {
            $this->generateImageUrls($property);
        }

        return $this->successResponse(['data' => $properties], 200);
    }

    /*
    Este endpoint cambia el estado de una propiedad a "rentada" dada su ID.
    Busca la propiedad con el estado "publicada" y, si existe, actualiza su estado a "rentada".
    Si no se encuentra, retorna un error 404.
    */
    public function RENTED(int $propertyId)
    {
        $property = Property::where('id', $propertyId)->where('status', Property::PUBLISHED)->first();

        if ($property) {
            $property->status = Property::RENTED;
            $property->save();

            return response()->json(['message' => "La propiedad con ID $propertyId ha sido marcada como rentada."], 200);
        } else {
            return response()->json(['message' => "No se encontró ninguna propiedad publicada con el ID $propertyId."], 404);
        }
    }

    /*
    Este endpoint cambia el estado de una propiedad de "rentada" a "publicada" dada su ID.
    Busca la propiedad con estado "rentada" y, si existe, actualiza su estado a "publicada".
    Si no se encuentra, retorna un error 404.
    */
    public function RentedToPublished(int $propertyId)
    {
        $property = Property::where('id', $propertyId)->where('status', Property::RENTED)->first();

        if ($property) {
            $property->status = Property::PUBLISHED;
            $property->save();

            return response()->json(['message' => "La propiedad con ID $propertyId ha sido publicada."], 200);
        } else {
            return response()->json(['message' => "No se encontró ninguna propiedad publicada con el ID $propertyId."], 404);
        }
    }

    /*
    Este endpoint obtiene todas las propiedades con estado "rentada", incluyendo sus relaciones.
    Genera las URLs de las imágenes para cada propiedad antes de retornar la respuesta.
    */
    public function getRENTED()
    {
        $properties = Property::with('address',  'address.state', 'address.municipality', 'details', 'rules', 'owner', 'userInm', 'images', 'category', 'views', 'AditionalProperties')
            ->where('status', Property::RENTED)->latest()->get();

        foreach ($properties as $property) {
            $this->generateImageUrls($property);
        }

        return $this->successResponse(['data' => $properties], 200);
    }

    /*
    Este endpoint obtiene todas las propiedades con estado "rentada" asociadas a un usuario o asesor inmobiliario específico.
    Incluye sus relaciones y genera las URLs de las imágenes antes de devolver la respuesta.
    */
    public function getRENTEDTypeUser($id)
    {
        $user = Auth::user($id);
        $properties = Property::with('address', 'address.state', 'address.municipality', 'details', 'rules', 'owner', 'userInm', 'images', 'category', 'views', 'AditionalProperties')
            ->where('status', Property::RENTED)
            ->where(function ($query) use ($id) {
                $query->where('user_id', $id)
                    ->orWhere('userInm_id', $id);
            })
            ->latest()
            ->get();

        foreach ($properties as $property) {
            $this->generateImageUrls($property);
        }

        return $this->successResponse(['data' => $properties], 200);
    }
}
