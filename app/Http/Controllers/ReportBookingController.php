<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Property;
use App\Models\ReportBooking;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;

class ReportBookingController extends BaseController
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $book = Booking::with('reportBooking')->get();
        return $this->successResponse(['data' => $book], 200);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'location' => 'required',
            'spaces' => 'required',
            'conservation' => 'required',
            'distribution' => 'required',
            'functionality' => 'required',
            'price' => 'required',
            'purchase_rent' => 'required',
            'because' => 'required',
            'service' => 'required',
            'report_id' => 'required',
        ]);

        try {
            $book = ReportBooking::create([
                'location' => $request->input('location'),
                'spaces' => $request->input('spaces'),
                'conservation' => $request->input('conservation'),
                'distribution' => $request->input('distribution'),
                'functionality' => $request->input('functionality'),
                'price' => $request->input('price'),
                'comments' => $request->input('comments'),
                'purchase_rent' => $request->input('purchase_rent'),
                'because' => $request->input('because'),
                'service' => $request->input('service'),
                'observations' => $request->input('observations'),
                'report_id' => $request->input('report_id'),
            ]);

            return response()->json(['success' => true, 'message' => 'Solicitud subida correctamente', 'data' => $book], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error al subir la solicitud', 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        try {
            $booking = Booking::with('reportBooking')->findOrFail($id);
            return $this->successResponse(['data' => $booking], 200);
        } catch (ModelNotFoundException $e) {
            return $this->errorResponse('Resource not found', 404);
        }
    }


    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'location' => 'required',
            'spaces' => 'required',
            'conservation' => 'required',
            'distribution' => 'required',
            'functionality' => 'required',
            'price' => 'required',
            'purchase_rent' => 'required',
            'because' => 'required',
            'service' => 'required',
            'report_id' => 'required',
        ]);

        try {
            $book = ReportBooking::findOrFail($id);

            $book->update([
                'location' => $request->input('location'),
                'spaces' => $request->input('spaces'),
                'conservation' => $request->input('conservation'),
                'distribution' => $request->input('distribution'),
                'functionality' => $request->input('functionality'),
                'price' => $request->input('price'),
                'comments' => $request->input('comments'),
                'purchase_rent' => $request->input('purchase_rent'),
                'because' => $request->input('because'),
                'service' => $request->input('service'),
                'observations' => $request->input('observations'),
                'report_id' => $request->input('report_id'),
            ]);

            return response()->json(['success' => true, 'message' => 'Solicitud actualizada correctamente', 'data' => $book], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error al actualizar la solicitud', 'error' => $e->getMessage()], 500);
        }
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
