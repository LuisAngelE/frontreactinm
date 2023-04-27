<?php

namespace App\Http\Controllers;

/*Las sentencias *use* se utilizan para importar clases que se utilizarán en el código, 
ya sea para definir nuevas clases, validar solicitudes o utilizar controladores existentes.*/
use App\Models\State;
use Illuminate\Http\Request;

class StateController extends BaseController
{
    /*Devuelve todos los estados almacenados en la base de datos*/
    public function index()
    {
        $states = State::all();
        return $this->successResponse(['data' => $states]);
    }

    /*Recibe el id de un estado como parámetro. Utiliza el método find() para buscar el estado en la 
    base de datos y luego accede a su relación municipalities para recuperar una colección de los municipios relacionados.*/
    public function getMunicipalitiesByState($state_id)
    {
        $municipality = State::find($state_id)->municipalities;
        return $this->successResponse(['data' => $municipality]);
    }
}
