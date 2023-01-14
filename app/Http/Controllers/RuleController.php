<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Service;
use Illuminate\Http\Request;

class RuleController extends BaseController
{
    public function __invoke()
    {
        $ruleSale = Service::select(['id', 'name'])->get();
        return $this->successResponse(['data' => $ruleSale]);
    }
}
