<?php

namespace App\Http\Controllers;

/*Las sentencias *use* se utilizan para importar clases que se utilizarán en el código, 
ya sea para definir nuevas clases, validar solicitudes o utilizar controladores existentes.*/
use App\Models\Category;
use App\Models\Service;
use Illuminate\Http\Request;

class RuleController extends BaseController
{
    /*La función __invoke() de este controlador en particular recupera todas las servicios de 
    la base de datos y selecciona solo sus columnas id y name.*/
    public function __invoke()
    {
        $ruleSale = Service::select(['id', 'name'])->get();
        return $this->successResponse(['data' => $ruleSale]);
    }
}
