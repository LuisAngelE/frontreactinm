<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Property;
use App\Models\View3D;



class View3DController extends Controller
{
    public function index()
    {
        //
    }

    public function create()
    {
        //
    }

    /**
    * Crea y almacena una nueva vista 3D asociada a una propiedad existente.
    * Valida el campo 'link' como requerido y verifica la existencia de la propiedad.
    * Devuelve la vista 3D creada o un error si la propiedad no existe.
    */
    public function store(Request $request)
    {

        $request->validate([
            "link" => 'required',
        ]);
        $property = Property::find($request->property_id);

        if ($property == null) {
            return $this->errorResponse(['message' => 'No se encontro ningun registro con el id especificado'], 400);
        }

        $view3D = View3D::create([
            'link' => $request->input('link'),
            'property_id' => $property->id,
        ]);
        return $view3D;
        return $this->successResponse(['data' => $view3D], 201);
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        //
    }

    public function update(Request $request, $id)
    {
        //
    }

    /**
    * Elimina una vista 3D específica por su ID.
    * Busca y elimina el registro de vista 3D, devolviendo un mensaje de confirmación.
    */
    public function destroy($id)
    {
        $view3D = view3D::findOrFail($id);
        $view3D->delete();
        return $this->successResponse(['message' => 'La vista 3D se elimino correctamente de la propiedad'], 200);
    }
}
