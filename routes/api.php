<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\VerifyAccount;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\RuleController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\StateController;
use App\Http\Controllers\PermissionController;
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
Route::post('/profile/image/update', [AuthController::class, 'updateProfileImage']);
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::get('/me', [AuthController::class, 'me']);
Route::post('/logout', [AuthController::class, 'logout']);
Route::post('/resetPassword', [AuthController::class, 'resetPassword']);
Route::put('/updateProfile', [AuthController::class, 'updateProfile']);

Route::get('states/municipalities/{state_id} ', [\App\Http\Controllers\StateController::class, 'getMunicipalitiesByState']);
Route::get('states', [StateController::class, 'index']);
Route::get('sale/rules', RuleController::class);
Route::post('property/book', [PropertyController::class, 'book']);
Route::post('property/images/{property_id}', [PropertyController::class, 'uploadImage']);
Route::get('pending/properties', [PropertyController::class, 'getPendingProperties']);
Route::post('properties/upload/image/', [PropertyController::class, 'saveImageProperty']);
Route::resource('allProperty', PropertyController::class);
Route::post('/deleteImage', [PropertyController::class, 'deleteImage']);
Route::post('/properties/{propertyId}/publish', [PropertyController::class, 'publishProperty']);
Route::get('/approve-properties', [PropertyController::class, 'Approve']);
Route::post('/properties/{propertyId}/pending', [PropertyController::class, 'BackPublishProperty']);
 Route::post('/update/p', [PropertyController::class, 'update']);

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
Route::resource('properties', PropertyController::class,);
Route::resource('users', \App\Http\Controllers\UserController::class,);
Route::apiResources([
    'categories' => CategoryController::class,
    'services' => ServiceController::class,
]);
Route::get('/countUser',[\App\Http\Controllers\UserController::class, 'countUser']);
Route::get('/countProperty',[PropertyController::class, 'countProperty']);
Route::get('/countRent',[PropertyController::class, 'countRent']);
Route::get('/countVent',[PropertyController::class, 'countVent']);
Route::get('/CountTotal',[PropertyController::class, 'CountTotal']);

Route::group(['middleware' => 'auth:sanctum'], function () {
Route::get('verify-account', [VerifyAccount::class, 'sendCodeByEmail']);
Route::post('verify-account-check', [VerifyAccount::class, 'verifyCode']);

});

Route::post('/roles', [PermissionController::class, 'roles']);
Route::post('/asig_rol', [PermissionController::class, 'asig_rol']);