<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;

class PropertyController extends BaseController
{


    public function index(){
        $properties = Property::all();
        return $this->successResponse(['data' => $properties], 201);

    }
    public function save(Request $request)
    {

        $request->validate([
            'name' => 'required',
            'address' => 'required',
            'description' => 'required',
            'category_id' => 'required',
        ]);

        $property = Property::create([
            'name' => $request->input('name'),
            'address' => $request->input('address'),
            'description' => $request->input('description'),
            'category_id' => $request->input('category_id'),
            'user_id' => auth()->user()->id,
            'status' => Property::PENDING,
        ]);

        return $this->successResponse(['data' => $property], 201);
    }

    public function book(Request $request){
        $request->validate([
            'name' => 'required|string',
            'message' => 'required',
            'phone' => 'required|string',
            'email' => 'required|email',
            'property_id' => 'required',
        ]);

        $property = Property::findOrFail($request->input('property_id'));

        $property->bookings()->create([
            'name' => $request->input('name'),
            'message' => $request->input('message'),
            'phone' => $request->input('phone'),
            'email' => $request->input('email'),
        ]);
    }
}
