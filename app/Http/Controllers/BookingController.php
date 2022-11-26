<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Property;
use Illuminate\Http\Request;

class BookingController extends BaseController
{

    public function save(Request $request)
    {
        $this->validate($request, ['name' => 'required', 'date' => 'required', 'phone' => 'required', 'email' => 'required', 'property_id' => 'required',]);

        $property = Property::findOrFail($request->input('property_id'));

        Booking::create([
            'name' => $request->input('name'),
            'date' => $request->input('date'),
            'phone' => $request->input('phone'),
            'email' => $request->input('email'),
            'property_id' => $property->id,
        ]);


        return redirect()->back()->with('success', 'Booking has been sent successfully!');
    }
}
