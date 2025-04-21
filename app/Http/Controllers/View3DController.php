<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Property;
use App\Models\View3D;

class View3DController extends Controller
{

    /**
     * Muestra todas las vistas 3D disponibles.
     */
    public function index()
    {
        $views = View3D::all();
        return response()->json(['data' => $views], 200);
    }

    /**
     * Crea y almacena una nueva vista 3D asociada a una propiedad existente.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'link' => 'required|string|url',
            'property_id' => 'required|exists:properties,id',
        ]);

        $view3D = View3D::create([
            'link' => $validated['link'],
            'property_id' => $validated['property_id'],
        ]);

        return response()->json(['data' => $view3D], 201);
    }

    /**
     * Muestra una vista 3D específica por su ID.
     */
    public function show($id)
    {
        $view3D = View3D::find($id);

        if (!$view3D) {
            return response()->json(['message' => 'Vista 3D no encontrada'], 404);
        }

        return response()->json(['data' => $view3D], 200);
    }
    
    /**
     * Actualiza una vista 3D específica por su ID.
     */
    public function update(Request $request, $id)
    {
        $view3D = View3D::find($id);

        if (!$view3D) {
            return response()->json(['message' => 'Vista 3D no encontrada'], 404);
        }

        $validated = $request->validate([
            'link' => 'sometimes|required|string|url',
        ]);

        $view3D->update($validated);

        return response()->json(['data' => $view3D], 200);
    }

    /**
     * Elimina una vista 3D específica por su ID.
     */
    public function destroy($id)
    {
        $view3D = View3D::find($id);

        if (!$view3D) {
            return response()->json(['message' => 'Vista 3D no encontrada'], 404);
        }

        $view3D->delete();

        return response()->json(['message' => 'La vista 3D se eliminó correctamente'], 200);
    }
}
