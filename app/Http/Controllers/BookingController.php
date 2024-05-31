<?php

namespace App\Http\Controllers;

/*Las sentencias *use* se utilizan para importar clases que se utilizarán en el código, 
ya sea para definir nuevas clases, validar solicitudes o utilizar controladores existentes.*/

use App\Models\Booking;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\Visita;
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

        if ($bookVisit->images) {
            $count = 1; // Inicializa el contador fuera del bucle de imágenes.
            foreach ($bookVisit->images as $image) {
                // Para entorno local
                // $image->url = 'https://mibien.s3.us-east-2.amazonaws.com/local/properties/' . $bookVisit->id . '_' . $count;

                // Para entorno de producción
                $image->url = 'https://mibien.s3.us-east-2.amazonaws.com/production/properties/' . $bookVisit->id . '_' . $count;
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
        $request->validate([
            'name' => 'required|string',
            'last_name' => 'required|string',
            'message' => 'required',
            'phone' => 'required|string',
            'email' => 'required|email',
            'property_id' => 'required',
        ]);

        try {
            $property = Property::with('bookings', 'user')->findOrFail($request->input('property_id'));

            $book = $property->bookings()->create([
                'name' => $request->input('name'),
                'last_name' => $request->input('last_name'),
                'message' => $request->input('message'),
                'phone' => $request->input('phone'),
                'email' => $request->input('email'),
                'datetime' => $request->datetime,
            ]);

            Mail::to($property->user->email)->send(new Visita($book, $property));

            return response()->json(['success' => true, 'message' => 'Solicitud subida correctamente', 'data' => $book], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error al subir la solicitud', 'error' => $e->getMessage()], 500);
        }
    }

    public function storeMovil(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'last_name' => 'required|string',
            'message' => 'required',
            'phone' => 'required',
            'email' => 'required',
            'datetime' => 'required',
            'property_id' => 'required',
        ]);

        try {
            $property = Property::with('bookings')->findOrFail($request->input('property_id'));

            $book = Booking::create([
                'name' => $request->input('name'),
                'last_name' => $request->input('last_name'),
                'message' => $request->input('message'),
                'phone' => $request->input('phone'),
                'email' => $request->input('email'),
                'datetime' => $request->datetime,
                'user_id' => auth()->user()->id,
                'property_id' => $property->id,
            ]);

            Mail::to($property->user->email)->send(new Visita($book, $property));

            return response()->json(['success' => true, 'message' => 'Solicitud subida correctamente', 'data' => $book], 200);
        } catch (\Exception $e) {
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
