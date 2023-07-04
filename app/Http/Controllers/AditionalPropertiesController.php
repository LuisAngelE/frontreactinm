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
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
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
     * Display the specified resource.
     *
     * @param  \App\Models\AditionalProperties  $aditionalProperties
     * @return \Illuminate\Http\Response
     */
    public function show(AditionalProperties $aditionalProperties)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\AditionalProperties  $aditionalProperties
     * @return \Illuminate\Http\Response
     */
    public function edit(AditionalProperties $aditionalProperties)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\AditionalProperties  $aditionalProperties
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, AditionalProperties $aditionalProperties)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\AditionalProperties  $aditionalProperties
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $aditionalProperties = AditionalProperties::findOrFail($id);
        $aditionalProperties->delete();
        return $this->successResponse(['message' => 'El servicio se elimino correctamente de la propiedad'], 200);
    }
}
