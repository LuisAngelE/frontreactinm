<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\booksend;

class BookingController extends BaseController
{

    public function save(Request $request)
    {
        $this->validate($request, ['name' => 'required', 'message' => 'required', 'phone' => 'required', 'email' => 'required', 'property_id' => 'required',]);

        $property = Property::findOrFail($request->input('property_id'));

    $booking = Booking::create([
            'name' => $request->input('name'),
            'message' => $request->input('message'),
            'phone' => $request->input('phone'),
            'email' => $request->input('email'),
            'property_id' => $property->id,
        ]);

        //!Envio de emails a usuarios
        Mail::to( $request->email)->send(new booksend($booking->email));

        return $this->successResponse(['data' => $contact], 201);
    }
}
