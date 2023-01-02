<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PropertyController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login'])->name('login');
    Route::get('/me', [AuthController::class, 'me']);

    Route::get('states/municipalities/{state_id} ', [\App\Http\Controllers\StateController::class,'getMunicipalitiesByState' ]);
    Route::get('states', [\App\Http\Controllers\StateController::class, 'index']);
    Route::get('sale/rules', \App\Http\Controllers\RuleController::class);
    Route::post('property/book', [\App\Http\Controllers\PropertyController::class , 'book']);

    Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
        return $request->user();
    });

Route::group(['middleware' => 'auth:sanctum','cors'], function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::apiResources([
        'categories' => CategoryController::class,
        'properties' => PropertyController::class,
    ]);

});

