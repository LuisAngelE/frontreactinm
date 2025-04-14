<?php

namespace App\Http\Controllers;

/*Las sentencias *use* se utilizan para importar clases que se utilizarán en el código,
ya sea para definir nuevas clases, validar solicitudes o utilizar controladores existentes.*/

use App\Mail\ClientVisit;
use App\Models\Booking;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\Visita;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class BookingController extends BaseController
{
    /**
    * Verifica que el usuario esté autenticado en la aplicación utilizando el sistema de autenticación de Sanctum.
    */
    public function __construct()
    {
        $this->middleware('auth:sanctum')->except(['index', 'indexClient' . 'indexTypeUser', 'store', 'destroy']);
    }

    /**
    * Obtiene todas las reservas pendientes con relaciones completas de propiedad,
    * ordenadas por las más recientes primero.
    */
    public function indexPending()
    {
        $bookVisit = Booking::with('property.address', 'property.details', 'property.rules', 'property.owner', 'property.userInm', 'property.images', 'property.category', 'property.views', 'property.AditionalProperties')->latest()->get();
        return $this->successResponse(['data' => $bookVisit], 200);
    }

    /**
    * Obtiene todas las reservas pendientes asociadas a un usuario (propietario o administrador inmobiliario),
    * incluyendo todos los datos relacionados de las propiedades.
    * $id ID del usuario (propietario o administrador)
    * Listado de reservas con relaciones completas
    */
    public function indexTypeUserPending($id)
    {
        $user = Auth::user();

        $bookVisit = Booking::with('property.address', 'property.details', 'property.rules', 'property.owner', 'property.userInm', 'property.images', 'property.category', 'property.views', 'property.AditionalProperties')
            ->whereHas('property', function ($query) use ($id) {
                $query->where('user_id', $id)
                    ->orWhere('userInm_id', $id);
            })
            ->latest()
            ->get();

        return $this->successResponse(['data' => $bookVisit], 200);
    }

    /**
    * Obtiene el listado completo de reservas de clientes con todas las relaciones de propiedad,
    * ordenadas desde la más reciente a la más antigua.
    */
    public function indexClient()
    {
        $bookVisit = Booking::with('property.address', 'property.details', 'property.rules', 'property.owner', 'property.userInm', 'property.images', 'property.category', 'property.views', 'property.AditionalProperties')->latest()->get();

        return $this->successResponse(['data' => $bookVisit], 200);
    }

    /**
    * Obtiene todas las reservas de un cliente específico, incluyendo todos los datos relacionados de las propiedades.
    * $id ID del cliente a consultar
    * Listado de reservas con relaciones completas, ordenadas por fecha descendente
    */
    public function indexTypeUserClient($id)
    {
        $user = Auth::user();

        $bookVisit = Booking::with('property.address', 'property.details', 'property.rules', 'property.owner', 'property.userInm', 'property.images', 'property.category', 'property.views', 'property.AditionalProperties')->where('user_id', $id)->latest()->get();

        return $this->successResponse(['data' => $bookVisit], 200);
    }

    /**
    * Muestra los detalles completos de una reserva específica y su propiedad asociada.
    * - Busca la reserva por ID incluyendo su reporte asociado
    * - Obtiene la propiedad relacionada con todos sus datos (dueño, imágenes, reglas, etc.)
    * - Genera las URLs correctas para las imágenes según el entorno (producción/test/local)
    * - Devuelve un JSON estructurado con ambos conjuntos de datos
    */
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

    /**
    * Crea una nueva reserva de visita para una propiedad y envía notificaciones por email.
    * Valida los datos de entrada, crea el registro de reserva y envía emails de confirmación
    * tanto al cliente como al propietario. Maneja errores con respuestas JSON apropiadas.
    */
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
                'status' => Booking::PENDING,
                'user_id' => $request->input('user_id'),
            ]);

            $booking = $book;

            $urlVisit = 'https://admin.yocomparto.com.mx/VisitAccept';

            $urlPropietario = 'https://admin.yocomparto.com.mx/VisitPending';

            // Enviar un correo electrónico al cliente de la visita
            Mail::to($request->input('email'))->send(new ClientVisit($book, $property, $urlVisit));

            // Enviar un correo electrónico al propietario de la propiedad
            Mail::to($property->user->email)->send(new Visita($booking, $property, $urlPropietario));

            // Responder con éxito
            return response()->json(['success' => true, 'message' => 'Solicitud subida correctamente', 'data' => $book], 200);
        } catch (\Exception $e) {
            // Manejar errores y devolver una respuesta de error
            return response()->json(['success' => false, 'message' => 'Error al subir la solicitud', 'error' => $e->getMessage()], 500);
        }
    }

    /**
    * Actualiza los datos de una reserva de visita existente.
    * Valida los campos requeridos y actualiza el registro de reserva.
    * Maneja errores de validación y excepciones con respuestas JSON apropiadas.
    */
    public function update(Request $request, $id)
    {
        try {
            // Validar la solicitud entrante
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'last_name' => 'required|string|max:255',
                'phone' => 'required|string|min:10|max:15',
                'email' => 'required|email|max:255',
                'message' => 'required|string',
                'property_id' => 'required|integer|exists:properties,id',
                'user_id' => 'required',
                'status' => 'required',
            ]);

            // Si la validación falla, devolver errores
            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()->all()], 400);
            }

            $booking = Booking::findOrFail($id);

            $booking->update([
                'name' => $request->input('name'),
                'last_name' => $request->input('last_name'),
                'phone' => $request->input('phone'),
                'email' => $request->input('email'),
                'message' =>  $request->input('message'),
                'property_id' =>  $request->input('property_id'),
                'user_id' =>  $request->input('user_id'),
                'status' =>  $request->input('status'),
            ]);

            return response()->json(['data' => $booking, 'message' => 'La visita se edito correctamente'], 200);
        } catch (\Exception $e) {
            // Manejar errores y devolver una respuesta de error
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }

    /**
    * Elimina una reserva de visita y su reporte asociado.
    * Busca la reserva por ID, elimina primero su reporte relacionado
    * y luego la reserva misma. Devuelve respuestas apropiadas
    * en caso de éxito o si la reserva no existe.
    */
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

    /**
    * Aprueba una visita pendiente cambiando su estado a "APROBADA".
    * Busca la reserva por ID verificando que esté en estado PENDIENTE.
    * Devuelve respuesta JSON con el resultado de la operación.
    */
    public function approveVisit(int $bookingId)
    {
        // Busca la reserva por su ID y que esté pendiente
        $booking = Booking::where('id', $bookingId)->where('status', Booking::PENDING)->first();

        // Verifica si se encontró la reserva
        if ($booking) {
            // Cambia el estado de la reserva a aprobado
            $booking->status = Booking::APPROVED;
            $booking->save();

            // Devuelve una respuesta indicando que la visita ha sido aprobada
            return response()->json(['message' => "La visita con ID $bookingId ha sido aprobada."], 200);
        } else {
            // Devuelve una respuesta indicando que no se encontró la reserva pendiente
            return response()->json(['message' => "No se encontró ninguna visita pendiente con el ID $bookingId."], 404);
        }
    }

    /**
    * Revierte una visita aprobada a estado PENDIENTE.
    * Busca la reserva por ID verificando que esté en estado APROBADA.
    * Actualiza el estado a PENDIENTE y retorna respuesta JSON con el resultado.
    */
    public function revertToPending(int $bookingId)
    {
        // Busca la reserva por su ID y que esté aprobada
        $booking = Booking::where('id', $bookingId)->where('status', Booking::APPROVED)->first();

        // Verifica si se encontró la reserva
        if ($booking) {
            // Cambia el estado de la reserva a pendiente
            $booking->status = Booking::PENDING;
            $booking->save();

            // Devuelve una respuesta indicando que la visita ha sido revertida a pendiente
            return response()->json(['message' => "La visita con ID $bookingId ha sido revertida a pendiente."], 200);
        } else {
            // Devuelve una respuesta indicando que no se encontró la reserva aprobada
            return response()->json(['message' => "No se encontró ninguna visita aprobada con el ID $bookingId."], 404);
        }
    }

    /**
    * Marca una visita aprobada como ASISTIDA
    * Busca la reserva por ID verificando que esté en estado APROBADA.
    * Actualiza el estado a ASISTIDA y retorna respuesta JSON con el resultado.
    */
    public function markAsAttended(int $bookingId)
    {
        // Busca la reserva por su ID y que esté aprobada
        $booking = Booking::where('id', $bookingId)->where('status', Booking::APPROVED)->first();

        // Verifica si se encontró la reserva
        if ($booking) {
            // Cambia el estado de la reserva a asistida
            $booking->status = Booking::ATTENDED;
            $booking->save();

            // Devuelve una respuesta indicando que la visita ha sido marcada como asistida
            return response()->json(['message' => "La visita con ID $bookingId ha sido marcada como asistida."], 200);
        } else {
            // Devuelve una respuesta indicando que no se encontró la reserva aprobada
            return response()->json(['message' => "No se encontró ninguna visita aprobada con el ID $bookingId."], 404);
        }
    }

    /**
    * Marca una visita aprobada como "sin asistencia".
    * Verifica que exista una reserva con el ID proporcionado y estado APROBADA,
    * actualiza su estado a WITHOUT_ASSISTANCE y retorna la respuesta correspondiente.
    */
    public function markAsWithoutAssistance(int $bookingId)
    {
        // Busca la reserva por su ID y que esté aprobada
        $booking = Booking::where('id', $bookingId)->where('status', Booking::APPROVED)->first();

        // Verifica si se encontró la reserva
        if ($booking) {
            // Cambia el estado de la reserva a sin asistencia
            $booking->status = Booking::WITHOUT_ASSISTANCE;
            $booking->save();

            // Devuelve una respuesta indicando que la visita ha sido marcada como sin asistencia
            return response()->json(['message' => "La visita con ID $bookingId ha sido marcada como sin asistencia."], 200);
        } else {
            // Devuelve una respuesta indicando que no se encontró la reserva aprobada
            return response()->json(['message' => "No se encontró ninguna visita aprobada con el ID $bookingId."], 404);
        }
    }
}
