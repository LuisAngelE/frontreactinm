<?php

namespace App\Http\Controllers;

use App\Models\State;
use Illuminate\Http\Request;

class StateController extends BaseController
{
    public function index()
    {
        $states = State::all();

        return $this->successResponse(['data' => $states ]);
    }
}
