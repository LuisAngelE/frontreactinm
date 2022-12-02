<?php

namespace App\Http\Controllers;

use App\Models\Municipality;
use App\Models\State;
use Illuminate\Http\Request;

class MunicipalityController extends BaseController
{

    public function show($state_id)
    {
        $municipality = State::find($state_id)->municipalities;

        return $this->successResponse(['data' => $municipality]);
    }
}
