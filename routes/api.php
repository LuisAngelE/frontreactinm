<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\VerifyAccount;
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
Route::post('/logout', [AuthController::class, 'logout']);

Route::get('states/municipalities/{state_id} ', [\App\Http\Controllers\StateController::class, 'getMunicipalitiesByState']);
Route::get('states', [\App\Http\Controllers\StateController::class, 'index']);
Route::get('sale/rules', \App\Http\Controllers\RuleController::class);
Route::post('property/book', [\App\Http\Controllers\PropertyController::class, 'book']);

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
Route::resource('properties', PropertyController::class,);
Route::apiResources([
    'categories' => CategoryController::class,
]);

Route::group(['middleware' => 'auth:sanctum'], function () {
Route::get('verify-account', [VerifyAccount::class, 'sendCodeByEmail']);
Route::post('verify-account-check', [VerifyAccount::class, 'verifyCode']);

});

