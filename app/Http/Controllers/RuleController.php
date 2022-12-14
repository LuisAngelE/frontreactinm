<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Rule;
use Illuminate\Http\Request;

class RuleController extends BaseController
{
    public function __invoke()
    {
        $ruleSale = Rule::select(['id', 'name'])->get();
        return $this->successResponse(['data' => $ruleSale]);
    }
}
