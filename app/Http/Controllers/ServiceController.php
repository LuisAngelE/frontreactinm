<?php

namespace App\Http\Controllers;

/*Las sentencias *use* se utilizan para importar clases que se utilizarán en el código, 
ya sea para definir nuevas clases, validar solicitudes o utilizar controladores existentes.*/
use App\Models\Category;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends BaseController
{
    /*Recupera todos los servicios desde la base de datos y selecciona solo sus columnas id y name */
    public function index()
    {
        $categories = Service::select(['id', 'name'])->get();
        return $this->successResponse(['data' => $categories],);
    }

    /*Recupera un servicio con el id proporcionado de la base de datos y selecciona solo sus columnas id y name */
    public function show($id){
        $service = Service::select(['id', 'name'])->findOrFail($id);
        return $this->successResponse(['data' => $service]);
    }

    /*Crea un nuevo servicio*/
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

    /*Actuliza el servicio almacenado en base de datos*/
    public function update(Request $request, $id){
        $request->validate([
            'name' => 'required|unique:services',
        ]);
        $service = Service::findOrFail($id);
        $service->name = $request->input('name');
        $service->save();
        return $this->successResponse(['data' => $service, 'message' => 'El servicio se actualizo correctamente!'], 200);
    }

    /*Elimina el servicio directamente en la base de datos*/
    public function destroy($id){
        $service = Service::findOrFail($id);
        if($service->properties()->count() > 0){
            return $this->errorResponse('No se puede eliminar este servicio porque esta enlazado', 409);
        }
        $service->delete();
        return $this->successResponse(['message' => 'La servicio se ha eliminado exitosamente' ], 200);
    }
}
