<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Property;
use App\Models\ReportBooking;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;

class ReportBookingController extends BaseController
{
    // Lista todas las reservas junto con sus reportes asociados
    public function index()
    {
        $book = Booking::with('reportBooking')->get();
        return $this->successResponse(['data' => $book], 200);
    }

    public function create()
    {
        //
    }

    // Almacena una nueva solicitud de reporte de visita con los datos validados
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

    // Muestra una reserva específica junto con su reporte asociado
    public function show($id)
    {
        try {
            $booking = Booking::with('reportBooking')->findOrFail($id);
            return $this->successResponse(['data' => $booking], 200);
        } catch (ModelNotFoundException $e) {
            return $this->errorResponse('Resource not found', 404);
        }
    }

    public function edit($id)
    {
        //
    }

    // Actualiza una solicitud de reporte de visita con los datos proporcionados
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

    public function destroy($id)
    {
        //
    }

    // Genera un PDF con la información de una reserva y su propiedad relacionada
    public function generatePDF($id)
    {
        // Busca la reserva por su ID.
        $bookVisitId = Booking::with('reportBooking')->find($id);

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

        // Generar el PDF usando la vista 'pdf.booking_report'
        $pdf = Pdf::loadView('pdf.reportvisit_pdf', [
            'bookingData' => $bookVisitId,
            'propertyData' => $bookVisit
        ]);

        // Descargar el PDF
        return $pdf->download('booking_report.pdf');
    }
}
