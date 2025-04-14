<?php

namespace App\Http\Controllers;

use App\Models\AditionalProperties;
use App\Models\Property;
use Illuminate\Http\Request;

class AditionalPropertiesController extends BaseController
{
    /*verifica que el usuario que está realizando la solicitud esté autenticado mediante el uso de tokens de autenticación de Sanctum.*/
    public function __construct()
    {
        $this->middleware('auth:sanctum')->except(['index']);
    }

    /**
    * Crea y almacena una nueva propiedad adicional asociada a una propiedad existente.
    * Valida la existencia de la propiedad principal antes de crear el registro.
    */
    public function store(Request $request)
    {

        $request->validate([
            "name" => 'required',
        ]);
        $property = Property::find($request->property_id);

        if ($property == null) {
            return $this->errorResponse(['message' => 'No se encontro ningun registro con el id especificado'], 400);
        }

        $aditionalProperties = AditionalProperties::create([
            'name' => $request->input('name'),
            // 'property_type' => $request->property_type,
            'property_id' => $property->id,
        ]);
        return $this->successResponse(['data' => $aditionalProperties], 201);
    }

    /**
    * Actualiza una propiedad adicional existente verificando:
    * - La existencia de la propiedad principal
    * - La existencia del registro adicional
    * - Valida el campo 'name' como requerido
    * - Devuelve el registro actualizado
    */
    public function update(Request $request, $id)
    {
        $request->validate([
            "name" => 'required',
        ]);

        $property = Property::find($request->property_id);
        if ($property == null) {
            return $this->errorResponse(['message' => 'No se encontró ninguna propiedad con el id especificado'], 404);
        }

        $aditionalProperty = AditionalProperties::find($id);
        if ($aditionalProperty === null) {
            return $this->errorResponse(['message' => 'No se encontró ningún registro adicional con el id especificado'], 404);
        }

        $aditionalProperty->update([
            'name' => $request->input('name'),
            'property_id' => $property->id,
        ]);

        return $this->successResponse(['data' => $aditionalProperty], 200);
    }

    /**
    * Elimina un registro de propiedades adicionales verificando su existencia previa.
    * Devuelve mensaje de éxito o error si no encuentra el registro.
    */
    public function destroy($id)
    {
        $aditionalProperty = AditionalProperties::find($id);
        if ($aditionalProperty === null) {
            return $this->errorResponse(['message' => 'No se encontró ningún registro adicional con el id especificado'], 404);
        }

        $aditionalProperty->delete();

        return $this->successResponse(['message' => 'El registro adicional ha sido eliminado exitosamente'], 200);
    }
}
