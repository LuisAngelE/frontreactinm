<?php

namespace App\Http\Controllers;

/*Las sentencias *use* se utilizan para importar clases que se utilizarán en el código, 
ya sea para definir nuevas clases, validar solicitudes o utilizar controladores existentes.*/

use App\Models\Booking;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\booksend;
use Illuminate\Support\Facades\Auth;

class BookingController extends BaseController
{
    public function index()
    {
        $bookVisit = Property::with('bookings')->whereHas('bookings')->get(['id', 'name']);
        return $this->successResponse(['data' => $bookVisit], 200);
    }

    public function indexTypeUser($id)
    {
        $user = Auth::user();

        $bookVisit = Property::with('bookings')
            ->where('user_id', $id)
            ->whereHas('bookings')
            ->get(['id', 'name']);

        return $this->successResponse(['data' => $bookVisit], 200);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'message' => 'required',
            'phone' => 'required|string',
            'email' => 'required|email',
        ]);

        $property = Property::with('bookings')->findOrFail($request->input('property_id'));
        $book = $property->bookings()->create([
            'name' => $request->input('name'),
            'message' => $request->input('message'),
            'phone' => $request->input('phone'),
            'email' => $request->input('email'),
        ]);

        return $book;

        //!Envio de emails a usuarios
        Mail::to($request->email)->send(new booksend($book));
    }

    public function destroy($id)
    {
        $booking = Booking::find($id);
        if (!$booking) {
            return $this->errorResponse('Visita no encontrada', 404);
        }
        $booking->delete();
        return $this->successResponse(['message' => 'Visita eliminada con éxito'], 200);
    }
}
