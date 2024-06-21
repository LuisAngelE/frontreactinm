<?php

namespace App\Http\Controllers;

/*Las sentencias *use* se utilizan para importar clases que se utilizarán en el código, 
ya sea para definir nuevas clases, validar solicitudes o utilizar controladores existentes.*/

use App\Models\Booking;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\Visita;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class BookingController extends BaseController
{
    public function __construct()
    {
        $this->middleware('auth:sanctum')->except(['index', 'indexTypeUser', 'store', 'destroy']);
    }

    public function index()
    {
        $bookVisit = Property::with('bookings')->whereHas('bookings')->get(['id', 'name']);
        return $this->successResponse(['data' => $bookVisit], 200);
    }

    public function indexTypeUser($id)
    {
        $user = Auth::user();

        $bookVisit = Property::with('bookings')
            ->where(function ($query) use ($id) {
                $query->where('user_id', $id)
                    ->orWhere('userInm_id', $id);
            })
            ->whereHas('bookings')
            ->get(['id', 'name']);

        return $this->successResponse(['data' => $bookVisit], 200);
    }

    public function showVisit($id)
    {
        // Busca la reserva por su ID.
        $bookVisitId = Booking::with('reportBooking')->findOrFail($id);

        if (!$bookVisitId) {
            return response()->json(['error' => 'Booking not found'], 404);
        }

        // Busca la propiedad relacionada con la reserva junto con sus bookings, imágenes, reglas, propietario y usuario de Inm.
        $bookVisit = Property::with('owner', 'userInm', 'rules', 'images')->find($bookVisitId->property_id);

        if (!$bookVisit) {
            return response()->json(['error' => 'Property not found'], 404);
        }

        // Obtener el entorno de la aplicación
        $environment = env('APP_ENV', 'local');
        if ($environment === 'production') {
            $path = 'https://mibien.s3.us-east-2.amazonaws.com/production/properties/';
        } elseif ($environment === 'test') {
            $path = 'https://mibien.s3.us-east-2.amazonaws.com/test/properties/';
        } else {
            $path = 'https://mibien.s3.us-east-2.amazonaws.com/local/properties/';
        }

        // Actualizar la URL de las imágenes de la propiedad
        if ($bookVisit->images) {
            $count = 1; // Inicializa el contador fuera del bucle de imágenes.
            foreach ($bookVisit->images as $image) {
                $image->url = $path . $bookVisit->id . '_' . $count;
                $count++;
            }
        }

        // Si la propiedad existe, devuelve los detalles en una respuesta exitosa.
        return response()->json([
            'bookingData' => $bookVisitId,
            'propertyData' => $bookVisit
        ]);
    }

    public function store(Request $request)
    {
        try {
            // Validar la solicitud entrante
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'phone' => 'required|string|min:10|max:15',
                'email' => 'required|email|max:255',
                'last_name' => 'required|string|max:255',
                'message' => 'required|string',
                'property_id' => 'required|integer|exists:properties,id',
            ]);

            // Si la validación falla, devolver errores
            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()->all()], 400);
            }

            // Buscar la propiedad con sus reservas
            $property = Property::with('bookings')->findOrFail($request->input('property_id'));

            // Crear una nueva reserva
            $book = Booking::create([
                'name' => $request->input('name'),
                'phone' => $request->input('phone'),
                'email' => $request->input('email'),
                'last_name' => $request->input('last_name'),
                'message' => $request->input('message'),
                'property_id' => $property->id,
            ]);

            // Enviar un correo electrónico al propietario de la propiedad
            Mail::to($property->user->email)->send(new Visita($book, $property));

            // Responder con éxito
            return response()->json(['success' => true, 'message' => 'Solicitud subida correctamente', 'data' => $book], 200);
        } catch (\Exception $e) {
            // Manejar errores y devolver una respuesta de error
            return response()->json(['success' => false, 'message' => 'Error al subir la solicitud', 'error' => $e->getMessage()], 500);
        }
    }

    public function destroy($id)
    {
        $booking = Booking::find($id);
        $booking->reportBooking()->delete();
        if (!$booking) {
            return $this->errorResponse('Visita no encontrada', 404);
        }
        $booking->delete();
        return $this->successResponse(['message' => 'Visita eliminada con éxito'], 200);
    }
}
