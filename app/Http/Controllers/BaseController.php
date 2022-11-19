<?php

namespace App\Http\Controllers;

use App\Traits\ApiResponser;
use App\Traits\S3ImageManager;
use Illuminate\Http\Request;

class BaseController extends Controller
{
    use ApiResponser;
    use S3ImageManager;
}
