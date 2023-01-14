<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends BaseController
{
    public function index()
    {
        $categories = Service::select(['id', 'name'])->get();
        return $this->successResponse(['data' => $categories],);
    }

    public function show($id){
        $service = Service::select(['id', 'name'])->findOrFail($id);
        return $this->successResponse(['data' => $service]);
    }
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:services',
        ]);
        $service = Service::create([
            'name' => $request->input('name'),
        ]);
        return $this->successResponse(['data' => $service], 201);
    }

    public function update(Request $request, $id){
        $request->validate([
            'name' => 'required|unique:services',
        ]);
        $service = Service::findOrFail($id);
        $service->name = $request->input('name');
        $service->save();
        return $this->successResponse(['data' => $service], 200);
    }
    public function destroy($id){

        $service = Service::findOrFail($id);

        if($service->properties()->count() > 0){
            return $this->errorResponse('No se puede eliminar este servicio porque esta enlazado', 409);
        }
        $service->delete();
        return $this->successResponse(['message' => 'La servicio se ha eliminado exitosamente' ], 200);

    }
}
